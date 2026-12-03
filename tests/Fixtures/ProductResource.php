<?php

namespace JeffersonGoncalves\Filament\ReviewRateable\Tests\Fixtures;

use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use JeffersonGoncalves\Filament\ReviewRateable\RelationManagers\ReviewsRelationManager;
use JeffersonGoncalves\Filament\ReviewRateable\Tables\Columns\RatingColumn;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([TextInput::make('name')]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name'),
            RatingColumn::make('rating')->average('overall'),
        ]);
    }

    public static function getRelations(): array
    {
        return [ReviewsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
