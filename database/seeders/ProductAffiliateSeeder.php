<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductAffiliateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $now = now();

        $affiliates = [
            // Produk 1: iPhone 17 Pro Max
            [
                'product_id' => 1,
                'merchant' => 'Shopee',
                'store_name' => 'iBox Official Shop',
                'url' => 'https://shopee.co.id/example-affiliate/iphone-17-pro-max-ibox',
                'price' => 22999000.00,
                'currency' => 'IDR',
                'is_active' => true,
                'sort_order' => 1,
                'last_checked_at' => $now,
            ],
            [
                'product_id' => 1,
                'merchant' => 'Tokopedia',
                'store_name' => 'Digimap Official Store',
                'url' => 'https://www.tokopedia.com/example-affiliate/iphone-17-pro-max-digimap',
                'price' => 22850000.00,
                'currency' => 'IDR',
                'is_active' => true,
                'sort_order' => 2,
                'last_checked_at' => $now,
            ],
            [
                'product_id' => 1,
                'merchant' => 'Blibli',
                'store_name' => 'Hello Store Official',
                'url' => 'https://www.blibli.com/example-affiliate/iphone-17-pro-max-hellostore',
                'price' => 23100000.00,
                'currency' => 'IDR',
                'is_active' => true,
                'sort_order' => 3,
                'last_checked_at' => $now,
            ],

            // Produk 2: Samsung Galaxy S25 Ultra
            [
                'product_id' => 2,
                'merchant' => 'Shopee',
                'store_name' => 'Samsung Official Shop',
                'url' => 'https://shopee.co.id/example-affiliate/galaxy-s25-ultra-samsung',
                'price' => 21499000.00,
                'currency' => 'IDR',
                'is_active' => true,
                'sort_order' => 1,
                'last_checked_at' => $now,
            ],
            [
                'product_id' => 2,
                'merchant' => 'Tokopedia',
                'store_name' => 'Samsung Electronics Indonesia',
                'url' => 'https://www.tokopedia.com/example-affiliate/galaxy-s25-ultra-official',
                'price' => 21299000.00,
                'currency' => 'IDR',
                'is_active' => true,
                'sort_order' => 2,
                'last_checked_at' => $now,
            ],
            [
                'product_id' => 2,
                'merchant' => 'Lazada',
                'store_name' => 'Samsung Flagship Store',
                'url' => 'https://www.lazada.co.id/example-affiliate/galaxy-s25-ultra-lazada',
                'price' => 21599000.00,
                'currency' => 'IDR',
                'is_active' => false,
                'sort_order' => 3,
                'last_checked_at' => $now->copy()->subDays(3),
            ],
        ];

        $rows = array_map(function (array $item) use ($now): array {
            return [
                'product_id' => $item['product_id'],
                'merchant' => $item['merchant'],
                'store_name' => $item['store_name'],
                'url' => $item['url'],
                'price' => $item['price'],
                'currency' => $item['currency'],
                'is_active' => $item['is_active'],
                'sort_order' => $item['sort_order'],
                'last_checked_at' => $item['last_checked_at'],
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ];
        }, $affiliates);

        DB::table('product_affiliates')->insert($rows);
    }
}
