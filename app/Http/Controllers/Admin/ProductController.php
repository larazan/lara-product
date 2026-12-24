<?php

namespace App\Http\Controllers\Admin;

use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\CategoryLabel;
use App\Models\Company;
use App\Models\Country;
use App\Models\Product;
use App\Models\Ingredient;
use App\Models\ProductAffiliate;
use App\Models\ProductAttributeValue;
use App\Models\ProductFaq;
use App\Models\ProductImage;
use App\Models\ProductInstruction;
use App\Models\ProductNutrition;
use App\Models\ProductSafetyInstruction;
use App\Models\ProductVariant;
use App\Models\ProductVariantAttributeValue;
use App\Helpers\ImageUploadHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class ProductController extends Controller
{
    //
    public function index(Request $request)
    {
        $page = 10;
        $sort = 'asc';
        $products = Product::when($request->q, function ($query, $q) {
            $query->where('name', 'like', '%' . $q . '%');
        })
            ->with([
                'brand:id,name',
                'category:id,name',
                'country:id,name',
                'company:id,name'
            ])
            ->when(
                $request->filled('category_id'),
                fn($q) => $q->where('category_id', $request->integer('category_id'))
            )
            ->when(
                $request->filled('search'),
                function ($q) use ($request) {
                    $search = $request->string('search')->toString();

                    $q->where(function ($sub) use ($search) {
                        $sub->whereHas('category', function ($catQuery) use ($search) {
                            $catQuery->where('name', 'like', "%{$search}%");
                        })->orWhereHas('product', function ($attrQuery) use ($search) {
                            $attrQuery->where('name', 'like', "%{$search}%");
                        });
                    });
                }
            )
            ->orderBy('id')
            ->paginate($page)
            ->withQueryString();

        $brands = Brand::orderBy('name', 'asc')->get();
        $categories = Category::orderBy('name', 'asc')->get();
        $countries = Country::orderBy('name', 'asc')->get();
        $companies = Company::orderBy('name', 'asc')->get();


        return Inertia::render('Admin/Product/Index', [
            'page' => $page,
            'products' => $products,
            'brands' => $brands,
            'categories' => $categories,
            'companies' => $companies,
            'countries' => $countries,
            'search' => $request->only('q'),
            'locales' => config('app.locales'),
            'filters' => $request->only([
                'category_id',
                'search',
            ]),
        ]);
    }

    public function create()
    {
        $locale = app()->getLocale();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('slug')
            ->get()
            ->map(fn($category) => [
                'id' => $category->id,
                'name' => $category->getTranslation('name', $locale, false),
                'parent_id' => $category->parent_id,
            ]);

        $catParent = Category::orderBy('name', 'asc')->get();

        return Inertia::render('Admin/Product/CreateTwo', [
            'categories' => $categories,
            'parentOption' => $catParent,
            'brands' => Brand::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
            'companies' => Company::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
            'countries' => Country::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code', 'icon']),
            'locales' => ['en', 'id'],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|array',
        ]);

        $product = new Product();
        $product->user_id = Auth::user()->id;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->company_id = $request->company_id;
        $product->country_id = $request->country_id;

        $product->name = $request->name;
        $product->model_number = $request->model_number;
        $product->description = $request->description;
        $product->year = $request->year;
        $product->meta_title = $request->meta_title;
        $product->meta_description = $request->meta_description;
        $product->metadata = $request->metadata;
        $product->is_featured = $request->is_featured;
        $product->is_active = $request->is_active;

        $product->save();

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        /*
        |--------------------------------------------------------------------------
        | Load Product Relationships
        |--------------------------------------------------------------------------
        */

        $product->load([
            'attributeValues.attribute.group',
            'variants.attributeValues.attribute',
            'images',
            'affiliates',
            'faqs',
            'usageInstructions',
            'productIngredients.ingredient',
            'nutrition',
            'safetyInstructions',
            'labels.group',
            'formSteps',
        ]);

        $locale = app()->getLocale();

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('slug')
            ->get()
            ->map(fn($category) => [
                'id' => $category->id,
                'name' => $category->getTranslation('name', $locale, false),
                'parent_id' => $category->parent_id,
            ]);

        /*
        |--------------------------------------------------------------------------
        | Ingredients
        |--------------------------------------------------------------------------
        */

        $ingredients = Ingredient::query()
            // ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'inci_name']);

        $productIngredients = $product->productIngredients;

        /*
        |--------------------------------------------------------------------------
        | Product Attributes
        |--------------------------------------------------------------------------
        */

        $attributes = $this->getProductAttributes(
            $product->category_id,
            $locale
        );

        $variantAttributes =  $this->getVariantAttributes(
            $product->category_id,
            $locale
        );

        /*
        |--------------------------------------------------------------------------
        | Product Labels
        |--------------------------------------------------------------------------
        */

        $categoryLabels = CategoryLabel::query()
            ->with(['label.group'])
            ->where('category_id', $product->category_id)
            ->where('is_active', true)
            ->whereHas('label', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('sort_order')
            ->get();

        $productLabels = $product->labels()
            ->get()
            ->keyBy('id');

        $labels = $categoryLabels->map(function ($categoryLabel) use ($productLabels) {
            $label = $categoryLabel->label;
            $existing = $productLabels->get($label->id);

            return [
                'label_id' => $label->id,
                'name' => $label->getTranslations('name'),
                'slug' => $label->slug,
                'icon' => $label->icon,
                'label_type' => $label->label_type,
                'severity' => $label->severity,

                'group' => $label->group
                    ? $label->group->getTranslations('name')
                    : null,

                'is_required' => $categoryLabel->is_required,

                'selected' => $categoryLabel->is_required
                    || (bool) $existing,

                'is_reviewed' => (bool) $existing,

                'is_present' => $existing
                    ? (bool) $existing->pivot->is_present
                    : false,

                'value' => $existing?->pivot->value ?? '',
                'notes' => $existing?->pivot->notes ?? '',
                'source' => $existing?->pivot->source ?? '',

                'is_verified' => $existing
                    ? (bool) $existing->pivot->is_verified
                    : false,
            ];
        })->values();

        /*
        |--------------------------------------------------------------------------
        | Nutrition
        |--------------------------------------------------------------------------
        */

        $nutrition = $product->nutrition;

        /*
        |--------------------------------------------------------------------------
        | Media
        |--------------------------------------------------------------------------
        */

        $images = $product->images;

        // Jika tabel ProductVideo sudah tersedia,
        // ganti dengan relasi videos milik Product.

        $videos = [];

        return Inertia::render('Admin/Product/Edit', [
            'product' => $product,
            'categories' => $categories,
            'parentOption' => Category::orderBy('name')->get(),
            'brands' => Brand::where('is_active', true)->orderBy('name')->get(),
            'companies' => Company::where('is_active', true)->orderBy('name')->get(),
            'countries' => Country::where('is_active', true)->orderBy('name')->get(),
            // Product Ingredients
            'ingredients' => $ingredients,
            'productIngredients' => $productIngredients,
            // Product attributes
            'attributes' => $attributes,
            'variantAttributes' => $variantAttributes,
            // media
            'images' => $product->images,
            'videos' => [], // Ganti dengan relasi video jika tabel terpisah.
            // Product Labels
            'categoryLabels' => $labels,
            // Product Nutrition
            'nutrition' => $nutrition,
            'stepProgress' => $this->getProductStepProgress($product),
            'locales' => ['en', 'id'],
        ]);
    }

    private function getProductAttributes(int $categoryId, ?string $locale = null)
    {
        $locale ??= app()->getLocale();

        return CategoryAttribute::query()
            ->where('category_id', $categoryId)
            ->with('attribute.group')
            ->orderBy('sort_order')
            ->get()
            ->filter(fn($item) => $item->attribute && $item->attribute->is_active)
            ->map(function ($item) use ($locale) {
                $attribute = $item->attribute;

                return [
                    'id' => $attribute->id,
                    'slug' => $attribute->slug,
                    'name' => $attribute->getTranslation('name', $locale, false),
                    'label' => $attribute->getTranslation('label', $locale, false),
                    'type' => $attribute->type,
                    'unit' => $attribute->unit,
                    'options' => $attribute->options ?? [],
                    'validation_rules' => $attribute->validation_rules ?? [],
                    'is_required' => (bool) $item->is_required,
                    'sort_order' => $item->sort_order,
                ];
            })
            ->values();
    }


    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|array',
        ]);

        $product = Product::findOrFail($id);

        $product->user_id = Auth::user()->id;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->company_id = $request->company_id;
        $product->country_id = $request->country_id;

        $product->name = $request->name;
        $product->model_number = $request->model_number;
        $product->description = $request->description;
        $product->year = $request->year;
        $product->meta_title = $request->meta_title;
        $product->meta_description = $request->meta_description;
        $product->metadata = $request->metadata;
        $product->is_featured = $request->is_featured;
        $product->is_active = $request->is_active;

        $product->update();
        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(string $id)
    {
        //
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully.');
    }

    public function toggle(Product $product, Request $request)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $product->update(['is_active' => $request->is_active]);

        return back()->with('success', 'Product status updated successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:products,id'],
        ]);

        Product::whereIn('id', $request->ids)->delete();

        return back()->with('success', 'Selected items deleted.');
    }

    public function attributes(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $locale = app()->getLocale();

        $attributes = CategoryAttribute::query()
            ->where('category_id', $data['category_id'])
            ->whereHas('attribute', function ($query) {
                $query->where('is_active', true);
            })
            ->with('attribute.group')
            ->get()
            ->map(function ($categoryAttribute) use ($locale) {
                $attribute = $categoryAttribute->attribute;

                if (! $attribute) {
                    return null;
                }

                return [
                    'id' => $attribute->id,
                    'slug' => $attribute->slug,

                    // Ambil terjemahan sesuai locale aktif.
                    'name' => $attribute->getTranslation(
                        'name',
                        $locale,
                        false
                    ),

                    'label' => $attribute->getTranslation(
                        'label',
                        $locale,
                        false
                    ),

                    'description' => $attribute->description,
                    'type' => $attribute->type,
                    'unit' => $attribute->unit,

                    // Konfigurasi dinamis dari Attribute.
                    'options' => $attribute->options ?? [],
                    'validation_rules' => $attribute->validation_rules ?? [],

                    // Konfigurasi dari CategoryAttribute.
                    'is_required' => (bool) $categoryAttribute->is_required,

                    // Metadata atribut.
                    'is_filterable' => (bool) $attribute->is_filterable,
                    'is_comparable' => (bool) $attribute->is_comparable,
                    'sort_order' => $attribute->sort_order,

                    'icon_svg' => $attribute->icon_svg,

                    'group' => $attribute->group ? [
                        'id' => $attribute->group->id,
                        'name' => $attribute->group->getTranslation(
                            'name',
                            $locale,
                            false
                        ),
                        'sort_order' => $attribute->group->order ?? 0,
                    ] : null,
                ];
            })
            ->filter()
            ->sortBy('sort_order')
            ->values();

        return response()->json([
            'data' => $attributes,
        ]);
    }

    private function getVariantAttributes(int $categoryId, ?string $locale = null)
    {
        $locale ??= app()->getLocale();

        return CategoryAttribute::query()
            ->where('category_id', $categoryId)
            // ->where('is_variant_defining', true)
            ->with('attribute')
            ->orderBy('sort_order')
            ->get()
            ->filter(fn($item) => $item->attribute && $item->attribute->is_active)
            ->map(function ($item) use ($locale) {
                $attribute = $item->attribute;

                return [
                    'id' => $attribute->id,
                    'slug' => $attribute->slug,
                    'name' => $attribute->getTranslation('name', $locale),
                    'label' => $attribute->getTranslation('label', $locale),
                    'type' => $attribute->type,
                    'unit' => $attribute->unit,
                    'options' => $attribute->options ?? [],
                    'is_required' => (bool) $item->is_required,
                    'sort_order' => $item->sort_order,
                ];
            })
            ->values();
    }

    public function variantAttributes(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        return response()->json([
            'data' => $this->getVariantAttributes(
                (int) $validated['category_id']
            ),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|array',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        $category = new Category();
        $category->setTranslations('name', $request->name);
        // $category->name = $request->name;
        $category->parent_id = $request->parentId ?? null;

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
            $filePath = 'uploads/categories/' . $fileName;

            // Store the WebP image using Laravel's Storage facade
            Storage::disk('public')->put($filePath, $encodedImage);

            $category->image = $filePath;
        }

        $category->save();

        return redirect()->route('admin.product.create')->with('success', 'Category created successfully.');
    }

    public function storeBrand(Request $request)
    {
        $request->validate([
            'name' => 'required|array',
        ]);

        $brand = new Brand();
        $brand->company_id = $request->company_id;
        $brand->name = $request->name;
        $brand->description = $request->description;
        $brand->website = $request->website;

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
            $filePath = 'uploads/categories/' . $fileName;

            // Store the WebP image using Laravel's Storage facade
            Storage::disk('public')->put($filePath, $encodedImage);

            $brand->logo = $filePath;
        }

        $brand->save();

        return redirect()->route('admin.product.create')->with('success', 'Brand created successfully.');
    }

    // Basic info
    public function storeBasicInfo(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'array'],
            'name.en' => ['required', 'string', 'max:255'],
            'name.id' => ['nullable', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($product->id),
            ],

            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'country_id' => ['nullable', 'exists:countries,id'],

            'model_number' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'year' => ['nullable', 'integer'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'metadata' => ['nullable', 'array'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($product, $validated) {
            $product->fill($validated);
            $product->save();

            $this->updateStepStatus(
                $product,
                'basic_info',
                $this->isBasicInfoComplete($product)
            );

            // Jika kategori berubah, status tab yang bergantung
            // pada atribut kategori perlu diperiksa ulang.
            $this->refreshDependentStepStatuses($product);
        });

        return back()->with('success', 'Basic information berhasil disimpan.');
    }

    private function isBasicInfoComplete(Product $product): bool
    {
        $name = $product->name;

        if (is_string($name)) {
            return filled($name)
                && filled($product->category_id);
        }

        $locale = app()->getLocale();

        return filled($name[$locale] ?? $name['en'] ?? null)
            && filled($product->category_id);
    }

    public function updateBasicInfo(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($product->id),
            ],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'country_id' => ['nullable', 'exists:countries,id'],
            'description' => ['nullable', 'string'],
            'year' => ['nullable', 'integer'],
        ]);

        $product->update($validated);

        $this->updateStepStatus(
            $product,
            'basic_info',
            $this->isBasicInfoComplete($product)
        );

        return back()->with('success', 'Basic information berhasil disimpan.');
    }

    // Attribute
    public function storeAttributes(Request $request, Product $product)
    {
        $validated = $request->validate([
            'attributes' => ['required', 'array'],
            'attributes.*' => ['nullable'],
        ]);

        $categoryAttributes = CategoryAttribute::query()
            ->where('category_id', $product->category_id)
            ->with('attribute')
            ->get()
            ->filter(fn($item) => $item->attribute && $item->attribute->is_active)
            ->keyBy('attribute_id');

        $values = $validated['attributes'];

        foreach ($values as $attributeId => $value) {
            $categoryAttribute = $categoryAttributes->get((int) $attributeId);

            if (! $categoryAttribute) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "attributes.$attributeId" => 'Atribut tidak tersedia pada kategori produk ini.',
                ]);
            }

            $attribute = $categoryAttribute->attribute;

            if ($value === null || $value === '') {
                if ($categoryAttribute->is_required) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "attributes.$attributeId" => 'Atribut ini wajib diisi.',
                    ]);
                }

                continue;
            }

            $this->validateAttributeValue($attribute, $value, $attributeId);
        }

        DB::transaction(function () use ($product, $values, $categoryAttributes) {
            foreach ($values as $attributeId => $value) {
                $categoryAttribute = $categoryAttributes->get((int) $attributeId);

                if (! $categoryAttribute) {
                    continue;
                }

                if ($value === null || $value === '') {
                    $product->attributeValues()
                        ->where('attribute_id', $attributeId)
                        ->delete();

                    continue;
                }

                $storedValue = is_array($value)
                    ? json_encode($value)
                    : (is_bool($value) ? ($value ? '1' : '0') : (string) $value);

                $product->attributeValues()->updateOrCreate(
                    ['attribute_id' => $attributeId],
                    ['value' => $storedValue]
                );
            }

            $this->updateStepStatus(
                $product,
                'attributes',
                $this->areProductAttributesComplete($product)
            );
        });

        return back()->with('success', 'Product specifications berhasil disimpan.');
    }

    private function validateAttributeValue($attribute, $value, $attributeId): void
    {
        $type = $attribute->type;

        if (in_array($type, ['number', 'decimal']) && ! is_numeric($value)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                "attributes.$attributeId" => 'Nilai harus berupa angka.',
            ]);
        }

        if ($type === 'boolean' && ! in_array($value, [true, false, 0, 1, '0', '1'], true)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                "attributes.$attributeId" => 'Nilai boolean tidak valid.',
            ]);
        }

        if (in_array($type, ['select', 'multiselect'])) {
            $options = $this->normalizeOptions($attribute->options ?? []);

            $selectedValues = $type === 'multiselect'
                ? (array) $value
                : [$value];

            foreach ($selectedValues as $selected) {
                if (! in_array((string) $selected, $options, true)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "attributes.$attributeId" => 'Pilihan atribut tidak valid.',
                    ]);
                }
            }
        }

        if ($type === 'url' && ! filter_var($value, FILTER_VALIDATE_URL)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                "attributes.$attributeId" => 'URL tidak valid.',
            ]);
        }

        if ($type === 'date' && ! strtotime((string) $value)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                "attributes.$attributeId" => 'Tanggal tidak valid.',
            ]);
        }
    }

    private function areProductAttributesComplete(Product $product): bool
    {
        $requiredAttributes = CategoryAttribute::query()
            ->where('category_id', $product->category_id)
            ->where('is_required', true)
            ->pluck('attribute_id');

        if ($requiredAttributes->isEmpty()) {
            return true;
        }

        $savedValues = $product->attributeValues()
            ->whereIn('attribute_id', $requiredAttributes)
            ->pluck('value', 'attribute_id');

        foreach ($requiredAttributes as $attributeId) {
            if (! filled($savedValues[$attributeId] ?? null)) {
                return false;
            }
        }

        return true;
    }

    private function normalizeOptions($options): array
    {
        if (! is_array($options)) {
            return [];
        }

        $result = [];

        foreach ($options as $key => $option) {
            if (is_array($option)) {
                $result[] = (string) ($option['value'] ?? '');
            } else {
                // Mendukung format ['red', 'blue'] dan ['red' => 'Red'].
                $result[] = (string) (
                    is_string($key) ? $key : $option
                );
            }
        }

        return array_filter($result, fn($value) => $value !== '');
    }

    // Variant
    public function storeVariants(Request $request, Product $product)
    {
        $validated = $request->validate([
            'variants' => ['required', 'array'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.name' => ['required', 'string', 'max:255'],
            'variants.*.sku' => ['nullable', 'string', 'max:100'],
            'variants.*.barcode' => ['nullable', 'string', 'max:100'],
            'variants.*.price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.currency' => ['nullable', 'string', 'max:10'],
            'variants.*.is_default' => ['boolean'],
            'variants.*.is_active' => ['boolean'],
            'variants.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'variants.*.attributes' => ['nullable', 'array'],
        ]);

        $variants = $validated['variants'];

        $variantAttributes = CategoryAttribute::query()
            ->where('category_id', $product->category_id)
            // ->where('is_variant_defining', true)
            ->with('attribute')
            ->get()
            ->filter(fn($item) => $item->attribute && $item->attribute->is_active)
            ->keyBy('attribute_id');

        $submittedIds = collect($variants)
            ->pluck('id')
            ->filter()
            ->values();

        // Pastikan ID variant yang dikirim memang milik produk ini.
        $ownedIds = $product->variants()
            ->whereIn('id', $submittedIds)
            ->pluck('id');

        if ($ownedIds->count() !== $submittedIds->unique()->count()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'variants' => 'Terdapat variant yang tidak valid.',
            ]);
        }

        // Validasi atribut varian dan pilihan select/multiselect.
        foreach ($variants as $index => $variantData) {
            $attributes = $variantData['attributes'] ?? [];

            foreach ($attributes as $attributeId => $value) {
                $categoryAttribute = $variantAttributes->get((int) $attributeId);

                if (! $categoryAttribute) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "variants.$index.attributes.$attributeId" =>
                        'Atribut ini bukan atribut pembentuk varian.',
                    ]);
                }

                $attribute = $categoryAttribute->attribute;

                if ($value === null || $value === '') {
                    if ($categoryAttribute->is_required) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            "variants.$index.attributes.$attributeId" =>
                            'Atribut varian ini wajib diisi.',
                        ]);
                    }

                    continue;
                }

                $this->validateAttributeValue(
                    $attribute,
                    $value,
                    "variants.$index.attributes.$attributeId"
                );
            }

            // Periksa atribut wajib meskipun key-nya tidak dikirim.
            foreach ($variantAttributes as $attributeId => $categoryAttribute) {
                if (
                    $categoryAttribute->is_required &&
                    ! filled($attributes[$attributeId] ?? null)
                ) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "variants.$index.attributes.$attributeId" =>
                        'Atribut varian ini wajib diisi.',
                    ]);
                }
            }
        }

        DB::transaction(function () use (
            $product,
            $variants,
            $variantAttributes
        ) {
            $keptIds = [];

            foreach ($variants as $index => $variantData) {
                $variant = ! empty($variantData['id'])
                    ? $product->variants()->findOrFail($variantData['id'])
                    : new ProductVariant();

                $variant->product_id = $product->id;
                $variant->name = $variantData['name'];
                $variant->sku = $variantData['sku'] ?? null;
                $variant->barcode = $variantData['barcode'] ?? null;
                $variant->price = $variantData['price'] ?? null;
                $variant->currency = $variantData['currency'] ?? 'IDR';
                $variant->is_default = (bool) ($variantData['is_default'] ?? false);
                $variant->is_active = (bool) ($variantData['is_active'] ?? true);
                $variant->sort_order = $variantData['sort_order'] ?? $index;

                $variant->save();

                $keptIds[] = $variant->id;

                $this->syncVariantAttributeValues(
                    $variant,
                    $variantData['attributes'] ?? [],
                    $variantAttributes->keys()->map(fn($id) => (int) $id)->all()
                );
            }

            // Hapus variant yang sudah dihapus dari form.
            $product->variants()
                ->when(
                    count($keptIds) > 0,
                    fn($query) => $query->whereNotIn('id', $keptIds)
                )
                ->when(
                    count($keptIds) === 0,
                    fn($query) => $query
                )
                ->delete();

            // Maksimal satu default variant.
            $defaultVariant = $product->variants()
                ->where('is_default', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->first();

            if ($defaultVariant) {
                $product->variants()
                    ->where('id', '!=', $defaultVariant->id)
                    ->update(['is_default' => false]);
            }

            $this->updateStepStatus(
                $product,
                'variants',
                $this->areVariantsComplete($product)
            );
        });

        return back()->with('success', 'Product variants berhasil disimpan.');
    }

    private function syncVariantAttributeValues(
        ProductVariant $variant,
        array $attributes,
        array $allowedAttributeIds
    ): void {
        $allowedAttributeIds = array_map('intval', $allowedAttributeIds);

        // Hapus nilai atribut yang tidak lagi dikirim.
        $variant->attributeValues()
            ->whereNotIn('attribute_id', array_keys($attributes))
            ->delete();

        foreach ($attributes as $attributeId => $value) {
            $attributeId = (int) $attributeId;

            if (! in_array($attributeId, $allowedAttributeIds, true)) {
                continue;
            }

            if ($value === null || $value === '') {
                $variant->attributeValues()
                    ->where('attribute_id', $attributeId)
                    ->delete();

                continue;
            }

            $storedValue = is_array($value)
                ? json_encode($value)
                : (is_bool($value) ? ($value ? '1' : '0') : (string) $value);

            $variant->attributeValues()->updateOrCreate(
                ['attribute_id' => $attributeId],
                ['value' => $storedValue]
            );
        }
    }

    private function areVariantsComplete(Product $product): bool
    {
        $variants = $product->variants()->get();

        // Jika kategori tidak membutuhkan variant, bagian ini selesai.
        $hasVariantAttributes = CategoryAttribute::query()
            ->where('category_id', $product->category_id)
            // ->where('is_variant_defining', true)
            ->exists();

        if (! $hasVariantAttributes) {
            return true;
        }

        if ($variants->isEmpty()) {
            return false;
        }

        $hasDefault = $variants->contains(
            fn($variant) => $variant->is_default
        );

        return $hasDefault
            && $variants->every(fn($variant) => filled($variant->name));
    }

    // Media
    public function storeMedia(Request $request, Product $product)
    {
        $validated = $request->validate([
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'primary_index' => 'nullable|integer|min:0',

            'delete_image_ids' => ['nullable', 'array'],
            'delete_image_ids.*' => ['integer'],
        ]);

        $primaryIndex = (int) ($validated['primary_index'] ?? 0);

        DB::transaction(function () use ($request, $product, $validated, $primaryIndex) {
            // Hapus gambar yang dipilih pengguna.
            $deleteIds = $validated['delete_image_ids'] ?? [];

            $imagesToDelete = $product->images()
                ->whereIn('id', $deleteIds)
                ->get();

            foreach ($imagesToDelete as $image) {
                if ($image->image_path) {
                    Storage::disk('public')->delete($image->image_path);
                }

                $image->delete();
            }

            // Upload gambar baru.
            foreach ($request->file('images', []) as $index => $file) {
                // $manager = new ImageManager(new Driver());

                // $image = $manager->read($file->getRealPath());

                // $filename = Str::uuid() . '.webp';
                // $path = 'uploads/products/' . $product->id . '/' . $filename;

                // helper utk konversi image ke webp
                $path = ImageUploadHelper::storeAsWebp(
                    file: $file,
                    directory: 'products',
                    quality: 82,
                    maxWidth: 1600,
                    disk: 'public'
                );

                Storage::disk('public')->put(
                    $path,
                    $image->toWebp(quality: 85)
                );

                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === $primaryIndex,
                    'sort_order' => $index,
                ]);
            }

            $this->updateStepStatus(
                $product,
                'media',
                $this->areMediaComplete($product)
            );
        });

        return back()->with('success', 'Product media berhasil disimpan.');
    }

    private function areMediaComplete(Product $product): bool
    {
        return $product->images()->exists();
    }

    // Additional info
    public function storeAdditional(Request $request, Product $product)
    {
        $validated = $request->validate([
            'affiliates' => ['nullable', 'array'],
            'faqs' => ['nullable', 'array'],
            'instructions' => ['nullable', 'array'],
            'nutrition' => ['nullable', 'array'],
            'safety_instructions' => ['nullable', 'array'],
        ]);

        DB::transaction(function () use ($product, $validated) {
            $this->syncAdditionalItems(
                $product->affiliates(),
                $validated['affiliates'] ?? []
            );

            $this->syncAdditionalItems(
                $product->faqs(),
                $validated['faqs'] ?? []
            );

            $this->syncAdditionalItems(
                $product->instructions(),
                $validated['instructions'] ?? []
            );

            $this->syncAdditionalItems(
                $product->nutrition(),
                $validated['nutrition'] ?? []
            );

            $this->syncAdditionalItems(
                $product->safetyInstructions(),
                $validated['safety_instructions'] ?? []
            );

            $this->updateStepStatus(
                $product,
                'additional',
                $this->areAdditionalComplete($product)
            );
        });

        return back()->with('success', 'Additional information berhasil disimpan.');
    }

    private function syncAdditionalItems($relation, array $items): void
    {
        $keptIds = [];

        foreach ($items as $item) {
            $id = $item['id'] ?? null;
            unset($item['id']);

            if ($id) {
                // Hanya boleh mengubah item yang termasuk relasi produk ini.
                $record = $relation->findOrFail($id);
                $record->update($item);
            } else {
                $record = $relation->create($item);
            }

            $keptIds[] = $record->id;
        }

        // Hapus item yang sudah dihapus pengguna dari form.
        $relation->whereNotIn('id', $keptIds)->delete();
    }

    private function areAdditionalComplete(Product $product): bool
    {
        // Additional bersifat opsional.
        // Tidak adanya FAQ, affiliate, nutrition, dan sebagainya
        // tidak otomatis membuat produk belum lengkap.
        return true;
    }


    private function updateStepStatus(
        Product $product,
        string $stepKey,
        bool $isComplete
    ): void {
        $product->formSteps()->updateOrCreate(
            ['step_key' => $stepKey],
            [
                'status' => $isComplete ? 'completed' : 'incomplete',
                'completed_at' => $isComplete ? now() : null,
            ]
        );
    }

    private function getProductStepProgress(Product $product): array
    {
        $steps = [
            'basic_info',
            'attributes',
            'variants',
            'media',
            'additional',
        ];

        $savedSteps = $product->formSteps()->get()->keyBy('step_key');

        return collect($steps)->mapWithKeys(function ($key) use ($savedSteps) {
            return [
                $key => $savedSteps->get($key)?->status ?? 'pending',
            ];
        })->toArray();
    }

    private function refreshDependentStepStatuses(Product $product): void
    {
        $this->updateStepStatus(
            $product,
            'attributes',
            $this->areProductAttributesComplete($product)
        );

        $this->updateStepStatus(
            $product,
            'variants',
            $this->areVariantsComplete($product)
        );
    }

    // Publish
    public function publish(Product $product)
    {
        $product->load('formSteps');

        $checks = [
            'basic_info' => $this->isBasicInfoComplete($product),
            'attributes' => $this->areProductAttributesComplete($product),
            'variants' => $this->areVariantsComplete($product),
            'media' => $this->areMediaComplete($product),
            'additional' => $this->areAdditionalComplete($product),
        ];

        // Refresh status berdasarkan data aktual.
        foreach ($checks as $step => $complete) {
            $this->updateStepStatus($product, $step, $complete);
        }

        $incompleteSteps = collect($checks)
            ->filter(fn($complete) => ! $complete)
            ->keys()
            ->values();

        if ($incompleteSteps->isNotEmpty()) {
            return back()->withErrors([
                'publish' => 'Produk belum dapat dipublikasikan. Lengkapi bagian: '
                    . $incompleteSteps->implode(', '),
            ]);
        }

        DB::transaction(function () use ($product) {
            $product->published_at = now();
            $product->save();
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dipublikasikan.');
    }

    // Ingredients
    public function storeIngredient(Request $request, Product $product) {}
}
