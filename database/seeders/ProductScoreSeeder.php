<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductScoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $slugs = [
            'iphone-17-pro-max',
            'samsung-galaxy-s25-ultra',
            'xiaomi-15-ultra',
            'google-pixel-10-pro',
        ];

        $now = now();

        DB::transaction(function () use ($slugs, $now) {
            foreach ($slugs as $slug) {
                $product = Product::where('slug', $slug)->first();

                if (! $product) {
                    $this->command?->warn("Product tidak ditemukan: {$slug}");
                    continue;
                }

                // Total atribut yang terdaftar untuk kategori produk
                $totalAttributes = DB::table('category_attributes')
                    ->where('category_id', $product->category_id)
                    ->count();

                // Ambil skor per atribut beserta nama attribute group-nya
                $scoreRows = DB::table('product_attribute_scores as pas')
                    ->join('category_attributes as ca', 'ca.id', '=', 'pas.category_attribute_id')
                    ->join('attributes as a', 'a.id', '=', 'ca.attribute_id')
                    ->leftJoin('attribute_groups as ag', 'ag.id', '=', 'a.group_id')
                    ->where('pas.product_id', $product->id)
                    ->whereNotNull('pas.final_score')
                    ->select([
                        'pas.final_score',
                        'ag.id as group_id',
                        'ag.name as group_name',
                    ])
                    ->get();

                $scoredAttributes = $scoreRows->count();

                $overallScore = $scoredAttributes > 0
                    ? round((float) $scoreRows->avg('final_score'), 2)
                    : null;

                // Agregasi rata-rata skor per attribute group
                $groupScores = $scoreRows
                    ->groupBy(function ($row) {
                        if (! $row->group_name) {
                            return 'ungrouped';
                        }

                        $decoded = json_decode($row->group_name, true);
                        $name = is_array($decoded)
                            ? ($decoded['en'] ?? reset($decoded) ?? 'ungrouped')
                            : $row->group_name;

                        return Str::slug((string) $name, '_');
                    })
                    ->map(function ($rows, $groupKey) {
                        return [
                            'group' => $groupKey,
                            'score' => round((float) $rows->avg('final_score'), 2),
                            'scored_attributes' => $rows->count(),
                        ];
                    })
                    ->values()
                    ->all();

                DB::table('product_scores')->updateOrInsert(
                    ['product_id' => $product->id],
                    [
                        'overall_score' => $overallScore,
                        'group_scores' => json_encode($groupScores),
                        'scored_attributes' => $scoredAttributes,
                        'total_attributes' => $totalAttributes,
                        'calculated_at' => $scoredAttributes > 0 ? $now : null,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }
        });

        $this->command?->info('ProductScoreSeeder berhasil dijalankan.');
    }
}
