<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAttributeScore extends Model
{
    //
    protected $fillable = [
        'product_id',
        'category_attribute_id',
        'calculated_score',
        'manual_score',
        'final_score',
        'is_manual',
        'notes',
    ];

    protected $casts = [
        'calculated_score' => 'decimal:2',
        'manual_score' => 'decimal:2',
        'final_score' => 'decimal:2',
        'is_manual' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function categoryAttribute()
    {
        return $this->belongsTo(CategoryAttribute::class);
    }
}
