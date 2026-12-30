<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    //
    public function index(Request $request): Response
    {
        $locale = app()->getLocale();
        $search = trim((string) $request->string('q'));

        $roots = Category::query()
            ->active()
            ->parents()
            ->withCount('products')
            ->with([
                'childrenRecursive' => function ($query) {
                    $query->where('is_active', true)->withCount('products');
                },
            ])
            ->orderBy('id')
            ->get();

        $tree = $roots
            ->map(fn(Category $category) => $this->formatNode($category, $locale))
            ->when($search !== '', function ($collection) use ($search) {
                $needle = mb_strtolower($search);

                return $collection->filter(function (array $node) use ($needle) {
                    return $this->matchesSearch($node, $needle);
                })->values();
            })
            ->values();

        return Inertia::render('Front/Category/Index', [
            'categories' => $tree,
            'filters' => [
                'q' => $search,
            ],
            'stats' => [
                'root_count' => $roots->count(),
                'total_products' => (int) Category::query()->active()->withCount('products')->get()->sum('products_count'),
            ],
        ]);
    }

    private function formatNode(Category $category, string $locale): array
    {
        $names = is_array($category->name) ? $category->name : [];
        $title = $names[$locale]
            ?? $names['en']
            ?? (reset($names) ?: $category->slug);

        $children = $category->relationLoaded('childrenRecursive')
            ? $category->childrenRecursive
            ->map(fn(Category $child) => $this->formatNode($child, $locale))
            ->values()
            ->all()
            : [];

        return [
            'id' => $category->id,
            'title' => $title,
            'slug' => $category->slug,
            'url' => url('/category/' . $category->slug),
            'description' => $category->description,
            'icon_svg' => $category->icon_svg,
            'products_count' => (int) ($category->products_count ?? 0),
            'children' => $children,
        ];
    }

    private function matchesSearch(array $node, string $needle): bool
    {
        $haystack = mb_strtolower(
            ($node['title'] ?? '') . ' ' . ($node['description'] ?? '') . ' ' . ($node['slug'] ?? '')
        );

        if (str_contains($haystack, $needle)) {
            return true;
        }

        foreach ($node['children'] ?? [] as $child) {
            if ($this->matchesSearch($child, $needle)) {
                return true;
            }
        }

        return false;
    }

    public function show(Request $request, string $categorySlug): Response
    {
        $locale = app()->getLocale();

        $category = Category::query()
            ->active()
            ->where('slug', $categorySlug)
            ->with([
                'parent',
                'childrenRecursive' => fn($q) => $q->where('is_active', true),
                'labels' => fn($q) => $q->wherePivot('is_active', true)->orderBy('category_labels.sort_order'),
                'categoryAttributes' => fn($q) => $q
                    ->orderBy('sort_order')
                    ->with(['attribute.group']),
            ])
            ->firstOrFail();

        $categoryIds = $this->collectCategoryIds($category);

        // 1. Ambil filter aktif dari query string
        $filters = [
            'q' => trim((string) $request->string('q')),
            'brands' => array_values(array_filter(array_map('intval', (array) $request->input('brands', [])))),
            'labels' => array_values(array_filter(array_map('intval', (array) $request->input('labels', [])))),
            'year_min' => $request->filled('year_min') ? (int) $request->input('year_min') : null,
            'year_max' => $request->filled('year_max') ? (int) $request->input('year_max') : null,
            'sort' => in_array($request->string('sort')->toString(), ['score', 'newest', 'rating', 'name'], true)
                ? $request->string('sort')->toString()
                : 'score',
            'attrs' => is_array($request->input('attrs')) ? $request->input('attrs') : [],
        ];

        // 2. Bangun definisi filter dinamis khusus kategori ini
        $filterSchema = $this->buildFilterSchema($category, $categoryIds);

        // 3. Query produk
        $query = Product::query()
            ->active()
            ->published()
            ->whereIn('category_id', $categoryIds)
            ->with([
                'brand:id,name,slug,logo',
                'category:id,name,slug',
                'score:id,product_id,overall_score',
                'images' => fn($q) => $q->orderBy('sort_order')->limit(1),
                'attributeValues' => fn($q) => $q->with('attribute:id,name,label,unit'),
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($filters['q'] !== '') {
            $term = '%' . $filters['q'] . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('model_number', 'like', $term);
            });
        }

        if (! empty($filters['brands'])) {
            $query->whereIn('brand_id', $filters['brands']);
        }

        if ($filters['year_min'] !== null) {
            $query->where('year', '>=', $filters['year_min']);
        }
        if ($filters['year_max'] !== null) {
            $query->where('year', '<=', $filters['year_max']);
        }

        if (! empty($filters['labels'])) {
            $query->whereHas('labels', function ($q) use ($filters) {
                $q->whereIn('labels.id', $filters['labels'])
                    ->where('product_labels.is_present', true);
            });
        }

        // Filter dinamis per atribut kategori (select/boolean/range)
        foreach ($filterSchema['attributes'] as $attrDef) {
            $key = $attrDef['name'];
            $rawVal = $filters['attrs'][$key] ?? null;

            if ($rawVal === null || $rawVal === '') {
                continue;
            }

            if ($attrDef['type'] === 'range' && is_array($rawVal)) {
                $min = isset($rawVal['min']) && $rawVal['min'] !== '' ? (float) $rawVal['min'] : null;
                $max = isset($rawVal['max']) && $rawVal['max'] !== '' ? (float) $rawVal['max'] : null;

                if ($min !== null || $max !== null) {
                    $query->whereHas('attributeValues', function ($q) use ($attrDef, $min, $max) {
                        $q->where('attribute_id', $attrDef['id']);
                        if ($min !== null) {
                            $q->whereRaw('CAST(value AS DECIMAL(14,4)) >= ?', [$min]);
                        }
                        if ($max !== null) {
                            $q->whereRaw('CAST(value AS DECIMAL(14,4)) <= ?', [$max]);
                        }
                    });
                }
            } elseif ($attrDef['type'] === 'boolean') {
                if (in_array((string) $rawVal, ['1', 'true'], true)) {
                    $query->whereHas('attributeValues', function ($q) use ($attrDef) {
                        $q->where('attribute_id', $attrDef['id'])
                            ->whereIn('value', ['1', 'true', 'yes', 'ya']);
                    });
                }
            } else {
                $values = is_array($rawVal) ? $rawVal : [$rawVal];
                $values = array_values(array_filter($values, fn($v) => $v !== null && $v !== ''));
                if (! empty($values)) {
                    $query->whereHas('attributeValues', function ($q) use ($attrDef, $values) {
                        $q->where('attribute_id', $attrDef['id'])
                            ->whereIn('value', $values);
                    });
                }
            }
        }

        // Sorting
        match ($filters['sort']) {
            'newest' => $query->orderByDesc('year')->orderByDesc('published_at'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            'name' => $query->orderBy('name'),
            default => $query->leftJoin('product_scores', 'products.id', '=', 'product_scores.product_id')
                ->orderByDesc('product_scores.overall_score')
                ->orderByDesc('products.is_featured')
                ->select('products.*'),
        };

        $products = $query->paginate(24)->withQueryString();

        $categoryNames = is_array($category->name) ? $category->name : [];
        $categoryTitle = $category->getTranslation('name', $locale, false)
            ?: $category->getTranslation('name', 'en', false)
            ?: $category->slug;

        return Inertia::render('Front/Category/Show', [
            'locale' => $locale,
            'category' => [
                'id' => $category->id,
                'title' => $categoryTitle,
                'slug' => $category->slug,
                'description' => $category->description,
                'breadcrumb' => $category->breadcrumb,
                'subcategories' => $category->childrenRecursive->map(fn(Category $c) => [
                    'id' => $c->id,
                    'title' => $c->title,
                    'slug' => $c->slug,
                    'url' => url("/{$c->slug}"),
                ])->values(),
            ],
            'filterSchema' => $filterSchema,
            'filters' => $filters,
            'products' => $products->through(fn(Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'url' => $p->url,
                'year' => $p->year,
                'brand' => $p->brand ? [
                    'id' => $p->brand->id,
                    'name' => $p->brand->name,
                    'slug' => $p->brand->slug,
                ] : null,
                'thumbnail' => $p->thumbnail,
                'score' => $p->score?->overall_score,
                'rating' => round((float) ($p->reviews_avg_rating ?? 0), 1),
                'reviews_count' => (int) ($p->reviews_count ?? 0),
                'highlights' => $p->attributeValues->take(4)->map(fn($av) => [
                    'label' => $av->attribute?->label ?? $av->attribute?->name,
                    'value' => $av->formatted_value ?? $av->value,
                    'unit' => $av->attribute?->unit,
                ])->values(),
            ]),
        ]);
    }

    private function collectCategoryIds(Category $category): array
    {
        $ids = [$category->id];
        foreach ($category->childrenRecursive ?? [] as $child) {
            $ids = array_merge($ids, $this->collectCategoryIds($child));
        }

        return array_values(array_unique($ids));
    }

    private function buildFilterSchema(Category $category, array $categoryIds): array
    {
        $brandIds = Product::query()
            ->active()
            ->whereIn('category_id', $categoryIds)
            ->whereNotNull('brand_id')
            ->distinct()
            ->pluck('brand_id');

        $brands = Brand::query()
            ->active()
            ->whereIn('id', $brandIds)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $yearBounds = Product::query()
            ->active()
            ->whereIn('category_id', $categoryIds)
            ->whereNotNull('year')
            ->selectRaw('MIN(year) as min_year, MAX(year) as max_year')
            ->first();

        $attributes = [];
        foreach ($category->categoryAttributes as $ca) {
            $attr = $ca->attribute;
            if (! $attr) {
                continue;
            }

            // Deteksi tipe filter dari data/konfigurasi atribut (fallback aman)
            $dataType = $attr->data_type ?? 'select';
            $isNumeric = in_array($dataType, ['integer', 'decimal', 'float', 'number'], true);

            $distinctValues = DB::table('product_attribute_values as pav')
                ->join('products as p', 'p.id', '=', 'pav.product_id')
                ->whereIn('p.category_id', $categoryIds)
                ->where('p.is_active', true)
                ->where('pav.attribute_id', $attr->id)
                ->whereNotNull('pav.value')
                ->where('pav.value', '!=', '')
                ->pluck('pav.value');

            $entry = [
                'id' => $attr->id,
                'name' => $attr->name,
                'label' => $attr->label ?? $attr->name,
                'group' => $attr->group?->label ?? 'Specifications',
                'unit' => $attr->unit ?? null,
                'is_scoring' => (bool) $ca->is_scoring,
                'type' => 'select',
                'options' => [],
                'min' => null,
                'max' => null,
            ];

            if ($dataType === 'boolean') {
                $entry['type'] = 'boolean';
            } elseif ($isNumeric && $distinctValues->count() > 0) {
                $nums = $distinctValues->map(fn($v) => is_numeric($v) ? (float) $v : null)->filter(fn($v) => $v !== null);
                if ($nums->count() >= 2 && $nums->min() !== $nums->max()) {
                    $entry['type'] = 'range';
                    $entry['min'] = $nums->min();
                    $entry['max'] = $nums->max();
                }
            } else {
                $entry['type'] = 'select';
                $entry['options'] = $distinctValues
                    ->countBy()
                    ->sortDesc()
                    ->take(15)
                    ->map(fn($count, $val) => ['value' => (string) $val, 'count' => $count])
                    ->values()
                    ->all();
            }

            $attributes[] = $entry;
        }

        return [
            'brands' => $brands,
            'year' => [
                'min' => $yearBounds?->min_year,
                'max' => $yearBounds?->max_year,
            ],
            'labels' => $category->labels->map(fn($l) => [
                'id' => $l->id,
                'name' => $l->name,
            ])->values(),
            'attributes' => $attributes,
        ];
    }
}
