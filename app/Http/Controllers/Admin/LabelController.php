<?php

namespace App\Http\Controllers\Admin;

use App\Models\Label;
use App\Models\LabelGroup;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class LabelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $page = 10;
        $sort = 'asc';
        $filters = $request->only([
            'q',
            'group_id',
            'label_type',
            'is_active',
        ]);

        $labels = Label::query()
            ->with('group:id,name,slug')

            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->q;

                $query->where(function ($q) use ($search) {
                    $q->where('slug', 'like', "%{$search}%")
                        ->orWhere('name->en', 'like', "%{$search}%")
                        ->orWhere('name->id', 'like', "%{$search}%");
                });
            })

            ->when($request->filled('group_id'), function ($query) use ($request) {
                $query->where('label_group_id', $request->group_id);
            })

            ->when($request->filled('label_type'), function ($query) use ($request) {
                $query->where('label_type', $request->label_type);
            })

            ->when($request->filled('is_active'), function ($query) use ($request) {
                $query->where('is_active', $request->is_active);
            })

            ->latest()
            ->paginate($page)
            ->withQueryString();

        return Inertia::render('Admin/Label/IndexTwo', [
            'labels' => $labels,
            'pageNumber' => $page,
            'groups' => LabelGroup::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name', 'slug']),

            'filters' => $filters,

            'locales' => ['en', 'id'],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return Inertia::render('Admin/Label/Form', [
            'label' => null,
            'groups' => $this->getGroups(),
            'locales' => ['en', 'id'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $this->validateLabel($request);

        $request->validate([
            'name' => 'required|array',
        ]);

        $label = new Label();
        $label->label_group_id = $request->label_group_id;
        $label->name = $request->name;
        $label->description = $request->description;
        $label->label_type = $request->label_type;
        $label->severity = $request->severity;

        // upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $uniqueName = time() . '-' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            // $image->move('image', $uniqueName);

            // WebP
            // Initialize Intervention Image Manager with the desired driver
            // GD is usually a safe bet, ensure it's installed on your server
            $manager = new ImageManager(new Driver());

            // Read the uploaded image from its temporary path
            $img = $manager->read($image->getRealPath());

            // Generate a unique filename for the WebP image
            $fileName = $uniqueName . '.webp';
            // Encode the image to WebP format with desired quality (e.g., 80%)
            $encodedImage = $img->toWebp(quality: 80);

            // Define the storage path (e.g., 'public/uploads')
            $filePath = 'uploads/labels/' . $fileName;

            // Store the WebP image using Laravel's Storage facade
            Storage::disk('public')->put($filePath, $encodedImage);

            $label->icon = $filePath;
        }

        $label->save();

        return redirect()
            ->route('admin.labels.index')
            ->with('success', 'Label created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Label $label)
    {
        //
        return Inertia::render('Admin/Label/Form', [
            'label' => $label,
            'groups' => $this->getGroups(),
            'locales' => ['en', 'id'],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|array',
        ]);

        $label = Label::findOrFail($id);
        $label->label_group_id = $request->label_group_id;
        $label->name = $request->name;
        $label->description = $request->description;
        $label->label_type = $request->label_type;
        $label->severity = $request->severity;

        // upload image
        if ($request->hasFile('image')) {
            // delete image
            $this->deleteImage($id);

            $image = $request->file('image');
            $uniqueName = time() . '-' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            // $image->move('image', $uniqueName);

            // WebP
            // Initialize Intervention Image Manager with the desired driver
            // GD is usually a safe bet, ensure it's installed on your server
            $manager = new ImageManager(new Driver());

            // Read the uploaded image from its temporary path
            $img = $manager->read($image->getRealPath());

            // Generate a unique filename for the WebP image
            $fileName = $uniqueName . '.webp';
            // Encode the image to WebP format with desired quality (e.g., 80%)
            $encodedImage = $img->toWebp(quality: 80);

            // Define the storage path (e.g., 'public/uploads')
            $filePath = 'uploads/labels/' . $fileName;

            // Store the WebP image using Laravel's Storage facade
            Storage::disk('public')->put($filePath, $encodedImage);

            $label->icon = $filePath;
        }

        $label->update();

        return redirect()
            ->route('admin.labels.index')
            ->with('success', 'Label updated successfully.');
    }

    public function deleteImage($id = null)
    {
        $image = Label::findOrFail($id);
        $path = 'storage/';

        // ORIGINAL 
        if ($image->icon || File::exists(public_path($path . $image->icon))) {
            File::delete(public_path($path . $image->icon));
        }

        return true;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Label $label)
    {
        //
        $label->delete();

        return redirect()
            ->route('admin.labels.index')
            ->with('success', 'Label deleted successfully.');
    }

    public function toggle(Label $label, Request $request)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $label->update(['is_active' => $request->is_active]);

        return back()->with('success', 'Label status updated successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:label_groups,id'],
        ]);

        Label::whereIn('id', $request->ids)->delete();

        return back()->with('success', 'Selected items deleted.');
    }

    /**
     * Validation rules.
     */
    private function validateLabel(
        Request $request,
        ?Label $label = null
    ): array {

        return $request->validate([
            'label_group_id' => [
                'required',
                'exists:label_groups,id',
            ],

            'name' => [
                'required',
                'array',
            ],

            'name.en' => [
                'required',
                'string',
                'max:150',
            ],

            'name.id' => [
                'required',
                'string',
                'max:150',
            ],

            'slug' => [
                'required',
                'string',
                'max:180',
                'alpha_dash',
                Rule::unique('labels', 'slug')
                    ->ignore($label?->id),
            ],

            'description' => [
                'nullable',
                'array',
            ],

            'description.en' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'description.id' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:255',
            ],

            'label_type' => [
                'required',
                Rule::in([
                    'marketing',
                    'certification',
                    'regulatory',
                    'safety',
                ]),
            ],

            'severity' => [
                'required',
                Rule::in([
                    'info',
                    'low',
                    'medium',
                    'high',
                    'critical',
                ]),
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ]);
    }

    /**
     * Get active label groups.
     */
    private function getGroups()
    {
        return LabelGroup::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($group) {
                return [
                    'id' => $group->id,
                    'slug' => $group->slug,
                    'name' => $group->getTranslations('name'),
                ];
            });
    }
}
