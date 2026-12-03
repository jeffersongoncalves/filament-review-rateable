<?php

namespace JeffersonGoncalves\Filament\ReviewRateable\Forms\Components;

use Closure;
use Filament\Forms\Components\Field;

class RatingInput extends Field
{
    protected string $view = 'filament-review-rateable::forms.components.rating-input';

    protected int|Closure|null $minRating = null;

    protected int|Closure|null $maxRating = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule('integer');
        $this->rule(fn (RatingInput $component): string => 'between:'.$component->getMinRating().','.$component->getMaxRating());
        $this->dehydrateStateUsing(fn (mixed $state): ?int => blank($state) ? null : (int) $state);
    }

    public function minRating(int|Closure|null $value): static
    {
        $this->minRating = $value;

        return $this;
    }

    public function maxRating(int|Closure|null $value): static
    {
        $this->maxRating = $value;

        return $this;
    }

    public function getMinRating(): int
    {
        return (int) ($this->evaluate($this->minRating) ?? config('review-rateable.min_rating_value', 1));
    }

    public function getMaxRating(): int
    {
        return (int) ($this->evaluate($this->maxRating) ?? config('review-rateable.max_rating_value', 5));
    }
}
