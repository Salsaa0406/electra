<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criterion extends Model
{
    protected $table = 'criteria';

    protected $fillable = [
        'code',
        'name',
        'weight',
        'type',
        'field',
        'is_default',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'weight' => 'float',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function alternativeValues(): HasMany
    {
        return $this->hasMany(AlternativeValue::class, 'criterion_id');
    }
}
