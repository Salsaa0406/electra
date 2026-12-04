<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AhpComparison extends Model
{
    protected $table = 'ahp_comparisons';

    protected $fillable = [
        'criterion_row_id',
        'criterion_col_id',
        'ratio_label',
        'value',
    ];

    protected $casts = [
        'value' => 'float',
    ];

    public function rowCriterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class, 'criterion_row_id');
    }

    public function colCriterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class, 'criterion_col_id');
    }
}
