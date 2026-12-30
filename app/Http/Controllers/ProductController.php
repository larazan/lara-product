<?php

namespace App\Http\Controllers;

use App\Models\CategoryAttribute;
use App\Models\Product;
use App\Http\Resources\ProductDetailResource;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    //
    public function show(string $slug)
    {
        $locale = app()->getLocale();

        $product = Product::query()
            ->active()
            ->published()
            ->where('slug', $slug)
            ->with([
                'category:id,name,slug',
                'brand:id,name,slug',
                'company:id,name',
                'country',
                'images',
                'score',
                'activeVariants',
                'defaultVariant',
                'attributeValues.attribute.group',
                'attributeScores.categoryAttribute',
                'labels.group',
                // 'activeAffiliates.priceHistories' => fn($q) => $q->limit(10),
                'activeManuals',
                'faqs' => fn($q) => $q->active(),
                'nutrition',
                'usageInstructions',
                'safetyInstructions',
                'ingredients',
                'registrations',
                'reviews' => fn($q) => $q->latest()->limit(10),
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Product Attributes
        |--------------------------------------------------------------------------
        */

        $attributes = $this->getProductAttributes(
            $product->category_id,
            $locale
        );

        // Produk serupa di kategori yang sama (opsional untuk section rekomendasi)
        $relatedProducts = Product::query()
            ->active()
            ->published()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with([
                'brand:id,name,slug',
                'images' => fn($q) => $q->orderByDesc('is_primary')->orderBy('sort_order')->limit(1),
                'score',
                'defaultVariant',
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest('published_at')
            ->take(8)
            ->get();

        return Inertia::render('Front/Product/Show', [
            'product'         => ProductDetailResource::make($product)->resolve(),
            // Product attributes
            'attributes' => $attributes,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    private function getProductAttributes(int $categoryId, ?string $locale = null)
    {
        $locale ??= app()->getLocale();

        return CategoryAttribute::query()
            ->where('category_id', $categoryId)
            ->with('attribute.group')
            ->orderBy('sort_order')
            ->get()
            ->filter(fn($item) => $item->attribute && $item->attribute->is_active)
            ->map(function ($item) use ($locale) {
                $attribute = $item->attribute;

                return [
                    'id' => $attribute->id,
                    'slug' => $attribute->slug,
                    'name' => $attribute->getTranslation('name', $locale, false),
                    'label' => $attribute->getTranslation('label', $locale, false),
                    'type' => $attribute->type,
                    'unit' => $attribute->unit,
                    'options' => $attribute->options ?? [],
                    'validation_rules' => $attribute->validation_rules ?? [],
                    'is_required' => (bool) $item->is_required,
                    'sort_order' => $item->sort_order,
                ];
            })
            ->values();
    }
}
