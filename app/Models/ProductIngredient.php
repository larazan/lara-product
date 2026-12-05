<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductIngredient extends Model
{
    //
    use HasFactory;

    protected $table = 'product_ingredients';

    protected $fillable = [
        'product_id',
        'ingredient_id',
        'is_active_ingredient',
        'percentage',
    ];

    protected $casts = [
        'is_active_ingredient' => 'boolean',
        'percentage' => 'decimal:2',
    ];

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    /**
     * Relasi ke Model Product (Inverse One-to-Many)
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
