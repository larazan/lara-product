<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdPlacementRate;
use App\Http\Controllers\Controller;
use App\Models\AdPlacement;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdPlacementRateController extends Controller
{
    //
    public function index(Request $request)
    {
        $page = 10;
        $sort = 'asc';
        $filters = $request->only([
            'search',
            'placement_id',
            'status',
        ]);

        $rates = AdPlacementRate::query()
            ->with(['placement', 'category'])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('placement', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($request->placement_id, function ($query, $placementId) {
                $query->where('placement_id', $placementId);
            })
            ->when($request->status !== null && $request->status !== '', function ($query) use ($request) {
                $query->where('is_active', $request->status);
            })
            ->latest()
            ->paginate($page)
            ->withQueryString();

        return Inertia::render('Admin/AdPlacementRate/Index', [
            'pageNumber' => $page,
            'rates' => $rates,
            'categories' => Category::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
            'placements' => AdPlacement::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
            'search' => $request->only('q'),
            'filters' => $filters,
            'locales' => config('app.locales'),
        ]);
    }

    public function store(Request $request)
    {
        // $validated = $this->validateRate($request);

        // $this->ensureNoOverlappingRate($validated);

        // AdPlacementRate::create($validated);

        $request->validate([
            'placement_id' => 'required|numeric',
        ]);

        $placementRate = new AdPlacementRate();
        $placementRate->placement_id = $request->placement_id;
        $placementRate->category_id = $request->category_id;
        $placementRate->tokens_per_1000_impressions = $request->tokens_per_1000_impressions;
        $placementRate->description = $request->description;
        $placementRate->starts_at = $request->starts_at;
        $placementRate->ends_at = $request->ends_at;
        $placementRate->is_active = $request->is_active;

        $placementRate->save();

        return redirect()->route('admin.placementRate.index')->with('success', 'AdPlacementRate created successfully.');
    }

    public function update(Request $request, string $id) // AdPlacementRate $adPlacementRate
    {
        //
        $request->validate([
            'name' => 'required|array',
        ]);

        // $validated = $this->validateRate($request);
        //  $this->ensureNoOverlappingRate($validated, $adPlacementRate->id);

        $placementRate = AdPlacementRate::findOrFail($id);
        $placementRate->placement_id = $request->placement_id;
        $placementRate->category_id = $request->category_id;
        $placementRate->tokens_per_1000_impressions = $request->tokens_per_1000_impressions;
        $placementRate->description = $request->description;
        $placementRate->starts_at = $request->starts_at;
        $placementRate->ends_at = $request->ends_at;
        $placementRate->is_active = $request->is_active;

        $placementRate->update();
        return redirect()->route('admin.placementRate.index')->with('success', 'AdPlacementRate updated successfully.');
    }

    public function destroy(AdPlacementRate $adPlacementRate, string $id)
    {
        //
        if ($adPlacementRate->impressionStats()->exists()) {
            return back()->with(
                'error',
                'Tarif ini sudah digunakan dalam transaksi impresi. Nonaktifkan tarif, jangan menghapusnya.'
            );
        }

        $placementRate = AdPlacementRate::findOrFail($id);
        $placementRate->delete();
        return redirect()->back()->with('success', 'AdPlacementRate deleted successfully.');
    }

    public function toggle(AdPlacementRate $placementRate, Request $request)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $placementRate->update(['is_active' => $request->is_active]);

        return back()->with('success', 'AdPlacementRate status updated successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:placementRates,id'],
        ]);

        AdPlacementRate::whereIn('id', $request->ids)->delete();

        return back()->with('success', 'Selected items deleted.');
    }

    private function validateRate(Request $request): array
    {
        return $request->validate([
            'placement_id' => [
                'required',
                'exists:ad_placements,id',
            ],
            'category_id' => [
                'nullable',
                'exists:categories,id',
            ],
            'tokens_per_1000_impressions' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,4',
            ],
            'starts_at' => [
                'nullable',
                'date',
            ],
            'ends_at' => [
                'nullable',
                'date',
                'after:starts_at',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);
    }

    /**
     * Cegah dua tarif aktif dengan placement dan kategori
     * yang sama memiliki periode berlaku yang bertumpang tindih.
     */
    private function ensureNoOverlappingRate(
        array $data,
        ?int $ignoreId = null
    ): void {
        if (!$data['is_active']) {
            return;
        }

        $query = AdPlacementRate::query()
            ->where('placement_id', $data['placement_id'])
            ->where('is_active', true)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId));

        if ($data['category_id'] === null) {
            $query->whereNull('category_id');
        } else {
            $query->where('category_id', $data['category_id']);
        }

        $newStart = $data['starts_at'] ?? null;
        $newEnd = $data['ends_at'] ?? null;

        $query->where(function ($q) use ($newEnd) {
            if ($newEnd !== null) {
                $q->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', $newEnd);
            }
        });

        $query->where(function ($q) use ($newStart) {
            if ($newStart !== null) {
                $q->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', $newStart);
            }
        });

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'starts_at' => 'Periode tarif bertabrakan dengan tarif aktif lain untuk placement dan kategori yang sama.',
            ]);
        }
    }
}
