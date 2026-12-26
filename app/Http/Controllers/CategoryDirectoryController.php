<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoryDirectoryController extends Controller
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

        return Inertia::render('Categories/Index', [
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
}
