<?php

namespace JeffersonGoncalves\Filament\ReviewRateable\Infolists\Components;

use Filament\Infolists\Components\Entry;
use JeffersonGoncalves\Filament\ReviewRateable\Concerns\InteractsWithRating;

class RatingEntry extends Entry
{
    use InteractsWithRating;

    protected string $view = 'filament-review-rateable::infolists.components.rating-entry';
}
