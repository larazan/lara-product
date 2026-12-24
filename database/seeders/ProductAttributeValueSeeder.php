<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductAttributeValueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productsData = [
            'iphone-17-pro-max' => [
                'weight' => 233,
                'height' => 163.4,
                'width' => 77.6,
                'thickness' => 8.75,
                'build_material' => 'titanium',
                'water_resistance' => 'ip68',
                'screen_size' => 6.9,
                'display_type' => 'ltpo_amoled',
                'resolution' => '2868 x 1320',
                'refresh_rate' => 120,
                'peak_brightness' => 3000,
                'screen_protection' => 'Ceramic Shield',
                'processor' => 'Apple A19 Pro',
                'cpu_cores' => 6,
                'cpu_frequency' => 4.2,
                'gpu' => 'Apple GPU (6-core)',
                'ram' => 12,
                'internal_storage' => 256,
                'expandable_storage' => false,
                'main_camera_resolution' => 48,
                'ultrawide_camera' => true,
                'telephoto_camera' => true,
                'optical_zoom' => 5,
                'front_camera_resolution' => 24,
                'max_video_resolution' => '4K 120fps Dolby Vision',
                'battery_capacity' => 5088,
                'wired_charging' => 35,
                'wireless_charging' => true,
                'battery_removable' => false,
                'stereo_speakers' => true,
                'headphone_jack' => false,
                'network_5g' => true,
                'wifi_version' => 'Wi-Fi 7',
                'bluetooth_version' => '5.4',
                'nfc' => true,
                'usb_type' => 'USB Type-C 3.2',
                'fingerprint_sensor' => false,
                'operating_system' => 'iOS 19',
                'os_update_support' => 6,
            ],
            'samsung-galaxy-s25-ultra' => [
                'weight' => 218,
                'height' => 162.8,
                'width' => 77.6,
                'thickness' => 8.2,
                'build_material' => 'titanium',
                'water_resistance' => 'ip68',
                'screen_size' => 6.9,
                'display_type' => 'dynamic_amoled',
                'resolution' => '3120 x 1440',
                'refresh_rate' => 120,
                'peak_brightness' => 2600,
                'screen_protection' => 'Corning Gorilla Armor 2',
                'processor' => 'Snapdragon 8 Elite for Galaxy',
                'cpu_cores' => 8,
                'cpu_frequency' => 4.47,
                'gpu' => 'Adreno 830',
                'ram' => 12,
                'internal_storage' => 256,
                'expandable_storage' => false,
                'main_camera_resolution' => 200,
                'ultrawide_camera' => true,
                'telephoto_camera' => true,
                'optical_zoom' => 5,
                'front_camera_resolution' => 12,
                'max_video_resolution' => '8K 30fps',
                'battery_capacity' => 5000,
                'wired_charging' => 45,
                'wireless_charging' => true,
                'battery_removable' => false,
                'stereo_speakers' => true,
                'headphone_jack' => false,
                'network_5g' => true,
                'wifi_version' => 'Wi-Fi 7',
                'bluetooth_version' => '5.4',
                'nfc' => true,
                'usb_type' => 'USB Type-C 3.2',
                'fingerprint_sensor' => true,
                'operating_system' => 'Android 15 (One UI 7)',
                'os_update_support' => 7,
            ],
            'xiaomi-15-ultra' => [
                'weight' => 226,
                'height' => 161.3,
                'width' => 75.3,
                'thickness' => 9.35,
                'build_material' => 'aluminum',
                'water_resistance' => 'ip68',
                'screen_size' => 6.73,
                'display_type' => 'ltpo_amoled',
                'resolution' => '3200 x 1440',
                'refresh_rate' => 120,
                'peak_brightness' => 3200,
                'screen_protection' => 'Xiaomi Shield Glass 2.0',
                'processor' => 'Snapdragon 8 Elite',
                'cpu_cores' => 8,
                'cpu_frequency' => 4.32,
                'gpu' => 'Adreno 830',
                'ram' => 16,
                'internal_storage' => 512,
                'expandable_storage' => false,
                'main_camera_resolution' => 50,
                'ultrawide_camera' => true,
                'telephoto_camera' => true,
                'optical_zoom' => 4.3,
                'front_camera_resolution' => 32,
                'max_video_resolution' => '8K 30fps',
                'battery_capacity' => 5410,
                'wired_charging' => 90,
                'wireless_charging' => true,
                'battery_removable' => false,
                'stereo_speakers' => true,
                'headphone_jack' => false,
                'network_5g' => true,
                'wifi_version' => 'Wi-Fi 7',
                'bluetooth_version' => '6.0',
                'nfc' => true,
                'usb_type' => 'USB Type-C 3.2',
                'fingerprint_sensor' => true,
                'operating_system' => 'Android 15 (HyperOS 2)',
                'os_update_support' => 5,
            ],
            'google-pixel-10-pro' => [
                'weight' => 207,
                'height' => 152.8,
                'width' => 72.0,
                'thickness' => 8.5,
                'build_material' => 'aluminum',
                'water_resistance' => 'ip68',
                'screen_size' => 6.3,
                'display_type' => 'ltpo_amoled',
                'resolution' => '2856 x 1280',
                'refresh_rate' => 120,
                'peak_brightness' => 3000,
                'screen_protection' => 'Gorilla Glass Victus 2',
                'processor' => 'Google Tensor G5',
                'cpu_cores' => 8,
                'cpu_frequency' => 3.7,
                'gpu' => 'PowerVR / IMG GPU',
                'ram' => 16,
                'internal_storage' => 256,
                'expandable_storage' => false,
                'main_camera_resolution' => 50,
                'ultrawide_camera' => true,
                'telephoto_camera' => true,
                'optical_zoom' => 5,
                'front_camera_resolution' => 42,
                'max_video_resolution' => '8K 30fps (upscaled)',
                'battery_capacity' => 4870,
                'wired_charging' => 29,
                'wireless_charging' => true,
                'battery_removable' => false,
                'stereo_speakers' => true,
                'headphone_jack' => false,
                'network_5g' => true,
                'wifi_version' => 'Wi-Fi 7',
                'bluetooth_version' => '5.4',
                'nfc' => true,
                'usb_type' => 'USB Type-C 3.2',
                'fingerprint_sensor' => true,
                'operating_system' => 'Android 16',
                'os_update_support' => 7,
            ],
        ];

        $slugs = array_keys($productsData);

        $products = Product::whereIn('slug', $slugs)
            ->pluck('id', 'slug');

        $allAttributeSlugs = collect($productsData)
            ->flatMap(fn(array $specs) => array_keys($specs))
            ->unique()
            ->values()
            ->all();

        $attributes = Attribute::whereIn('slug', $allAttributeSlugs)
            ->get()
            ->keyBy('slug');

        $now = now();
        $rows = [];

        DB::transaction(function () use ($productsData, $products, $attributes, $now, &$rows) {
            foreach ($productsData as $slug => $specs) {
                $productId = $products->get($slug);

                if (! $productId) {
                    $this->command?->warn("Product tidak ditemukan: {$slug}");
                    continue;
                }

                foreach ($specs as $attrSlug => $rawValue) {
                    $attribute = $attributes->get($attrSlug);

                    if (! $attribute) {
                        $this->command?->warn("Attribute tidak ditemukan: {$attrSlug}");
                        continue;
                    }

                    $value = match (true) {
                        is_null($rawValue) => null,
                        is_bool($rawValue) => $rawValue ? '1' : '0',
                        default => (string) $rawValue,
                    };

                    $rows[] = [
                        'product_id' => $productId,
                        'attribute_id' => $attribute->id,
                        'value' => $value,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            if (! empty($rows)) {
                DB::table('product_attribute_values')->upsert(
                    $rows,
                    ['product_id', 'attribute_id'],
                    ['value', 'updated_at']
                );
            }
        });

        $this->command?->info(
            'ProductAttributeValueSeeder berhasil dijalankan (' . count($rows) . ' baris diproses).'
        );
    }
}
