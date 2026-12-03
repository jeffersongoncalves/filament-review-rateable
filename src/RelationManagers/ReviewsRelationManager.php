<?php

namespace JeffersonGoncalves\Filament\ReviewRateable\RelationManagers;

use Codebyray\ReviewRateable\Contracts\ReviewRateableContract;
use Codebyray\ReviewRateable\Models\Review;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use JeffersonGoncalves\Filament\ReviewRateable\Forms\Components\RatingInput;
use JeffersonGoncalves\Filament\ReviewRateable\Tables\Columns\RatingColumn;

class ReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviews';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('filament-review-rateable::review-rateable.reviews');
    }

    protected static function getModelLabel(): ?string
    {
        return __('filament-review-rateable::review-rateable.review');
    }

    protected static function getPluralModelLabel(): ?string
    {
        return __('filament-review-rateable::review-rateable.reviews');
    }

    /**
     * @return array<string, string>
     */
    public static function getDepartmentOptions(): array
    {
        return collect(array_keys((array) config('review-rateable.departments', [])))
            ->mapWithKeys(fn (string $department): array => [$department => Str::headline($department)])
            ->all();
    }

    /**
     * @return array<string, string>
     */
    public static function getRatingLabels(?string $department): array
    {
        return (array) config("review-rateable.departments.{$department}.ratings", []);
    }

    protected function reviewService(): ReviewRateableContract
    {
        return app(ReviewRateableContract::class)->setModel($this->getOwnerRecord());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('department')
                    ->label(__('filament-review-rateable::review-rateable.fields.department'))
                    ->options(static::getDepartmentOptions())
                    ->default('default')
                    ->required()
                    ->live(),
                Toggle::make('recommend')
                    ->label(__('filament-review-rateable::review-rateable.fields.recommend'))
                    ->inline(false),
                Textarea::make('review')
                    ->label(__('filament-review-rateable::review-rateable.fields.review'))
                    ->rows(4)
                    ->columnSpanFull(),
                Fieldset::make(__('filament-review-rateable::review-rateable.fields.ratings'))
                    ->schema(fn (Get $get): array => collect(static::getRatingLabels($get('department')))
                        ->map(fn (string $label, string $key): RatingInput => RatingInput::make("ratings.{$key}")->label($label))
                        ->values()
                        ->all())
                    ->columnSpanFull(),
                Toggle::make('approved')
                    ->label(__('filament-review-rateable::review-rateable.fields.approved'))
                    ->default((bool) config('review-rateable.approved_review', false)),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('user')->withAvg('ratings', 'value'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('filament-review-rateable::review-rateable.fields.user'))
                    ->placeholder('-'),
                RatingColumn::make('ratings_avg_value')
                    ->label(__('filament-review-rateable::review-rateable.fields.rating')),
                TextColumn::make('review')
                    ->label(__('filament-review-rateable::review-rateable.fields.review'))
                    ->limit(60)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('department')
                    ->label(__('filament-review-rateable::review-rateable.fields.department'))
                    ->formatStateUsing(fn (string $state): string => Str::headline($state))
                    ->badge(),
                IconColumn::make('recommend')
                    ->label(__('filament-review-rateable::review-rateable.fields.recommend'))
                    ->boolean(),
                ToggleColumn::make('approved')
                    ->label(__('filament-review-rateable::review-rateable.fields.approved')),
                TextColumn::make('created_at')
                    ->label(__('filament-review-rateable::review-rateable.fields.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('approved')
                    ->label(__('filament-review-rateable::review-rateable.fields.approved')),
                SelectFilter::make('department')
                    ->label(__('filament-review-rateable::review-rateable.fields.department'))
                    ->options(static::getDepartmentOptions()),
            ])
            ->headerActions([
                CreateAction::make()
                    ->using(fn (array $data): Review => $this->reviewService()->addReview($data, Auth::id())),
            ])
            ->recordActions([
                EditAction::make()
                    ->fillForm(fn (Review $record): array => [
                        ...$record->only(['department', 'review', 'recommend', 'approved']),
                        'ratings' => $record->ratings()->pluck('value', 'key')->all(),
                    ])
                    ->using(function (Review $record, array $data): Review {
                        // ponytail: a cleared star keeps its stored value; the core API has no per-key delete.
                        $data['ratings'] = array_filter($data['ratings'] ?? [], fn (mixed $value): bool => $value !== null);

                        $this->reviewService()->updateReview($record->getKey(), $data);

                        return $record->refresh();
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
