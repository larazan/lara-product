<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAffiliatePriceHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_affiliate_id',
        'old_price',
        'new_price',
        'currency',
        'recorded_at',
        'source',
    ];

    protected $casts = [
        'old_price' => 'decimal:2',
        'new_price' => 'decimal:2',
        'recorded_at' => 'datetime',
    ];

    public function affiliate()
    {
        return $this->belongsTo(ProductAffiliate::class);
    }
}
