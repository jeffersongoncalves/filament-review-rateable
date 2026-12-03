<?php

namespace JeffersonGoncalves\Filament\ReviewRateable\Tests\Fixtures;

use Filament\Panel;
use Filament\PanelProvider;
use JeffersonGoncalves\Filament\ReviewRateable\ReviewRateablePlugin;

class TestPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->resources([ProductResource::class])
            ->plugins([ReviewRateablePlugin::make()]);
    }
}
