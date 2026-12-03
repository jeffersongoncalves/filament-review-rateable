<?php

use Codebyray\ReviewRateable\Models\Review;
use JeffersonGoncalves\Filament\ReviewRateable\Forms\Components\RatingInput;
use JeffersonGoncalves\Filament\ReviewRateable\RelationManagers\ReviewsRelationManager;
use JeffersonGoncalves\Filament\ReviewRateable\Tables\Columns\RatingColumn;
use JeffersonGoncalves\Filament\ReviewRateable\Tests\Fixtures\EditProduct;
use JeffersonGoncalves\Filament\ReviewRateable\Tests\Fixtures\ListProducts;
use JeffersonGoncalves\Filament\ReviewRateable\Tests\Fixtures\Product;
use JeffersonGoncalves\Filament\ReviewRateable\Tests\Fixtures\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::create(['name' => 'Jane', 'email' => 'jane@example.com', 'password' => 'secret']);
    $this->actingAs($this->user);
    $this->product = Product::create(['name' => 'Chair']);
});

it('reads rating bounds from the core config', function () {
    config()->set('review-rateable.max_rating_value', 10);

    $input = RatingInput::make('ratings.overall');

    expect($input->getMinRating())->toBe(1)
        ->and($input->getMaxRating())->toBe(10)
        ->and($input->maxRating(3)->getMaxRating())->toBe(3);
});

it('shows the average rating of reviewable records in a table column', function () {
    $this->product->addReview(['ratings' => ['overall' => 4], 'approved' => true], $this->user->id);
    $this->product->addReview(['ratings' => ['overall' => 2], 'approved' => true], $this->user->id);
    $this->product->addReview(['ratings' => ['overall' => 1], 'approved' => false], $this->user->id);

    Livewire::test(ListProducts::class)
        ->assertCanSeeTableRecords([$this->product])
        ->assertTableColumnStateSet('rating', 3.0, $this->product)
        ->assertSee('3.0');

    expect(RatingColumn::make('x')->getMaxRating())->toBe(5);
});

it('renders the reviews relation manager', function () {
    $review = $this->product->addReview(['review' => 'Great chair', 'ratings' => ['overall' => 5]], $this->user->id);

    Livewire::test(ReviewsRelationManager::class, ['ownerRecord' => $this->product, 'pageClass' => EditProduct::class])
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$review]);
});

it('creates a review with ratings through the core API', function () {
    Livewire::test(ReviewsRelationManager::class, ['ownerRecord' => $this->product, 'pageClass' => EditProduct::class])
        ->callTableAction('create', data: [
            'department' => 'default',
            'review' => 'Comfortable',
            'recommend' => true,
            'approved' => true,
            'ratings' => ['overall' => 5, 'quality' => 4],
        ])
        ->assertHasNoTableActionErrors();

    $review = Review::with('ratings')->sole();

    expect($review->user_id)->toBe($this->user->id)
        ->and($review->approved)->toBeTrue()
        ->and($review->ratings->pluck('value', 'key')->all())->toBe(['overall' => 5, 'quality' => 4])
        ->and($this->product->averageRating('overall'))->toBe(5.0);
});

it('rejects ratings outside the configured range', function () {
    Livewire::test(ReviewsRelationManager::class, ['ownerRecord' => $this->product, 'pageClass' => EditProduct::class])
        ->callTableAction('create', data: [
            'department' => 'default',
            'ratings' => ['overall' => 9],
        ])
        ->assertHasTableActionErrors(['ratings.overall']);

    expect(Review::count())->toBe(0);
});

it('edits a review and keeps untouched ratings', function () {
    $review = $this->product->addReview(['review' => 'Ok', 'ratings' => ['overall' => 3, 'price' => 2]], $this->user->id);

    Livewire::test(ReviewsRelationManager::class, ['ownerRecord' => $this->product, 'pageClass' => EditProduct::class])
        ->callTableAction('edit', $review, data: [
            'review' => 'Better than expected',
            'ratings' => ['overall' => 5, 'price' => null],
        ])
        ->assertHasNoTableActionErrors();

    $review->refresh();

    expect($review->review)->toBe('Better than expected')
        ->and($review->ratings()->pluck('value', 'key')->all())->toBe(['overall' => 5, 'price' => 2]);
});

it('approves a review from the table toggle', function () {
    $review = $this->product->addReview(['ratings' => ['overall' => 4]], $this->user->id);

    Livewire::test(ReviewsRelationManager::class, ['ownerRecord' => $this->product, 'pageClass' => EditProduct::class])
        ->call('updateTableColumnState', 'approved', (string) $review->getKey(), true);

    expect($review->refresh()->approved)->toBeTrue();
});
