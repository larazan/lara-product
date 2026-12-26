<?php

namespace App\Http\Controllers;

use App\Models\AttributeGroup;
use App\Models\CategoryAttribute;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CompareController extends Controller
{
    //
    public function show(Request $request, string $locale, string $slugs): Response|RedirectResponse
    {
        app()->setLocale($locale);

        $slugList = collect(explode('-vs-', $slugs))
            ->map(fn(string $s) => trim($s))
            ->filter()
            ->unique()
            ->take(4)
            ->values();

        abort_if($slugList->isEmpty(), 404);

        $products = Product::query()
            ->active()
            ->published()
            ->whereIn('slug', $slugList)
            ->with([
                'brand:id,name,slug,logo',
                'category:id,name,slug',
                'score:id,product_id,overall_score',
                'images' => fn($q) => $q->orderBy('sort_order')->limit(1),
                'attributeValues.attribute.group',
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->get()
            ->sortBy(fn(Product $p) => $slugList->search($p->slug))
            ->values();

        abort_if($products->isEmpty(), 404);

        // Kunci kategori ke produk pertama (hanya boleh compare se-kategori)
        $primaryCategoryId = $products->first()->category_id;
        $sameCategoryProducts = $products->where('category_id', $primaryCategoryId)->values();

        if ($sameCategoryProducts->count() !== $products->count()) {
            $cleanSlugs = $sameCategoryProducts->pluck('slug')->implode('-vs-');

            return redirect()
                ->route('compare.show', ['locale' => $locale, 'slugs' => $cleanSlugs])
                ->with('error', 'Hanya produk dalam kategori yang sama yang dapat dibandingkan.');
        }

        $category = $sameCategoryProducts->first()->category;

        // Ambil atribut yang diizinkan di kategori ini (is_comparable = true)
        $categoryAttrIds = CategoryAttribute::query()
            ->forCategory($primaryCategoryId)
            ->pluck('attribute_id');

        $groups = AttributeGroup::query()
            ->where('category_id', $primaryCategoryId)
            ->ordered()
            ->with([
                'attributes' => function ($q) use ($categoryAttrIds) {
                    $q->where('is_active', true)
                        ->where('is_comparable', true)
                        ->when($categoryAttrIds->isNotEmpty(), fn($sub) => $sub->whereIn('id', $categoryAttrIds))
                        ->ordered();
                },
            ])
            ->get();

        // Bentuk matriks spesifikasi per grup ala GSMArena
        $specGroups = $groups->map(function (AttributeGroup $group) use ($sameCategoryProducts, $locale) {
            $rows = $group->attributes->map(function ($attr) use ($sameCategoryProducts) {
                $cells = $sameCategoryProducts->map(function (Product $product) use ($attr) {
                    $valModel = $product->attributeValues->firstWhere('attribute_id', $attr->id);

                    $raw = $valModel?->value;
                    $display = '-';

                    if ($valModel && $raw !== null && $raw !== '') {
                        if ($attr->type === 'boolean') {
                            $display = $valModel->booleanText();
                        } else {
                            $display = $valModel->formatted_value;
                        }
                    }

                    return [
                        'product_id' => $product->id,
                        'raw' => $raw,
                        'numeric' => $valModel?->numeric_value,
                        'display' => $display,
                    ];
                })->values();

                // Deteksi apakah ada perbedaan nilai antar produk
                $uniqueDisplay = $cells->pluck('display')->unique();
                $isDifferent = $uniqueDisplay->count() > 1;

                // Highlight angka tertinggi untuk tipe number (opsional)
                $winnerProductId = null;
                if ($attr->type === 'number' && $isDifferent) {
                    $numericCells = $cells->filter(fn($c) => $c['numeric'] !== null);
                    if ($numericCells->count() >= 2) {
                        $max = $numericCells->max('numeric');
                        $leaders = $numericCells->where('numeric', $max);
                        if ($leaders->count() === 1) {
                            $winnerProductId = $leaders->first()['product_id'];
                        }
                    }
                }

                return [
                    'attribute_id' => $attr->id,
                    'label' => $attr->display_name,
                    'type' => $attr->type,
                    'unit' => $attr->unit,
                    'is_different' => $isDifferent,
                    'winner_product_id' => $winnerProductId,
                    'values' => $cells,
                ];
            })->values();

            $groupLabel = $group->getTranslation('label', $locale, true) ?: $group->getTranslation('name', $locale, true);

            return [
                'id' => $group->id,
                'label' => $groupLabel,
                'icon' => $group->icon,
                'rows' => $rows,
            ];
        })->filter(fn(array $g) => $g['rows']->isNotEmpty())->values();

        return Inertia::render('Compare/Show', [
            'locale' => $locale,
            'category' => [
                'id' => $category->id,
                'title' => $category->title,
                'slug' => $category->slug,
                'url' => url("/{$locale}/{$category->slug}"),
            ],
            'products' => $sameCategoryProducts->map(fn(Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'url' => $p->url,
                'year' => $p->year,
                'brand' => $p->brand?->name,
                'thumbnail' => $p->thumbnail,
                'score' => $p->score?->overall_score,
                'rating' => round((float) ($p->reviews_avg_rating ?? 0), 1),
                'reviews_count' => (int) ($p->reviews_count ?? 0),
            ])->values(),
            'specGroups' => $specGroups,
            'flash' => [
                'error' => $request->session()->get('error'),
            ],
        ]);
    }

    /**
     * Pencarian produk se-kategori untuk slot "Compare with..." ala GSMArena
     */
    public function search(Request $request, string $locale): JsonResponse
    {
        $categoryId = (int) $request->input('category_id');
        $term = trim((string) $request->string('q'));
        $excludeIds = array_values(array_filter(array_map('intval', (array) $request->input('exclude', []))));

        abort_if($categoryId <= 0, 422, 'category_id is required.');

        $items = Product::query()
            ->active()
            ->published()
            ->where('category_id', $categoryId)
            ->when(! empty($excludeIds), fn($q) => $q->whereNotIn('id', $excludeIds))
            ->when($term !== '', fn($q) => $q->where(function ($sub) use ($term) {
                $sub->where('name', 'like', "%{$term}%")
                    ->orWhere('model_number', 'like', "%{$term}%");
            }))
            ->with([
                'brand:id,name',
                'images' => fn($q) => $q->orderBy('sort_order')->limit(1),
            ])
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(fn(Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'brand' => $p->brand?->name,
                'thumbnail' => $p->thumbnail,
            ]);

        return response()->json($items);
    }
}
