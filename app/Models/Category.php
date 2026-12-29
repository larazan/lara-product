<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug; // Import HasSlug
use Spatie\Sluggable\SlugOptions; // Import SlugOptions
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    //
    use HasFactory;
    use HasSlug;
    use HasTranslations;

    protected $table = 'categories';
    public $translatable = ['name'];

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'description',
        'icon_svg',
        'is_active',
    ];

    protected $casts = [
        'name'      => 'array',   // JSON multilingual
        'is_active' => 'boolean',
    ];

    protected $primaryKey = 'id';

    public function getRouteKeyName()
    {
        return 'id';
    }


    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name') // Generate slug from the 'name' attribute (translatable)
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate(); // Optional: only generate on creation
    }

    

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Parent category
     * Example:
     * Android Phones -> Smartphones
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Child categories
     * Example:
     * Smartphones -> Android Phones, iPhone
     */
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->orderBy('id');
    }

    //  public function children(): HasMany
    // {
    //     return $this->hasMany(self::class, 'parent_id')
    //         ->orderBy('sort_order');
    // }

    public function activeChildren(): HasMany
    {
        return $this->children()->where('is_active', true);
    }

    /**
     * Recursive children
     */
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    /**
     * Products inside category
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function categoryAttributes()
    {
        return $this->hasMany(CategoryAttribute::class);
    }

    /**
     * Attribute groups
     * Example:
     * Smartphone => Display, Battery, Camera
     */
    public function attributeGroups()
    {
        return $this->hasMany(AttributeGroup::class, 'category_id')
            ->orderBy('order');
    }

    /**
     * Attributes via pivot
     */
    public function attributes()
    {
        return $this->belongsToMany(
            Attribute::class,
            'category_attribute',
            'category_id',
            'attribute_id'
        )
            ->withPivot('is_required')
            ->withTimestamps();
    }

    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(
            Label::class,
            'category_labels'
        )
            ->using(CategoryLabel::class)
            ->withPivot([
                'id',
                'is_required',
                'is_active',
                'sort_order',
            ])
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Active only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Parent categories only
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Child categories only
     */
    public function scopeChildren($query)
    {
        return $query->whereNotNull('parent_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /**
     * Current locale name
     * fallback: en > first item
     */
    public function getTitleAttribute()
    {
        $locale = app()->getLocale();

        return $this->name[$locale]
            ?? $this->name['en']
            ?? collect($this->name)->first();
    }

    /**
     * Menelusuri parent_id ke atas sampai root kategori (parent_id === null).
     */
    public function getRootCategory(): self
    {
        $current = $this;
        $visited = [$current->id];

        while ($current->parent_id !== null) {
            // Gunakan relasi yang sudah di-eager-load jika tersedia
            $parent = $current->relationLoaded('parent')
                ? $current->getRelation('parent')
                : $current->parent()->first();

            if (! $parent || in_array($parent->id, $visited, true)) {
                break;
            }

            $visited[] = $parent->id;
            $current = $parent;
        }

        return $current;
    }

    /**
     * Helper langsung mengambil slug root kategori: $category->root_slug
     */
    public function getRootSlugAttribute(): string
    {
        return $this->getRootCategory()->slug;
    }

    /**
     * Helper opsional untuk breadcrumb dari root ke kategori saat ini.
     */
    public function getBreadcrumbAttribute(): array
    {
        $trail = [];
        $current = $this;
        $visited = [$current->id];

        while ($current) {
            array_unshift($trail, [
                'name' => $current->name,
                'slug' => $current->slug,
            ]);

            if ($current->parent_id === null) {
                break;
            }

            $parent = $current->relationLoaded('parent')
                ? $current->getRelation('parent')
                : $current->parent()->first();

            if (! $parent || in_array($parent->id, $visited, true)) {
                break;
            }

            $visited[] = $parent->id;
            $current = $parent;
        }

        return $trail;
    }

    /**
     * Full breadcrumb path
     * Example:
     * Electronics > Phones > Smartphones
     */
    public function getBreadcrumbAttributeTwo()
    {
        $items = [];
        $current = $this;

        while ($current) {
            array_unshift($items, $current->title);
            $current = $current->parent;
        }

        return implode(' > ', $items);
    }

    /**
     * URL helper
     */
    public function getUrlAttribute()
    {
        return url('/category/' . $this->slug);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Check if has children
     */
    public function hasChildren(): bool
    {
        return $this->children()->exists();
    }

    /**
     * Check if root category
     */
    public function isRoot(): bool
    {
        return is_null($this->parent_id);
    }
}
