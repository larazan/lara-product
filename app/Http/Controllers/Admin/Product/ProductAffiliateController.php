<?php

namespace App\Http\Controllers\Admin\Product;

use App\Models\Product;
use App\Models\ProductAffiliate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductAffiliateController extends Controller
{
    //
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'url' => ['required', 'url', 'max:2048'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $product->affiliates()->create($data + ['is_active' => true]);

        return back()->with('success', 'Tautan affiliate berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product, ProductAffiliate $affiliate)
    {
        $affiliate = $product->affiliates()->whereKey($affiliate->getKey())->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'url' => ['required', 'url', 'max:2048'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'is_active' => ['required', 'boolean'],
        ]);

        $affiliate->update($data);

        return back()->with('success', 'Tautan affiliate berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductAffiliate $affiliate)
    {
        $product->affiliates()->whereKey($affiliate->getKey())->firstOrFail()->delete();

        return back()->with('success', 'Tautan affiliate berhasil dihapus.');
    }
}
