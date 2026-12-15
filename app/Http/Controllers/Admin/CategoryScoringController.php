<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\AttributeScore;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CategoryScoringController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/CategoryScoring/Index');
    }

    //
    public function edit(Category $category)
    {
        $attributes = CategoryAttribute::with([
            'attribute.group',

        ])
            ->where('category_id', $category->id)
            ->get();

        return Inertia::render('Admin/CategoryScoring/Edit', [
            'category' => $category,
            'attributes' => $attributes,
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'attributes' => ['required', 'array'],

            'attributes.*.id' => [
                'required',
                'integer',
                'exists:category_attributes,id',
            ],

            'attributes.*.is_scoring' => [
                'required',
                'boolean',
            ],

            'attributes.*.weight' => [
                'nullable',
                'numeric',
                'min:0.01',
                'max:100',
            ],

            'attributes.*.higher_is_better' => [
                'nullable',
                'boolean',
            ],

            'attributes.*.scoring_method' => [
                'nullable',
                'in:range,threshold,benchmark,manual,boolean,options',
            ],

            'attributes.*.scoring_config' => [
                'nullable',
                'array',
            ],
        ]);

        DB::transaction(function () use ($validated, $category) {

            foreach ($validated['attributes'] as $item) {

                $categoryAttribute = CategoryAttribute::where(
                    'category_id',
                    $category->id
                )->findOrFail($item['id']);

                $categoryAttribute->update([
                    'is_scoring' => $item['is_scoring'],
                ]);

                if (!$item['is_scoring']) {
                    $categoryAttribute->score()->delete();
                    continue;
                }

                $categoryAttribute->score()->updateOrCreate(
                    [],
                    [
                        'weight' => $item['weight'] ?? 1,
                        'higher_is_better' =>
                        $item['higher_is_better'] ?? true,
                        'scoring_method' =>
                        $item['scoring_method'] ?? 'range',
                        'scoring_config' =>
                        $item['scoring_config'] ?? [],
                    ]
                );
            }
        });

        return back()->with(
            'success',
            'Scoring configuration updated successfully.'
        );
    }
}
