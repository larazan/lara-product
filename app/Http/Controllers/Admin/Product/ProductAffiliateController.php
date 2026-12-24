<?php

namespace App\Http\Controllers\Admin\Product;

use App\Models\Product;
use App\Models\ProductAffiliate;
use App\Models\ProductAffiliatePriceHistory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function updatePrice(
        float $newPrice,
        string $source = 'manual'
    ): void {
        DB::transaction(function () use ($newPrice, $source) {

            $oldPrice = $this->price;

            // Tidak mencatat jika harga tidak berubah
            if (
                $oldPrice !== null &&
                (float) $oldPrice === $newPrice
            ) {
                return;
            }

            ProductAffiliatePriceHistory::create([
                'product_affiliate_id' => $this->id,
                'old_price' => $oldPrice,
                'new_price' => $newPrice,
                'currency' => $this->currency,
                'recorded_at' => now(),
                'source' => $source,
            ]);

            $this->update([
                'price' => $newPrice,
                'last_checked_at' => now(),
            ]);
        });
    }
}
