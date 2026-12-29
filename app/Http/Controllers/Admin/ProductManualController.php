<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ProductManual;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductManualController extends Controller
{
    //
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'language'   => ['nullable', 'string', 'max:10'],
            'version'    => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active'  => ['nullable', 'boolean'],
            'file'       => ['required', 'file', 'mimes:pdf', 'max:20480'], // Maks 20MB
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $safeFilename = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '-' . uniqid() . '.pdf';

        // Simpan ke storage/app/public/manuals/{product_id}/...
        $path = $file->storeAs("manuals/{$product->id}", $safeFilename, 'public');

        $product->manuals()->create([
            'title'      => $validated['title'],
            'language'   => $validated['language'] ?? 'id',
            'version'    => $validated['version'] ?? null,
            'file_path'  => $path,
            'file_name'  => $originalName,
            'file_size'  => $file->getSize(),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active'  => $validated['is_active'] ?? true,
        ]);

        return back()->with('success', 'Buku petunjuk berhasil diunggah.');
    }

    public function update(Request $request, Product $product, ProductManual $manual)
    {
        abort_unless($manual->product_id === $product->id, 404);

        $validated = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'language'   => ['nullable', 'string', 'max:10'],
            'version'    => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active'  => ['nullable', 'boolean'],
            'file'       => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $data = [
            'title'      => $validated['title'],
            'language'   => $validated['language'] ?? $manual->language,
            'version'    => $validated['version'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $manual->sort_order,
            'is_active'  => $validated['is_active'] ?? $manual->is_active,
        ];

        // Jika user mengunggah PDF baru untuk mengganti yang lama
        if ($request->hasFile('file')) {
            if ($manual->file_path && Storage::disk('public')->exists($manual->file_path)) {
                Storage::disk('public')->delete($manual->file_path);
            }

            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $safeFilename = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '-' . uniqid() . '.pdf';
            $path = $file->storeAs("manuals/{$product->id}", $safeFilename, 'public');

            $data['file_path'] = $path;
            $data['file_name'] = $originalName;
            $data['file_size'] = $file->getSize();
        }

        $manual->update($data);

        return back()->with('success', 'Buku petunjuk berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductManual $manual)
    {
        abort_unless($manual->product_id === $product->id, 404);

        if ($manual->file_path && Storage::disk('public')->exists($manual->file_path)) {
            Storage::disk('public')->delete($manual->file_path);
        }

        $manual->delete();

        return back()->with('success', 'Buku petunjuk berhasil dihapus.');
    }
}
