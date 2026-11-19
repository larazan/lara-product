<?php

namespace App\Http\Controllers;

use App\Services\Advertising\AdDeliveryService;
use Illuminate\Http\Request;

class AdDeliveryController extends Controller
{
    //
    public function show(
        Request $request,
        AdDeliveryService $deliveryService
    ) {
        $validated = $request->validate([
            'placement' => ['required', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'exclude_product_ids' => ['nullable', 'array', 'max:20'],
            'exclude_product_ids.*' => ['integer', 'distinct', 'exists:products,id'],
        ]);

        // Premium user tidak mendapatkan iklan berbayar.
        if (
            $request->user()?->is_premium
        ) {
            return response()->json([
                'ad' => null,
            ]);
        }

        $ad = $deliveryService->select(
            placementCode: $validated['placement'],
            categoryId: $validated['category_id'] ?? null,
            excludeProductIds: $validated['exclude_product_ids'] ?? [],
        );

        if (!$ad) {
            return response()->json([
                'ad' => null,
            ]);
        }

        return response()->json([
            'ad' => [
                'creative_id' => $ad['creative']->id,
                'campaign_id' => $ad['campaign']->id,
                'title' => $ad['creative']->title,
                'description' => $ad['creative']->description,
                'image' => $ad['creative']->image_path,
                'target_url' => $ad['creative']->target_url,
                'product' => $ad['creative']->product,
                'placement' => $ad['placement']->code,
                'sponsored' => true,
            ],
        ]);
    }
}
