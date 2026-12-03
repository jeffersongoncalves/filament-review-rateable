<div class="filament-hidden">

![Filament Review Rateable](https://raw.githubusercontent.com/jeffersongoncalves/filament-review-rateable/3.x/art/jeffersongoncalves-filament-review-rateable.png)

</div>

# Filament Review Rateable

[![Latest Version on Packagist](https://img.shields.io/packagist/v/jeffersongoncalves/filament-review-rateable.svg?style=flat-square)](https://packagist.org/packages/jeffersongoncalves/filament-review-rateable)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/jeffersongoncalves/filament-review-rateable/tests.yml?branch=3.x&label=tests&style=flat-square)](https://github.com/jeffersongoncalves/filament-review-rateable/actions?query=workflow%3Atests+branch%3A3.x)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/jeffersongoncalves/filament-review-rateable/pint.yml?branch=3.x&label=code%20style&style=flat-square)](https://github.com/jeffersongoncalves/filament-review-rateable/actions?query=workflow%3A"Fix+PHP+code+styling"+branch%3A3.x)
[![Total Downloads](https://img.shields.io/packagist/dt/jeffersongoncalves/filament-review-rateable.svg?style=flat-square)](https://packagist.org/packages/jeffersongoncalves/filament-review-rateable)
[![License](https://img.shields.io/packagist/l/jeffersongoncalves/filament-review-rateable.svg?style=flat-square)](LICENSE.md)

Filament UI for [codebyray/laravel-review-rateable](https://github.com/codebyray/laravel-review-rateable): a star rating form field, a star rating table column and infolist entry, and a ready-made reviews relation manager to create, edit, approve and delete reviews of any reviewable model.

## Compatibility

| Package Version | Filament Version |
|-----------------|------------------|
| [1.x](https://github.com/jeffersongoncalves/filament-review-rateable/tree/1.x) | 3.x |
| [2.x](https://github.com/jeffersongoncalves/filament-review-rateable/tree/2.x) | 4.x |
| [3.x](https://github.com/jeffersongoncalves/filament-review-rateable/tree/3.x) | 5.x |

## Installation

You can install the package via composer:

```bash
composer require jeffersongoncalves/filament-review-rateable:"^3.0"
```

Set up the core package (config + migrations) if you haven't yet:

```bash
php artisan vendor:publish --provider="Codebyray\ReviewRateable\ReviewRateableServiceProvider" --tag=config
php artisan vendor:publish --provider="Codebyray\ReviewRateable\ReviewRateableServiceProvider" --tag=migrations
php artisan migrate
```

Add the `ReviewRateable` trait to the models that receive reviews:

```php
use Codebyray\ReviewRateable\Traits\ReviewRateable;

class Product extends Model
{
    use ReviewRateable;
}
```

The components need no CSS build step: stars are inline SVG.

## Usage

### Reviews relation manager

Add it to the resource of any reviewable model:

```php
use JeffersonGoncalves\Filament\ReviewRateable\RelationManagers\ReviewsRelationManager;

public static function getRelations(): array
{
    return [
        ReviewsRelationManager::class,
    ];
}
```

It lists the reviews with author, average stars, text, department, recommendation and an approval toggle, filters by approval and department, and creates/edits reviews through the core `ReviewRateableContract` service, showing one star input per rating key of the selected department (`review-rateable.departments`). New reviews are attributed to the authenticated user.

### Rating column

Show the average rating of a reviewable record:

```php
use JeffersonGoncalves\Filament\ReviewRateable\Tables\Columns\RatingColumn;

RatingColumn::make('rating')->average('overall');                // one criterion
RatingColumn::make('rating')->average(null);                     // every criterion combined
RatingColumn::make('rating')->average('overall', department: 'sales');
```

Without `average()` the column renders any numeric state as stars, e.g. `RatingColumn::make('ratings_avg_value')`.

### Rating entry

Same API for infolists:

```php
use JeffersonGoncalves\Filament\ReviewRateable\Infolists\Components\RatingEntry;

RatingEntry::make('rating')->average('overall');
```

### Rating input

A clickable star field for your own forms:

```php
use JeffersonGoncalves\Filament\ReviewRateable\Forms\Components\RatingInput;

RatingInput::make('ratings.overall')
    ->label('Overall')
    ->required();
```

Bounds default to `review-rateable.min_rating_value` / `max_rating_value` and can be overridden with `->minRating()` / `->maxRating()` (also available on the column and the entry). Values outside the range fail validation.

### Plugin

Registering the plugin is optional; the components work standalone:

```php
use JeffersonGoncalves\Filament\ReviewRateable\ReviewRateablePlugin;

$panel->plugins([
    ReviewRateablePlugin::make(),
]);
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Credits

- [Jefferson Gonçalves](https://github.com/jeffersongoncalves)
- [codebyray/laravel-review-rateable](https://github.com/codebyray/laravel-review-rateable)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
