<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DecisionState extends Model
{
    protected $table = 'decision_states';

    protected $fillable = [
        'mode',
        'alternative_mode',
        'ahp_lambda_max',
        'ahp_ci',
        'ahp_ri',
        'ahp_cr',
        'ahp_is_consistent',
        'ahp_calculated_at',
        'ahp_details',
        'topsis_calculated_at',
    ];

    protected $casts = [
        'ahp_lambda_max' => 'float',
        'ahp_ci' => 'float',
        'ahp_ri' => 'float',
        'ahp_cr' => 'float',
        'ahp_is_consistent' => 'boolean',
        'ahp_calculated_at' => 'datetime',
        'ahp_details' => 'array',
        'topsis_calculated_at' => 'datetime',
    ];

    public static function current(): self
    {
        $state = static::query()->first();

        if (!$state) {
            $state = static::create([
                'mode' => null,
                'alternative_mode' => null,
                'ahp_is_consistent' => false,
            ]);
        }

        return $state;
    }
}
