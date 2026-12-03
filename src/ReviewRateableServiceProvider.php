<?php

namespace JeffersonGoncalves\Filament\ReviewRateable;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class ReviewRateableServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-review-rateable')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigrations();
    }
}
