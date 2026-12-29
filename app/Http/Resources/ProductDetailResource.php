<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = app()->getLocale();

        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'slug'             => $this->slug,
            'model_number'     => $this->model_number,
            'description'      => $this->description,
            'year'             => $this->year,
            'meta_title'       => $this->meta_title ?: $this->name,
            'meta_description' => $this->meta_description,
            'metadata'         => $this->metadata ?? [],
            'is_featured'      => $this->is_featured,
            'published_at'     => $this->published_at?->toISOString(),

            // Rating (diambil dari withAvg & withCount agar tidak N+1)
            'average_rating'   => round((float) ($this->reviews_avg_rating ?? 0), 1),
            'reviews_count'    => (int) ($this->reviews_count ?? 0),

            // Relasi Utama
            'category' => $this->whenLoaded('category', fn() => [
                'id'   => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ]),

            'brand' => $this->whenLoaded('brand', fn() => [
                'id'   => $this->brand->id,
                'name' => $this->brand->name,
                'slug' => $this->brand->slug,
            ]),

            'company' => $this->whenLoaded('company', fn() => [
                'id'   => $this->company->id,
                'name' => $this->company->name,
            ]),

            'country' => $this->whenLoaded('country', fn() => [
                'id'   => $this->country->id,
                'name' => $this->country->name ?? null,
                'code' => $this->country->code ?? null,
            ]),

            // Skor Keseluruhan
            'score' => $this->whenLoaded('score', fn() => $this->score ? [
                'overall_score' => $this->score->overall_score ?? $this->score->score ?? null,
                'raw'           => $this->score,
            ] : null),

            // Gambar Produk
            'images' => $this->whenLoaded('images', fn() => $this->images->map(fn($img) => [
                'id'         => $img->id,
                'image'      => $img->image,
                'url'        => str_starts_with($img->image, 'http') ? $img->image : asset('storage/' . $img->image),
                'is_primary' => (bool) ($img->is_primary ?? false),
                'sort_order' => $img->sort_order ?? 0,
            ])->values()),

            // Varian Aktif
            'variants' => $this->whenLoaded('activeVariants', fn() => $this->activeVariants->map(fn($variant) => [
                'id'         => $variant->id,
                'name'       => $variant->name ?? null,
                'price'      => $variant->price ?? null,
                'is_default' => (bool) ($variant->is_default ?? false),
                'raw'        => $variant,
            ])->values()),

            'default_variant' => $this->whenLoaded('defaultVariant', fn() => $this->defaultVariant),

            // Spesifikasi (dikelompokkan berdasarkan Attribute Group agar mudah di-render di Vue)
            'specifications' => $this->whenLoaded('attributeValues', function () {
                return $this->attributeValues
                    ->groupBy(fn($item) => $item->attribute?->group?->label ?? $item->attribute?->group?->name ?? 'Lainnya')
                    ->map(fn($items, $groupName) => [
                        'group' => $groupName,
                        'items' => $items->map(fn($item) => [
                            'id'              => $item->id,
                            'attribute_id'    => $item->attribute_id,
                            'name'            => $item->attribute?->name,
                            'label'           => $item->label,
                            'value'           => $item->value,
                            'formatted_value' => $item->formatted_value,
                            'unit'            => $item->unit,
                            'type'            => $item->attribute?->type,
                        ])->values(),
                    ])->values();
            }),

            // Skor per Atribut
            'attribute_scores' => $this->whenLoaded('attributeScores', fn() => $this->attributeScores->map(fn($score) => [
                'id'               => $score->id,
                'category_attribute_id' => $score->category_attribute_id,
                'calculated_score' => $score->calculated_score,
                'manual_score'     => $score->manual_score,
                'final_score'      => $score->final_score,
                'is_manual'        => $score->is_manual,
                'notes'            => $score->notes,
                'attribute'        => $score->relationLoaded('categoryAttribute') ? $score->categoryAttribute : null,
            ])->values()),

            // Label & Sertifikasi (terjemahan otomatis + dikelompokkan per LabelGroup)
            'labels' => $this->whenLoaded('labels', function () use ($locale) {
                return $this->labels
                    ->filter(fn($label) => (bool) ($label->pivot?->is_present ?? true))
                    ->map(fn($label) => [
                        'id'          => $label->id,
                        'name'        => $label->getTranslation('name', $locale, true),
                        'slug'        => $label->slug,
                        'description' => $label->getTranslation('description', $locale, true),
                        'icon'        => $label->icon,
                        'label_type'  => $label->label_type,
                        'severity'    => $label->severity,
                        'group'       => $label->relationLoaded('group') && $label->group ? [
                            'id'   => $label->group->id,
                            'name' => $label->group->getTranslation('name', $locale, true),
                            'slug' => $label->group->slug,
                        ] : null,
                        'value'       => $label->pivot?->value,
                        'notes'       => $label->pivot?->notes,
                        'source'      => $label->pivot?->source,
                        'is_verified' => (bool) ($label->pivot?->is_verified ?? false),
                        'verified_at' => $label->pivot?->verified_at,
                    ])->values();
            }),

            // Affiliate & Harga (beserta histori harga terakhir)
            'affiliates' => $this->whenLoaded('activeAffiliates', fn() => $this->activeAffiliates->map(fn($aff) => [
                'id'              => $aff->id,
                'merchant'        => $aff->merchant,
                'store_name'      => $aff->store_name,
                'url'             => $aff->url,
                'price'           => (float) $aff->price,
                'currency'        => $aff->currency,
                'last_checked_at' => $aff->last_checked_at?->toISOString(),
                'price_histories' => $aff->relationLoaded('priceHistories') ? $aff->priceHistories->map(fn($h) => [
                    'old_price'   => (float) $h->old_price,
                    'new_price'   => (float) $h->new_price,
                    'currency'    => $h->currency,
                    'recorded_at' => $h->recorded_at?->toISOString(),
                    'source'      => $h->source,
                ])->values() : [],
            ])->values()),

            // Buku Petunjuk / Manual PDF
            'active_manuals' => $this->whenLoaded('activeManuals', fn() => $this->activeManuals->map(fn($manual) => [
                'id'             => $manual->id,
                'title'          => $manual->title,
                'language'       => $manual->language,
                'version'        => $manual->version,
                'file_name'      => $manual->file_name,
                'file_url'       => $manual->file_url,
                'formatted_size' => $manual->formatted_size,
            ])->values()),

            // FAQ (otomatis terjemahkan sesuai locale aktif)
            'faqs' => $this->whenLoaded('faqs', fn() => $this->faqs->map(fn($faq) => [
                'id'       => $faq->id,
                'question' => $faq->getTranslation('question', $locale, true),
                'answer'   => $faq->getTranslation('answer', $locale, true),
            ])->values()),

            // Informasi Tambahan Produk
            'nutrition'           => $this->whenLoaded('nutrition'),
            'usage_instructions'  => $this->whenLoaded('usageInstructions'),
            'safety_instructions' => $this->whenLoaded('safetyInstructions'),
            'ingredients'         => $this->whenLoaded('ingredients'),
            'registrations'       => $this->whenLoaded('registrations'),
            'reviews'             => $this->whenLoaded('reviews'),
        ];
    }
}
