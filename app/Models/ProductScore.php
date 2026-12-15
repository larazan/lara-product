<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductScore extends Model
{
    //
    protected $fillable = [
        'product_id',
        'overall_score',
        'group_scores',
        'scored_attributes',
        'total_attributes',
        'calculated_at',
    ];

    protected $casts = [
        'overall_score' => 'decimal:2',
        'group_scores' => 'array',
        'calculated_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
