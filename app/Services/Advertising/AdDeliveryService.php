<?php

namespace App\Services\Advertising;

use App\Models\AdCampaignPlacement;
use App\Models\AdPlacement;
use App\Models\AdPlacementRate;
use Illuminate\Support\Collection;

class AdDeliveryService
{
    /**
     * Memilih satu iklan yang layak ditampilkan.
     *
     * $placementCode:
     * banner, product_list_top, modal, comparison_slot_3
     *
     * $categoryId:
     * Kategori halaman atau produk yang sedang ditampilkan.
     *
     * $excludeProductIds:
     * Produk yang sudah dipilih pengguna, khususnya untuk comparison.
     */
    public function select(
        string $placementCode,
        ?int $categoryId = null,
        array $excludeProductIds = []
    ): ?array {
        // 1. Pastikan placement aktif.
        $placement = AdPlacement::query()
            ->where('code', $placementCode)
            ->where('is_active', true)
            ->first();

        if (!$placement) {
            return null;
        }

        // 2. Ambil tarif efektif.
        $rate = $this->resolveRate(
            $placement->id,
            $categoryId
        );

        // Jangan tampilkan iklan jika tidak ada tarif.
        if (!$rate) {
            return null;
        }

        // 3. Ambil campaign placement yang cocok.
        $targets = AdCampaignPlacement::query()
            ->where('placement_id', $placement->id)
            ->where('is_active', true)
            ->where(function ($query) use ($categoryId) {
                if ($categoryId) {
                    $query->where('category_id', $categoryId)
                        ->orWhereNull('category_id');
                } else {
                    $query->whereNull('category_id');
                }
            })
            ->with([
                'campaign.advertiser.advertiserWallet',
                'campaign.creatives.product',
            ])
            ->get();

        // 4. Filter campaign dan creative yang memenuhi syarat.
        $candidates = $targets
            ->filter(function ($target) {
                $campaign = $target->campaign;

                if (!$campaign) {
                    return false;
                }

                if ($campaign->status !== 'active') {
                    return false;
                }

                if (
                    $campaign->starts_at &&
                    $campaign->starts_at->isFuture()
                ) {
                    return false;
                }

                if (
                    $campaign->ends_at &&
                    $campaign->ends_at->isPast()
                ) {
                    return false;
                }

                // Budget campaign harus masih tersedia.
                if ($campaign->spent_tokens >= $campaign->budget_tokens) {
                    return false;
                }

                // Advertiser harus memiliki saldo.
                $wallet = $campaign->advertiser?->advertiserWallet;

                if (!$wallet || $wallet->balance_tokens <= 0) {
                    return false;
                }

                return true;
            })
            ->flatMap(function ($target) use (
                $placementCode,
                $categoryId,
                $excludeProductIds
            ) {
                $campaign = $target->campaign;

                return $campaign->creatives
                    ->filter(function ($creative) use (
                        $placementCode,
                        $categoryId,
                        $excludeProductIds
                    ) {
                        // Creative harus disetujui.
                        if ($creative->status !== 'approved') {
                            return false;
                        }

                        // Untuk comparison slot, creative wajib
                        // memiliki produk yang valid.
                        if ($placementCode === 'comparison_slot_3') {
                            $product = $creative->product;

                            if (!$product || !$product->is_active) {
                                return false;
                            }

                            // Produk harus berasal dari kategori halaman.
                            if (
                                $categoryId &&
                                (int) $product->category_id !== (int) $categoryId
                            ) {
                                return false;
                            }

                            // Jangan tampilkan produk yang sudah dipilih.
                            if (
                                in_array(
                                    $product->id,
                                    $excludeProductIds
                                )
                            ) {
                                return false;
                            }
                        }

                        return true;
                    })
                    ->map(function ($creative) use ($target) {
                        return [
                            'creative' => $creative,
                            'campaign' => $target->campaign,
                            'target' => $target,
                        ];
                    });
            })
            ->values();

        if ($candidates->isEmpty()) {
            return null;
        }

        // 5. Prioritaskan target kategori spesifik.
        // Setelah itu, gunakan priority campaign tertinggi.
        $candidates = $candidates->sort(function ($a, $b) use ($categoryId) {
            $aExact = $categoryId &&
                (int) $a['target']->category_id === (int) $categoryId;

            $bExact = $categoryId &&
                (int) $b['target']->category_id === (int) $categoryId;

            if ($aExact !== $bExact) {
                return $bExact <=> $aExact;
            }

            return $b['campaign']->priority
                <=> $a['campaign']->priority;
        })->values();

        // 6. Pilih secara acak di antara kandidat
        // dengan kategori dan prioritas tertinggi yang sama.
        $first = $candidates->first();

        $topCandidates = $candidates
            ->filter(function ($candidate) use ($first, $categoryId) {
                $firstExact = $categoryId &&
                    (int) $first['target']->category_id === (int) $categoryId;

                $candidateExact = $categoryId &&
                    (int) $candidate['target']->category_id === (int) $categoryId;

                return $candidateExact === $firstExact &&
                    $candidate['campaign']->priority ===
                    $first['campaign']->priority;
            })
            ->values();

        $selected = $topCandidates->random();

        return [
            'creative' => $selected['creative'],
            'campaign' => $selected['campaign'],
            'placement' => $placement,
            'category' => $selected['target']->category,
            'rate' => $rate,
            'priority' => $selected['campaign']->priority,
        ];
    }

    /**
     * Tarif kategori spesifik didahulukan.
     * Jika tidak tersedia, gunakan tarif global.
     */
    private function resolveRate(
        int $placementId,
        ?int $categoryId
    ): ?AdPlacementRate {
        $rates = AdPlacementRate::query()
            ->effective()
            ->where('placement_id', $placementId)
            ->where(function ($query) use ($categoryId) {
                if ($categoryId) {
                    $query->where('category_id', $categoryId)
                        ->orWhereNull('category_id');
                } else {
                    $query->whereNull('category_id');
                }
            })
            ->get();

        if ($categoryId) {
            $specificRate = $rates->first(
                fn($rate) =>
                (int) $rate->category_id === (int) $categoryId
            );

            if ($specificRate) {
                return $specificRate;
            }
        }

        return $rates->first(
            fn($rate) => $rate->category_id === null
        );
    }
}

// use App\Services\Advertising\AdDeliveryService;

// $ad = app(AdDeliveryService::class)->select(
//     placementCode: 'banner'
// );

// Iklan pada halaman kategori smartphone:
// $ad = app(AdDeliveryService::class)->select(
//     placementCode: 'product_list_top',
//     categoryId: $category->id
// );

// Iklan slot ketiga pada halaman perbandingan:
// $ad = app(AdDeliveryService::class)->select(
//     placementCode: 'comparison_slot_3',
//     categoryId: $category->id,
//     excludeProductIds: [
//         $product1->id,
//         $product2->id,
//     ]
// );