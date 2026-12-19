<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
	protected $fillable = [
		'product_id',
		'image_path',
		'is_primary',
		'sort_order',
	];

	protected $casts = [
		'product_id'   => 'integer',
		'is_primary' => 'boolean'
	];

	//
	// protected $guarded = [
	// 	'id',
	// 	'created_at',
	// 	'updated_at'
	// ];

	/**
	 * Relationship with the product
	 *
	 * @return array
	 */
	public function product()
	{
		return $this->belongsTo(Product::class);
	}
}
