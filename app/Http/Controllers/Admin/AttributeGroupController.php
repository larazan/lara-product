<?php

namespace App\Http\Controllers\Admin;

use App\Models\AttributeGroup;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Http\Resources\GroupResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class AttributeGroupController extends Controller
{
    //
    public function index(Request $request)
    {
        $page = 10;
        $sort = 'asc';
        $groups = AttributeGroup::when($request->q, function ($query, $q) {
            $locale = app()->getLocale();

            $query->where("name->{$locale}", 'like', "%{$q}%");
        })
            ->with('category:id,name')
            // ->when(request('sort'), function ($q) {
            //     $direction = request('direction', 'asc');
            //     $q->orderBy(request('sort'), $direction);
            // })
            ->orderBy('category_id')
            ->orderBy('order')
            ->paginate($page)
            ->withQueryString();

        $categories = Category::orderBy('name', 'asc')->get();

        return Inertia::render('Admin/AttributeGroup/Index', [
            'pageNumber' => $page,
            'categories' => $categories,
            'groups' => $groups,
            // 'groups' => GroupResource::collection($groups),
            'search' => $request->only('q'),
            'locales' => config('app.locales'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|array',
        ]);

        $attribute_group = new AttributeGroup();
        $attribute_group->category_id = $request->categoryId;
        // $attribute_group->name = $request->name;
        $attribute_group->setTranslations('name', $request->name);
        // $attribute_group->label = $request->label;
        $attribute_group->setTranslations('label', $request->label);
        $attribute_group->order = $request->order;
        $attribute_group->icon = $request->icon;
        $attribute_group->score_weight = $request->scoreWeight;

        $attribute_group->save();

        return redirect()->route('admin.attribute-groups.index')->with('success', 'Attribute Group created successfully.');
    }

    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|array',
        ]);

        $attribute_group = AttributeGroup::findOrFail($id);

        $attribute_group->category_id = $request->categoryId;
        // $attribute_group->name = $request->name;
        $attribute_group->setTranslations('name', $request->name);
        // $attribute_group->label = $request->label;
        $attribute_group->setTranslations('label', $request->label);
        $attribute_group->order = $request->order;
        $attribute_group->icon = $request->icon;
        $attribute_group->score_weight = $request->scoreWeight;

        $attribute_group->update();
        return redirect()->route('admin.attribute-groups.index')->with('success', 'Attribute Group updated successfully.');
    }

    public function destroy(string $id)
    {
        //
        $attribute_group = AttributeGroup::findOrFail($id);
        $attribute_group->delete();
        return redirect()->back()->with('success', 'Attribute Group deleted successfully.');
    }

    public function toggle(AttributeGroup $attribute_group, Request $request)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $attribute_group->update(['is_active' => $request->is_active]);

        return back()->with('success', 'Attribute Group status updated successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:attribute_groups,id'],
        ]);

        AttributeGroup::whereIn('id', $request->ids)->delete();

        return back()->with('success', 'Selected items deleted.');
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'orders' => ['required', 'array', 'min:1'],
            'orders.*.id' => ['required', 'integer', 'exists:attribute_groups,id'],
            'orders.*.order' => ['required', 'integer', 'min:1'],
        ]);

        $categoryId = (int) $validated['category_id'];

        DB::transaction(function () use ($validated, $categoryId) {
            foreach ($validated['orders'] as $index => $row) {
                AttributeGroup::query()
                    ->where('id', $row['id'])
                    ->where('category_id', $categoryId)
                    ->update([
                        'order' => $index + 1,
                    ]);
            }
        });

        return back();
    }
}
