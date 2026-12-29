<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Resources\ProductDetailResource;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    //
    public function show(string $slug)
    {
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
                'activeAffiliates.priceHistories' => fn($q) => $q->limit(10),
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

        return Inertia::render('Product/Show', [
            'product'         => ProductDetailResource::make($product)->resolve(),
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
