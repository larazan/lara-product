<?php

namespace App\Http\Controllers\Admin\Product;

use App\Models\Product;
use App\Models\ProductNutrition;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductNutritionController extends Controller
{
    //
    public function store(Request $request, Product $product)
    {
        $data = $this->validatedData($request);

        $product->nutrition()->updateOrCreate(
            ['product_id' => $product->id],
            $data
        );

        return back()->with('success', 'Informasi nutrisi berhasil disimpan.');
    }

    public function update(Request $request, Product $product, ProductNutrition $nutrition)
    {
        $nutrition = $product->nutrition()
            ->whereKey($nutrition->getKey())
            ->firstOrFail();

        $nutrition->update($this->validatedData($request));

        return back()->with('success', 'Informasi nutrisi berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductNutrition $nutrition)
    {
        $nutrition = $product->nutrition()
            ->whereKey($nutrition->getKey())
            ->firstOrFail();

        $nutrition->delete();

        return back()->with('success', 'Informasi nutrisi berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'serving_size' => ['nullable', 'string', 'max:100'],
            'calories' => ['nullable', 'numeric', 'min:0'],
            'total_fat' => ['nullable', 'numeric', 'min:0'],
            'saturated_fat' => ['nullable', 'numeric', 'min:0'],
            'carbohydrates' => ['nullable', 'numeric', 'min:0'],
            'sugars' => ['nullable', 'numeric', 'min:0'],
            'proteins' => ['nullable', 'numeric', 'min:0'],
            'sodium' => ['nullable', 'numeric', 'min:0'],
            'additional_nutrients' => ['nullable', 'array'],
            'additional_nutrients.*.name' => ['required_with:additional_nutrients', 'string', 'max:150'],
            'additional_nutrients.*.value' => ['nullable', 'string', 'max:100'],
            'additional_nutrients.*.unit' => ['nullable', 'string', 'max:50'],
        ]);

        $data['additional_nutrients'] = array_values(array_filter(
            $data['additional_nutrients'] ?? [],
            fn($item) => filled($item['name'] ?? null)
        ));

        return $data;
    }
}
