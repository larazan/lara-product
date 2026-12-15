<?php

namespace App\Http\Controllers\Admin;

use App\Models\Attribute;
use App\Models\AttributeScore;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CategoryAttributeController extends Controller
{
    //
    /**
     * Menampilkan seluruh konfigurasi kategori dan atribut.
     */
    public function indexTwo(Request $request)
    {
        $page = 10;
        $categoryAttributes = CategoryAttribute::query()
            ->with([
                'category:id,name',
                'attribute:id,name,group_id,type,unit',
                'attribute.group:id,name',
                'attributeScore',
            ])
            ->when(
                $request->filled('category_id'),
                fn($query) => $query->where(
                    'category_id',
                    $request->integer('category_id')
                )
            )
            ->when(
                $request->filled('search'),
                function ($query) use ($request) {
                    $search = $request->string('search')->toString();

                    $query->whereHas('category', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })->orWhereHas('attribute', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
                }
            )
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->paginate($page)
            ->withQueryString();

        return Inertia::render('Admin/CategoryAttribute/Index', [
            'pageNumber' => $page,
            'categoryAttributes' => $categoryAttributes,
            'categories' => Category::query()
                ->select('id', 'name')
                ->orderBy('name')
                ->get(),
            'attributes' => Attribute::query()
                ->with([
                    'group:id,name',
                ])
                ->orderBy('name')
                ->get(),
            'filters' => $request->only([
                'category_id',
                'search',
            ]),
        ]);
    }

    public function index(Request $request)
    {
        $page = 10;
        $query = CategoryAttribute::query()
            ->with([
                'category:id,name',
                'attribute:id,name,group_id,type,unit',
                'attribute.group:id,name',
                'attributeScore',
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
                        })->orWhereHas('attribute', function ($attrQuery) use ($search) {
                            $attrQuery->where('name', 'like', "%{$search}%");
                        });
                    });
                }
            )
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->orderBy('id');

        $paginator = $query->paginate($page)->withQueryString();

        // Kelompokkan item pada halaman aktif berdasarkan category_id
        $groupedItems = $paginator->getCollection()
            ->groupBy('category_id')
            ->map(function ($items, $categoryId) {
                $firstItem = $items->first();

                return [
                    'category_id' => (int) $categoryId,
                    'category' => $firstItem?->category,
                    'items' => $items->values(),
                ];
            })
            ->values();

        return Inertia::render('Admin/CategoryAttribute/Index', [
            'pageNumber' => $page,
            'categoryAttributes' => [
                'data' => $groupedItems,
                'raw_items' => $paginator->getCollection()->values(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'from' => $paginator->firstItem(),
                    'to' => $paginator->lastItem(),
                    'path' => $paginator->path(),
                ],
                'links' => $paginator->linkCollection(),
            ],
            'categories' => Category::query()
                ->select('id', 'name')
                ->orderBy('name')
                ->get(),
            'attributes' => Attribute::query()
                ->with([
                    'group:id,name',
                ])
                ->orderBy('name')
                ->get(),
            'filters' => $request->only([
                'category_id',
                'search',
            ]),
        ]);
    }

    /**
     * Form untuk menambahkan atribut ke kategori.
     */
    public function create()
    {
        return Inertia::render('Admin/CategoryAttribute/Create', [
            'categories' => Category::query()
                ->select('id', 'name')
                ->orderBy('name')
                ->get(),

            'attributes' => Attribute::query()
                ->with([
                    'attributeGroup:id,name',
                ])
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Menyimpan konfigurasi kategori dan atribut.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'attribute_id' => [
                'required',
                'integer',
                'exists:attributes,id',
                Rule::unique('category_attributes', 'attribute_id')
                    ->where('category_id', $request->input('category_id')),
            ],

            'is_required' => ['required', 'boolean'],
            'is_scoring' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],

            'score.weight' => [
                'required_if:is_scoring,1',
                'numeric',
                'min:0.01',
                'max:999999.99',
            ],

            'score.higher_is_better' => [
                'required_if:is_scoring,1',
                'boolean',
            ],

            'score.scoring_method' => [
                'required_if:is_scoring,1',
                Rule::in(['range', 'threshold', 'benchmark', 'manual']),
            ],

            'score.scoring_config' => [
                'nullable',
                'array',
            ],
        ]);

        DB::transaction(function () use ($data) {
            $categoryAttribute = CategoryAttribute::create([
                'category_id' => $data['category_id'],
                'attribute_id' => $data['attribute_id'],
                'is_required' => $data['is_required'],
                'is_scoring' => $data['is_scoring'],
                'sort_order' => $data['sort_order'],
            ]);

            if ($data['is_scoring']) {
                $categoryAttribute->attributeScore()->create([
                    'weight' => $data['score']['weight'],
                    'higher_is_better' =>
                    $data['score']['higher_is_better'],
                    'scoring_method' =>
                    $data['score']['scoring_method'],
                    'scoring_config' =>
                    $data['score']['scoring_config'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('admin.category-attributes.index')
            ->with('success', 'Atribut kategori berhasil ditambahkan.');
    }

    /**
     * Form untuk mengedit konfigurasi.
     */
    public function edit(CategoryAttribute $categoryAttribute)
    {
        $categoryAttribute->load([
            'category:id,name',
            'attribute:id,name,attribute_group_id,type,unit',
            'attributeScore',
        ]);

        return Inertia::render('Admin/CategoryAttribute/Edit', [
            'categoryAttribute' => $categoryAttribute,

            'categories' => Category::query()
                ->select('id', 'name')
                ->orderBy('name')
                ->get(),

            'attributes' => Attribute::query()
                ->with('attributeGroup:id,name')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Memperbarui konfigurasi kategori dan atribut.
     */
    public function update(
        Request $request,
        CategoryAttribute $categoryAttribute
    ) {
        $data = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'attribute_id' => [
                'required',
                'integer',
                'exists:attributes,id',
                Rule::unique('category_attributes', 'attribute_id')
                    ->where('category_id', $request->input('category_id'))
                    ->ignore($categoryAttribute->id),
            ],

            'is_required' => ['required', 'boolean'],
            'is_scoring' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],

            'score.weight' => [
                'required_if:is_scoring,1',
                'numeric',
                'min:0.01',
                'max:999999.99',
            ],

            'score.higher_is_better' => [
                'required_if:is_scoring,1',
                'boolean',
            ],

            'score.scoring_method' => [
                'required_if:is_scoring,1',
                Rule::in(['range', 'threshold', 'benchmark', 'manual']),
            ],

            'score.scoring_config' => [
                'nullable',
                'array',
            ],
        ]);

        DB::transaction(function () use ($data, $categoryAttribute) {
            $categoryAttribute->update([
                'category_id' => $data['category_id'],
                'attribute_id' => $data['attribute_id'],
                'is_required' => $data['is_required'],
                'is_scoring' => $data['is_scoring'],
                'sort_order' => $data['sort_order'],
            ]);

            if ($data['is_scoring']) {
                $categoryAttribute->attributeScore()->updateOrCreate(
                    [],
                    [
                        'weight' => $data['score']['weight'],
                        'higher_is_better' =>
                        $data['score']['higher_is_better'],
                        'scoring_method' =>
                        $data['score']['scoring_method'],
                        'scoring_config' =>
                        $data['score']['scoring_config'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.category-attributes.index')
            ->with('success', 'Konfigurasi atribut berhasil diperbarui.');
    }

    /**
     * Menghapus hubungan kategori dan atribut.
     */
    public function destroy(CategoryAttribute $categoryAttribute)
    {
        $categoryAttribute->delete();

        return redirect()
            ->route('admin.category-attributes.index')
            ->with('success', 'Atribut berhasil dihapus dari kategori.');
    }

    public function toggleScoring(CategoryAttribute $categoryAttribute, Request $request)
    {
        $request->validate([
            'is_scoring' => 'required|boolean',
        ]);

        $categoryAttribute->update(['is_scoring' => $request->is_scoring]);

        return back()->with('success', 'Category Attribute status updated successfully!');
    }

    public function toggleRequire(CategoryAttribute $categoryAttribute, Request $request)
    {
        $request->validate([
            'is_required' => 'required|boolean',
        ]);

        $categoryAttribute->update(['is_required' => $request->is_required]);

        return back()->with('success', 'Category Attribute status updated successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:brands,id'],
        ]);

        CategoryAttribute::whereIn('id', $request->ids)->delete();

        return back()->with('success', 'Selected items deleted.');
    }

    public function move(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'item_id' => ['required', 'integer', 'exists:category_attributes,id'],
            'target_id' => ['required', 'integer', 'exists:category_attributes,id', 'different:item_id'],
        ]);

        $categoryId = (int) $validated['category_id'];

        DB::transaction(function () use ($validated, $categoryId) {
            $current = CategoryAttribute::query()
                ->where('id', $validated['item_id'])
                ->where('category_id', $categoryId)
                ->lockForUpdate()
                ->firstOrFail();

            $target = CategoryAttribute::query()
                ->where('id', $validated['target_id'])
                ->where('category_id', $categoryId)
                ->lockForUpdate()
                ->firstOrFail();

            $currentSort = $current->sort_order;
            $targetSort = $target->sort_order;

            $current->update(['sort_order' => $targetSort]);
            $target->update(['sort_order' => $currentSort]);
        });

        return back();
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'item_id' => ['required', 'integer', 'exists:category_attributes,id'],
            'direction' => ['required', 'string', Rule::in(['up', 'down'])],
        ]);

        $categoryId = (int) $validated['category_id'];
        $direction = $validated['direction'];

        DB::transaction(function () use ($validated, $categoryId, $direction) {
            $current = CategoryAttribute::query()
                ->where('id', $validated['item_id'])
                ->where('category_id', $categoryId)
                ->lockForUpdate()
                ->firstOrFail();

            $neighborQuery = CategoryAttribute::query()
                ->where('category_id', $categoryId)
                ->where('id', '!=', $current->id)
                ->lockForUpdate();

            if ($direction === 'up') {
                $neighbor = $neighborQuery
                    ->where('sort_order', '<', $current->sort_order)
                    ->orderByDesc('sort_order')
                    ->orderByDesc('id')
                    ->first();
            } else {
                $neighbor = $neighborQuery
                    ->where('sort_order', '>', $current->sort_order)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->first();
            }

            // Jika sudah di paling atas atau paling bawah kategori, tidak perlu tukar
            if (! $neighbor) {
                return;
            }

            $currentSort = $current->sort_order;
            $neighborSort = $neighbor->sort_order;

            // Jika dua baris kebetulan punya sort_order sama, pastikan nilai akhirnya berbeda
            if ($currentSort === $neighborSort) {
                $neighborSort = $direction === 'up'
                    ? max(1, $currentSort - 1)
                    : $currentSort + 1;
            }

            $current->update(['sort_order' => $neighborSort]);
            $neighbor->update(['sort_order' => $currentSort]);
        });

        return back();
    }
}
