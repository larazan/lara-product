<?php

namespace App\Http\Controllers\Admin\Product;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductIngredient;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductIngredientController extends Controller
{
    //
    public function store(Request $request, Product $product)
    {
        $data = $this->validatedData($request);

        // Pastikan ingredient yang dipilih memang tersedia.
        Ingredient::query()->findOrFail($data['ingredient_id']);

        // Satu ingredient hanya boleh tercatat sekali untuk setiap produk.
        $product->productIngredients()->create($data);

        return back()->with('success', 'Ingredient berhasil ditambahkan ke produk.');
    }

    public function update(
        Request $request,
        Product $product,
        ProductIngredient $productIngredient
    ) {
        $productIngredient = $product->productIngredients()
            ->whereKey($productIngredient->getKey())
            ->firstOrFail();

        $data = $this->validatedData(
            $request,
            $productIngredient->getKey()
        );

        $productIngredient->update($data);

        return back()->with('success', 'Ingredient produk berhasil diperbarui.');
    }

    public function destroy(
        Product $product,
        ProductIngredient $productIngredient
    ) {
        $productIngredient = $product->productIngredients()
            ->whereKey($productIngredient->getKey())
            ->firstOrFail();

        $productIngredient->delete();

        return back()->with('success', 'Ingredient berhasil dihapus dari produk.');
    }

    private function validatedData(
        Request $request,
        ?int $ignoreId = null
    ): array {
        return $request->validate([
            'ingredient_id' => [
                'required',
                'integer',
                'exists:ingredients,id',
                Rule::unique('product_ingredients', 'ingredient_id')
                    ->where(fn($query) => $query
                        ->where('product_id', $request->route('product')->id))
                    ->ignore($ignoreId),
            ],
            'is_active_ingredient' => ['required', 'boolean'],
            'percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ], [
            'ingredient_id.required' => 'Ingredient wajib dipilih.',
            'ingredient_id.exists' => 'Ingredient yang dipilih tidak ditemukan.',
            'ingredient_id.unique' => 'Ingredient ini sudah ditambahkan ke produk.',
            'percentage.numeric' => 'Persentase harus berupa angka.',
            'percentage.min' => 'Persentase tidak boleh kurang dari 0.',
            'percentage.max' => 'Persentase tidak boleh lebih dari 100.',
        ]);
    }
}
