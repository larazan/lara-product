<?php

namespace App\Http\Controllers\Admin\Product;

use App\Models\Product;
use App\Models\ProductFaq;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductFaqController extends Controller
{
    //
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $product->faqs()->create($data + ['sort_order' => 0]);

        return back()->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product, ProductFaq $faq)
    {
        $faq = $product->faqs()->whereKey($faq->getKey())->firstOrFail();

        $faq->update($request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]));

        return back()->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductFaq $faq)
    {
        $product->faqs()->whereKey($faq->getKey())->firstOrFail()->delete();

        return back()->with('success', 'FAQ berhasil dihapus.');
    }

    public function updateOrder(Request $request, Product $product, ProductFaq $faq)
    {
        $order = $request->input('order');

        foreach ($order as $index => $id) {
            $product->faqs()->where('id', $id)->update(['order_position' => $index + 1]);
        }

        // return back()->with('success', 'FAQ order updated successfully!');
        return response()->json(['success' => true]);
    }
}
