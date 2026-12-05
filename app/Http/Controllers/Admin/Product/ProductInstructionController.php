<?php

namespace App\Http\Controllers\Admin\Product;

use App\Models\Product;
use App\Models\ProductInstruction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductInstructionController extends Controller
{
    //
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $product->usageInstructions()->create($data + ['sort_order' => 0]);

        return back()->with('success', 'Petunjuk penggunaan berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product, ProductInstruction $instruction)
    {
        $instruction = $product->usageInstructions()
            ->whereKey($instruction->getKey())->firstOrFail();

        $instruction->update($request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]));

        return back()->with('success', 'Petunjuk penggunaan berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductInstruction $instruction)
    {
        $product->usageInstructions()->whereKey($instruction->getKey())->firstOrFail()->delete();

        return back()->with('success', 'Petunjuk penggunaan berhasil dihapus.');
    }
}
