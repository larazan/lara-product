<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdPlacement;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdPlacementController extends Controller
{
    //
    public function index(Request $request)
    {
        $page = 10;
        $sort = 'asc';
        $adPlacements = AdPlacement::when($request->q, function ($query, $q) {
            $query->where('name', 'like', '%' . $q . '%');
        })
            // ->with('company:id,name')
            // ->when(request('sort'), function ($q) {
            //     $direction = request('direction', 'asc');
            //     $q->orderBy(request('sort'), $direction);
            // })
            ->paginate($page)
            ->withQueryString();


        return Inertia::render('Admin/AdPlacement/Index', [
            'pageNumber' => $page,
            'adPlacements' => $adPlacements,
            'search' => $request->only('q'),
            'locales' => config('app.locales'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|array',
        ]);

        $adPlacement = new AdPlacement();
        $adPlacement->code = $request->code;
        $adPlacement->name = $request->name;
        $adPlacement->description = $request->description;
        $adPlacement->is_active = $request->is_active;

        $adPlacement->save();

        return redirect()->route('admin.ad-placement.index')->with('success', 'Adv Placement created successfully.');
    }

    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|array',
        ]);

        $adPlacement = AdPlacement::findOrFail($id);
        $adPlacement->code = $request->code;
        $adPlacement->name = $request->name;
        $adPlacement->description = $request->description;
        $adPlacement->is_active = $request->is_active;

        $adPlacement->update();
        return redirect()->route('admin.ad-placement.index')->with('success', 'Adv Placement updated successfully.');
    }

    public function destroy(string $id)
    {
        //
        $adPlacement = AdPlacement::findOrFail($id);
        $adPlacement->delete();
        return redirect()->back()->with('success', 'Adv Placement deleted successfully.');
    }

    public function toggle(AdPlacement $adPlacement, Request $request)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $adPlacement->update(['is_active' => $request->is_active]);

        return back()->with('success', 'Adv Placement status updated successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:adPlacements,id'],
        ]);

        AdPlacement::whereIn('id', $request->ids)->delete();

        return back()->with('success', 'Selected items deleted.');
    }
}
