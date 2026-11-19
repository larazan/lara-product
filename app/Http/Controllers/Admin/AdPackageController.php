<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdPackage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdPackageController extends Controller
{
    //
    public function index(Request $request)
    {
        $page = 10;
        $sort = 'asc';
        $adPackages = AdPackage::when($request->q, function ($query, $q) {
            $query->where('name', 'like', '%' . $q . '%');
        })
            // ->with('company:id,name')
            // ->when(request('sort'), function ($q) {
            //     $direction = request('direction', 'asc');
            //     $q->orderBy(request('sort'), $direction);
            // })
            ->paginate($page)
            ->withQueryString();


        return Inertia::render('Admin/AdPackage/Index', [
            'pageNumber' => $page,
            'adPackages' => $adPackages,
            'search' => $request->only('q'),
            'locales' => config('app.locales'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|array',
        ]);

        $adPackage = new AdPackage();
        $adPackage->name = $request->name;
        $adPackage->token_amount = $request->token_amount;
        $adPackage->description = $request->description;
        $adPackage->price = $request->price;
        $adPackage->currency = $request->currency;
        $adPackage->is_active = $request->is_active;
        $adPackage->sort_order = $request->sort_order;

        $adPackage->save();

        return redirect()->route('admin.ad-packages.index')->with('success', 'Adv Package created successfully.');
    }

    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|array',
        ]);

        $adPackage = AdPackage::findOrFail($id);
        $adPackage->name = $request->name;
        $adPackage->token_amount = $request->token_amount;
        $adPackage->description = $request->description;
        $adPackage->price = $request->price;
        $adPackage->currency = $request->currency;
        $adPackage->is_active = $request->is_active;
        $adPackage->sort_order = $request->sort_order;

        $adPackage->update();
        return redirect()->route('admin.ad-packages.index')->with('success', 'Adv Package updated successfully.');
    }

    public function destroy(string $id)
    {
        //
        $adPackage = AdPackage::findOrFail($id);
        $adPackage->delete();
        return redirect()->back()->with('success', 'Adv Package deleted successfully.');
    }

    public function toggle(AdPackage $adPackage, Request $request)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $adPackage->update(['is_active' => $request->is_active]);

        return back()->with('success', 'Adv Package status updated successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:adPackages,id'],
        ]);

        AdPackage::whereIn('id', $request->ids)->delete();

        return back()->with('success', 'Selected items deleted.');
    }
}
