<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarBrand extends Model
{
    protected $fillable = ['key', 'name', 'region', 'sort_order'];

    public function models(): HasMany
    {
        return $this->hasMany(CarModel::class)->orderBy('sort_order')->orderBy('name');
    }
}
