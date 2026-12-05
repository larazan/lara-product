<?php

namespace App\Http\Controllers\Admin\Product;

use App\Models\CategoryLabel;
use App\Models\Label;
use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductLabelController extends Controller
{
    //
    public function index(Product $product)
    {
        $categoryLabels = CategoryLabel::query()
            ->with('label')
            ->where('category_id', $product->category_id)
            ->where('is_active', true)
            ->whereHas('label', fn($query) => $query->where('is_active', true))
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Admin/Product/Labels', [
            'product' => $product,
            'categoryLabels' => $categoryLabels,
            'productLabels' => $product->labels()->get(),
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'label_id' => ['required', 'integer', 'exists:labels,id'],
            'is_present' => ['required', 'boolean'],
            'value' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'source' => ['nullable', 'string', 'max:255'],
        ]);

        $this->ensureAvailableForCategory($product, (int) $data['label_id']);

        $pivot = [
            'is_present' => $data['is_present'],
            'value' => $data['value'] ?? null,
            'notes' => $data['notes'] ?? null,
            'source' => $data['source'] ?? null,
        ];

        if ($product->labels()->where('labels.id', $data['label_id'])->exists()) {
            $product->labels()->updateExistingPivot($data['label_id'], $pivot);
        } else {
            $product->labels()->attach($data['label_id'], $pivot);
        }

        return back()->with('success', 'Label produk berhasil disimpan.');
    }

    public function update(Request $request, Product $product, Label $label)
    {
        $this->ensureAvailableForCategory($product, (int) $label->id);

        abort_unless($product->labels()->where('labels.id', $label->id)->exists(), 404);

        $data = $request->validate([
            'is_present' => ['required', 'boolean'],
            'value' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'source' => ['nullable', 'string', 'max:255'],
        ]);

        $product->labels()->updateExistingPivot($label->id, $data);

        return back()->with('success', 'Label produk berhasil diperbarui.');
    }

    public function destroy(Product $product, Label $label)
    {
        abort_unless($product->labels()->where('labels.id', $label->id)->exists(), 404);

        $product->labels()->detach($label->id);

        return back()->with('success', 'Label produk berhasil dihapus.');
    }

    private function ensureAvailableForCategory(Product $product, int $labelId): void
    {
        $available = CategoryLabel::query()
            ->where('category_id', $product->category_id)
            ->where('label_id', $labelId)
            ->where('is_active', true)
            ->whereHas('label', fn($query) => $query->where('is_active', true))
            ->exists();

        abort_unless($available, 422, 'Label tidak tersedia untuk kategori produk ini.');
    }
}
