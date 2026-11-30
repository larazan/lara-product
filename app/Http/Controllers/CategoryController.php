<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;

class CategoryController extends Controller
{
    //
    public function index()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $categoryTree = $this->buildTree($categories);

        return Inertia::render('Categories/Index', [
            'categories' => $categoryTree,
        ]);
    }

    private function buildTree(
        Collection $categories,
        ?int $parentId = null
    ): array {
        return $categories
            ->where('parent_id', $parentId)
            ->map(function ($category) use ($categories) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'icon_svg' => $category->icon_svg,
                    'children' => $this->buildTree(
                        $categories,
                        $category->id
                    ),
                ];
            })
            ->values()
            ->all();
    }
}
