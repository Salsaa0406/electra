<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alternative extends Model
{
    protected $table = 'alternatives';

    protected $guarded = [];

    protected $casts = [
        'vehicle_price' => 'float',
        'battery_capacity' => 'float',
        'range_km' => 'integer',
        'horsepower' => 'integer',
        'seating_capacity' => 'integer',
        'charging_time' => 'integer',
        'is_default' => 'boolean',
        'is_selected' => 'boolean',
    ];

    public function scopeSelected($query)
    {
        return $query->where('is_selected', true)->orderBy('id');
    }

    public function values(): HasMany
    {
        return $this->hasMany(AlternativeValue::class, 'alternative_id');
    }
}
