<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'user_id',
        'category_id',
        'brand_id',
        'company_id',
        'country_id',

        'name',
        'slug',
        'model_number',
        'description',
        'year',
        'meta_title',
        'meta_description',
        'metadata',
        'is_featured',
        'is_active',
        'published_at',
    ];

    protected $casts = [
        'year'         => 'integer',
        'metadata'         => 'array',
        'is_featured'  => 'boolean',
        'is_active'    => 'boolean',
        'published_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Hide internal auto-increment id from JSON responses by default.
     */
    // protected $hidden = [
    //     'id',
    // ];

    // protected static function booted(): void
    // {
    //     static::creating(function (Order $order): void {
    //         if (empty($order->public_id)) {
    //             $order->public_id = (string) Str::uuid7();
    //         }
    //     });
    // }

    /**
     * Use public_id for implicit route model binding & URL generation.
     */
    // public function getRouteKeyName(): string
    // {
    //     return 'public_id';
    // }

    /**
     * Optional: guard against invalid UUID strings hitting the DB with malformed lookups.
     */
    // public function resolveRouteBinding($value, $field = null)
    // {
    //     $column = $field ?? $this->getRouteKeyName();

    //     if ($column === 'public_id' && ! Str::isUuid($value)) {
    //         return null;
    //     }

    //     return $this->where($column, $value)->first();
    // }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Creator / submitter product
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Product category
     * Example: Smartphone, Car
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Brand
     * Example: Samsung, Toyota
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Company / parent company
     * Example: Samsung Electronics
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Country / market version
     * Example: Indonesia, Global, China
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Product specs values
     * Example:
     * battery = 5000
     * screen_size = 6.7
     */
    public function attributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class)
            ->with('attribute.group');
    }

    /**
     * Reviews by users
     */
    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    /**
     * Product images
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class)
            ->orderBy('sort_order');
    }

    /**
     * Product faqs
     */
    public function faqs()
    {
        return $this->hasMany(ProductFaq::class);
    }

    /**
     * Relasi ke Informasi Nilai Gizi (ProductNutrition)
     */
    public function nutrition(): HasOne
    {
        return $this->hasOne(ProductNutrition::class);
    }

    /**
     * Relasi ke Panduan Cara Penggunaan (ProductUsageInstruction)
     */
    public function usageInstructions(): HasMany
    {
        return $this->hasMany(ProductInstruction::class)->orderBy('step_number', 'asc');
    }

    public function safetyInstructions(): HasMany
    {
        return $this->hasMany(ProductSafetyInstruction::class);
    }

    /**
     * Relasi ke Ingredients (Bahan-bahan Komposisi Produk)
     */
    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'product_ingredients')
            ->withPivot(['is_active_ingredient', 'percentage'])
            ->withTimestamps();
    }

    public function productIngredients(): HasMany
    {
        return $this->hasMany(ProductIngredient::class);
    }

    /**
     * Relasi ke Affiliates 
     */
    public function affiliates(): HasMany
    {
        return $this->hasMany(ProductAffiliate::class);
    }

    public function activeAffiliates(): HasMany
    {
        return $this->affiliates()
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function manuals(): HasMany
    {
        return $this->hasMany(ProductManual::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function activeManuals(): HasMany
    {
        return $this->manuals()
            ->where('is_active', true);
    }

    /*
    |--------------------------------------------------------------------------
    | VARIANT
    |--------------------------------------------------------------------------
    */

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function defaultVariant(): HasOne
    {
        return $this->hasOne(ProductVariant::class)
            ->where('is_default', true)
            ->where('is_active', true);
    }

    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(
            Label::class,
            'product_labels'
        )
            ->using(ProductLabel::class)
            ->withPivot([
                'id',
                'is_present',
                'value',
                'notes',
                'source',
                'is_verified',
                'verified_at',
            ])
            ->withTimestamps();
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(ProductRegistration::class);
    }

    public function formSteps()
    {
        return $this->hasMany(ProductFormStep::class);
    }

    public function attributeScores()
    {
        return $this->hasMany(ProductAttributeScore::class);
    }

    public function score()
    {
        return $this->hasOne(ProductScore::class);
    }
    
    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Active products only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Published only
     */
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Featured products
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * By category
     */
    public function scopeCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * By brand
     */
    public function scopeBrand($query, $brandId)
    {
        return $query->where('brand_id', $brandId);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /**
     * URL helper
     */
    public function getUrlAttribute()
    {
        return url('/product/' . $this->slug);
    }

    /**
     * Product status text
     */
    public function getStatusTextAttribute()
    {
        return $this->is_active ? 'Active' : 'Inactive';
    }

    /**
     * Thumbnail image
     */
    public function getThumbnailAttribute()
    {
        return $this->images()->where('is_primary', true)->first()?->image
            ?? $this->images()->first()?->image
            ?? null;
    }

    /**
     * Average rating
     */
    public function getAverageRatingAttribute()
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    /**
     * Total reviews
     */
    public function getReviewsCountAttribute()
    {
        return $this->reviews()->count();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Get attribute value by name
     * Example:
     * $product->spec('battery')
     */
    public function spec($name)
    {
        $item = $this->attributeValues
            ->firstWhere('attribute.name', $name);

        return $item?->value;
    }

    /**
     * Get formatted attribute value
     */
    public function specFormatted($name)
    {
        $item = $this->attributeValues
            ->firstWhere('attribute.name', $name);

        return $item?->formatted_value;
    }

    /**
     * Check published
     */
    public function isPublished(): bool
    {
        return $this->published_at &&
            $this->published_at <= now();
    }

    /**
     * Calculate overall score from groups
     */
    public function calculateScore(): float
    {
        $groups = $this->category
            ->attributeGroups()
            ->with('attributes')
            ->get();

        if ($groups->isEmpty()) {
            return 0;
        }

        $total = 0;
        $weight = 0;

        foreach ($groups as $group) {
            $values = $this->attributeValues
                ->whereIn(
                    'attribute_id',
                    $group->attributes->pluck('id')
                )
                ->filter(fn($v) => is_numeric($v->value));

            if ($values->count() === 0) {
                continue;
            }

            $score = $values->avg('value');

            $total += $score * $group->score_weight;
            $weight += $group->score_weight;
        }

        return $weight > 0
            ? round($total / $weight, 2)
            : 0;
    }
}
