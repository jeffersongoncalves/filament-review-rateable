<?php

namespace JeffersonGoncalves\Filament\ReviewRateable\Tests\Fixtures;

use Codebyray\ReviewRateable\Traits\ReviewRateable;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use ReviewRateable;

    protected $guarded = [];
}
