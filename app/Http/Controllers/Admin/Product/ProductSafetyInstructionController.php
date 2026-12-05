<?php

namespace App\Http\Controllers\Admin\Product;

use App\Models\Product;
use App\Models\ProductSafetyInstruction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductSafetyInstructionController extends Controller
{
    //
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $product->safetyInstructions()->create($data + ['sort_order' => 0]);

        return back()->with('success', 'Informasi keselamatan berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product, ProductSafetyInstruction $safetyInstruction)
    {
        $safetyInstruction = $product->safetyInstructions()
            ->whereKey($safetyInstruction->getKey())->firstOrFail();

        $safetyInstruction->update($request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]));

        return back()->with('success', 'Informasi keselamatan berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductSafetyInstruction $safetyInstruction)
    {
        $product->safetyInstructions()
            ->whereKey($safetyInstruction->getKey())->firstOrFail()->delete();

        return back()->with('success', 'Informasi keselamatan berhasil dihapus.');
    }
}
