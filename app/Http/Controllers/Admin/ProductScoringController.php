<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ProductAttributeScore;
use App\Services\ProductScoringService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductScoringController extends Controller
{
    //
    public function show(Product $product)
    {
        $product->load([
            'category.categoryAttributes.attribute.group',
            // 'category.categoryAttributes.score',
            'attributeScores.categoryAttribute.attribute.group',
            'score',
        ]);

        return inertia('Admin/Product/Scoring', [
            'product' => $product,
        ]);
    }

    public function recalculate(
        Product $product,
        ProductScoringService $service
    ) {
        $service->calculate($product);

        return back()->with(
            'success',
            'Product scores recalculated successfully.'
        );
    }

    public function updateAttribute(
        Request $request,
        Product $product,
        ProductAttributeScore $attributeScore
    ) {
        $validated = $request->validate([
            'manual_score' => [
                'nullable',
                'numeric',
                'between:0,100',
            ],

            'is_manual' => ['required', 'boolean'],

            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        abort_unless(
            $attributeScore->product_id === $product->id,
            404
        );

        $attributeScore->update([
            'manual_score' => $validated['is_manual']
                ? $validated['manual_score']
                : null,

            'is_manual' => $validated['is_manual'],

            'final_score' => $validated['is_manual']
                ? $validated['manual_score']
                : $attributeScore->calculated_score,

            'notes' => $validated['notes'] ?? null,
        ]);

        app(ProductScoringService::class)->calculate($product);

        return back()->with(
            'success',
            'Product attribute score updated successfully.'
        );
    }
}
