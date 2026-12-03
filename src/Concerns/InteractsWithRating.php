<?php

namespace JeffersonGoncalves\Filament\ReviewRateable\Concerns;

use Closure;
use Codebyray\ReviewRateable\Contracts\ReviewRateableContract;
use Illuminate\Database\Eloquent\Model;

trait InteractsWithRating
{
    protected int|Closure|null $maxRating = null;

    public function maxRating(int|Closure|null $value): static
    {
        $this->maxRating = $value;

        return $this;
    }

    public function getMaxRating(): int
    {
        return (int) ($this->evaluate($this->maxRating) ?? config('review-rateable.max_rating_value', 5));
    }

    /**
     * Use the average rating of a reviewable record (a model using the
     * ReviewRateable trait) as the state. A null key averages every criterion.
     */
    public function average(?string $key = 'overall', ?string $department = null, bool $approved = true): static
    {
        $this->getStateUsing(function (?Model $record) use ($key, $department, $approved): ?float {
            if ($record === null || ! method_exists($record, 'reviews')) {
                return null;
            }

            $reviews = app(ReviewRateableContract::class)->setModel($record);

            return match (true) {
                $key === null => $reviews->overallAverageRating($approved),
                $department !== null => $reviews->averageRatingByDepartment($department, $key, $approved),
                default => $reviews->averageRating($key, $approved),
            };
        });

        return $this;
    }
}
