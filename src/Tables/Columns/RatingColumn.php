<?php

namespace JeffersonGoncalves\Filament\ReviewRateable\Tables\Columns;

use Filament\Tables\Columns\Column;
use JeffersonGoncalves\Filament\ReviewRateable\Concerns\InteractsWithRating;

class RatingColumn extends Column
{
    use InteractsWithRating;

    protected string $view = 'filament-review-rateable::tables.columns.rating-column';
}
