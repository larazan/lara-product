<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFormStep extends Model
{
    //
    protected $fillable = [
        'product_id',
        'step_key',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
