<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductAttributeScoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $products = [
            'iphone-17-pro-max' => [
                'weight' => [9.10, 'Berat flagship besar yang masih seimbang di tangan.'],
                'height' => [8.80, 'Dimensi standar Pro Max.'],
                'width' => [8.70, 'Lebar bodi nyaman digenggam untuk ukuran layar besar.'],
                'thickness' => [8.90, 'Ketebalan terjaga dengan modul kamera besar.'],
                'build_material' => [9.50, 'Material premium berstandar flagship.'],
                'water_resistance' => [9.30, 'Perlindungan air dan debu kelas flagship.'],
                'screen_size' => [9.50, 'Layar luas untuk multimedia dan produktivitas.'],
                'display_type' => [9.40, 'Panel OLED/LTPO berakurasi tinggi.'],
                'resolution' => [9.30, 'Ketajaman tinggi di kelasnya.'],
                'refresh_rate' => [9.40, 'Adaptif hingga 120Hz.'],
                'peak_brightness' => [9.50, 'Sangat terang di bawah sinar matahari.'],
                'screen_protection' => [9.40, 'Proteksi kaca generasi terbaru.'],
                'processor' => [9.70, 'Performa single-core dan efisiensi sangat kuat.'],
                'cpu_cores' => [9.30, 'Arsitektur inti efisien.'],
                'cpu_frequency' => [9.20, 'Kecepatan clock tinggi.'],
                'gpu' => [9.60, 'Performa grafis dan ray tracing sangat baik.'],
                'ram' => [9.00, 'Kapasitas memori memadai untuk AI dan multitasking.'],
                'internal_storage' => [9.40, 'Opsi penyimpanan besar dan cepat.'],
                'expandable_storage' => [2.00, 'Tidak mendukung slot microSD.'],
                'main_camera_resolution' => [9.20, 'Konsistensi warna dan detail tinggi.'],
                'ultrawide_camera' => [9.20, 'Kamera ultrawide tajam untuk landscape dan macro.'],
                'telephoto_camera' => [9.40, 'Telefoto andal untuk potret dan jarak menengah.'],
                'optical_zoom' => [9.20, 'Jangkauan zoom optik kompetitif.'],
                'front_camera_resolution' => [9.30, 'Kualitas selfie dan video call sangat stabil.'],
                'max_video_resolution' => [9.80, 'Standar industri untuk perekaman video mobile.'],
                'battery_capacity' => [9.10, 'Daya tahan baterai sangat baik di kelasnya.'],
                'wired_charging' => [8.20, 'Kecepatan pengisian kabel cukup baik namun bukan tercepat.'],
                'wireless_charging' => [9.50, 'Ekosistem pengisian nirkabel matang.'],
                'battery_removable' => [1.00, 'Baterai tanam permanen.'],
                'stereo_speakers' => [9.40, 'Audio stereo jernih dan bertenaga.'],
                'headphone_jack' => [1.00, 'Tidak memiliki jack audio 3.5mm.'],
                'network_5g' => [9.50, 'Dukungan 5G multi-band lengkap.'],
                'wifi_version' => [9.40, 'Wi-Fi generasi terbaru.'],
                'bluetooth_version' => [9.20, 'Konektivitas Bluetooth stabil.'],
                'nfc' => [9.50, 'NFC lengkap untuk pembayaran dan akses.'],
                'usb_type' => [9.00, 'USB-C berkecepatan tinggi.'],
                'fingerprint_sensor' => [5.00, 'Mengandalkan autentikasi biometrik alternatif (Face ID).'],
                'operating_system' => [9.50, 'Ekosistem OS matang dan terintegrasi.'],
                'os_update_support' => [9.80, 'Dukungan pembaruan OS jangka panjang.'],
            ],
            'samsung-galaxy-s25-ultra' => [
                'weight' => [8.90, 'Bobot tergolong ringan untuk kelas Ultra dengan S Pen.'],
                'height' => [8.80, 'Tinggi proporsional untuk layar besar.'],
                'width' => [8.70, 'Sudut lebih ergonomis dibanding generasi sebelumnya.'],
                'thickness' => [9.00, 'Profil tipis dengan baterai besar.'],
                'build_material' => [9.50, 'Rangka dan bodi flagship kokoh.'],
                'water_resistance' => [9.30, 'Ketahanan air dan debu tinggi.'],
                'screen_size' => [9.60, 'Layar sangat luas dan imersif.'],
                'display_type' => [9.60, 'Panel AMOLED kelas atas dengan lapisan anti-reflektif.'],
                'resolution' => [9.60, 'Resolusi sangat tajam.'],
                'refresh_rate' => [9.40, 'Adaptif hingga 120Hz.'],
                'peak_brightness' => [9.40, 'Kecerahan tinggi untuk luar ruangan.'],
                'screen_protection' => [9.50, 'Perlindungan layar kuat dan anti-silau.'],
                'processor' => [9.60, 'Performa komputasi dan AI sangat kencang.'],
                'cpu_cores' => [9.40, 'Konfigurasi inti tinggi untuk beban berat.'],
                'cpu_frequency' => [9.50, 'Clock tinggi untuk komputasi puncak.'],
                'gpu' => [9.50, 'Performa gaming sangat kuat.'],
                'ram' => [9.40, 'Kapasitas RAM lega untuk multitasking berat.'],
                'internal_storage' => [9.40, 'Penyimpanan cepat dan besar.'],
                'expandable_storage' => [2.00, 'Tidak mendukung ekspansi kartu memori.'],
                'main_camera_resolution' => [9.70, 'Resolusi tinggi dengan detail sangat kaya.'],
                'ultrawide_camera' => [9.20, 'Sudut lebar serbaguna.'],
                'telephoto_camera' => [9.60, 'Sistem telefoto ganda yang fleksibel.'],
                'optical_zoom' => [9.60, 'Keunggulan zoom optik jarak jauh.'],
                'front_camera_resolution' => [9.00, 'Kamera depan tajam dan konsisten.'],
                'max_video_resolution' => [9.50, 'Perekaman resolusi tinggi dan fitur pro lengkap.'],
                'battery_capacity' => [9.40, 'Kapasitas baterai besar untuk seharian penuh.'],
                'wired_charging' => [8.90, 'Fast charging kabel lebih cepat dari rata-rata flagship.'],
                'wireless_charging' => [9.20, 'Mendukung wireless charging dan reverse wireless.'],
                'battery_removable' => [1.00, 'Baterai tanam permanen.'],
                'stereo_speakers' => [9.30, 'Keluaran suara stereo lantang.'],
                'headphone_jack' => [1.00, 'Tidak memiliki jack audio 3.5mm.'],
                'network_5g' => [9.50, 'Dukungan 5G lengkap.'],
                'wifi_version' => [9.50, 'Dukungan Wi-Fi generasi terbaru.'],
                'bluetooth_version' => [9.30, 'Koneksi stabil untuk perangkat audio/wearable.'],
                'nfc' => [9.50, 'NFC aktif untuk transaksi digital.'],
                'usb_type' => [9.10, 'USB-C multifungsi.'],
                'fingerprint_sensor' => [9.60, 'Sensor sidik jari ultrasonik di layar sangat responsif.'],
                'operating_system' => [9.30, 'Fitur kustomisasi dan produktivitas sangat kaya.'],
                'os_update_support' => [9.70, 'Komitmen pembaruan OS dan keamanan panjang.'],
            ],
            'xiaomi-15-ultra' => [
                'weight' => [8.60, 'Bobot cukup padat karena sensor kamera besar.'],
                'height' => [8.80, 'Tinggi khas flagship layar besar.'],
                'width' => [8.60, 'Lebar seimbang dengan karakter bodi kamera.'],
                'thickness' => [8.50, 'Sedikit lebih tebal di area modul optik.'],
                'build_material' => [9.40, 'Konstruksi flagship dengan sentuhan desain fotografi.'],
                'water_resistance' => [9.30, 'Ketahanan air dan debu tinggi untuk kelasnya.'],
                'screen_size' => [9.40, 'Layar luas dan tajam untuk konten HDR.'],
                'display_type' => [9.50, 'Panel LTPO AMOLED beresolusi tinggi.'],
                'resolution' => [9.50, 'Detail layar sangat tajam.'],
                'refresh_rate' => [9.40, 'Adaptif hingga 120Hz.'],
                'peak_brightness' => [9.60, 'Kecerahan puncak tinggi untuk kondisi terang.'],
                'screen_protection' => [9.20, 'Perlindungan kaca tangguh.'],
                'processor' => [9.60, 'Performa komputasi kencang di beban berat.'],
                'cpu_cores' => [9.40, 'Konfigurasi inti kompetitif.'],
                'cpu_frequency' => [9.50, 'Frekuensi tinggi untuk respons cepat.'],
                'gpu' => [9.60, 'Performa grafis sangat kuat untuk gaming.'],
                'ram' => [9.50, 'Kapasitas RAM besar untuk multitasking.'],
                'internal_storage' => [9.40, 'Penyimpanan cepat dan lega.'],
                'expandable_storage' => [2.00, 'Tidak mendukung slot microSD.'],
                'main_camera_resolution' => [9.70, 'Sensor besar dengan karakter warna khas kolaborasi optik.'],
                'ultrawide_camera' => [9.30, 'Kamera ultrawide tajam untuk lanskap.'],
                'telephoto_camera' => [9.70, 'Kemampuan telefoto dan potret sangat menonjol.'],
                'optical_zoom' => [9.60, 'Jangkauan zoom optik sangat kuat.'],
                'front_camera_resolution' => [9.00, 'Kamera depan cukup tajam untuk kebutuhan harian.'],
                'max_video_resolution' => [9.50, 'Dukungan perekaman resolusi tinggi dan profil warna.'],
                'battery_capacity' => [9.50, 'Kapasitas baterai besar untuk daya tahan panjang.'],
                'wired_charging' => [9.70, 'Pengisian kabel sangat cepat di kelas flagship.'],
                'wireless_charging' => [9.60, 'Fast wireless charging sangat kompetitif.'],
                'battery_removable' => [1.00, 'Baterai tanam permanen.'],
                'stereo_speakers' => [9.30, 'Speaker stereo lantang dan jernih.'],
                'headphone_jack' => [1.00, 'Tidak memiliki jack audio 3.5mm.'],
                'network_5g' => [9.50, 'Dukungan 5G lengkap.'],
                'wifi_version' => [9.50, 'Wi-Fi generasi terbaru.'],
                'bluetooth_version' => [9.30, 'Konektivitas Bluetooth stabil.'],
                'nfc' => [9.50, 'NFC aktif untuk pembayaran nirsentuh.'],
                'usb_type' => [9.10, 'USB-C berkecepatan tinggi.'],
                'fingerprint_sensor' => [9.50, 'Sensor sidik jari di layar responsif.'],
                'operating_system' => [9.00, 'Banyak fitur kustomisasi dan utilitas.'],
                'os_update_support' => [9.00, 'Dukungan pembaruan cukup panjang di kelas Android.'],
            ],
            'google-pixel-10-pro' => [
                'weight' => [9.10, 'Bobot proporsional dan nyaman digenggam.'],
                'height' => [9.00, 'Dimensi ringkas dibanding varian XL/Ultra.'],
                'width' => [9.00, 'Ergonomis untuk penggunaan satu tangan.'],
                'thickness' => [8.90, 'Ketebalan terjaga dengan bar kamera khas.'],
                'build_material' => [9.40, 'Material premium dengan finishing rapi.'],
                'water_resistance' => [9.30, 'Perlindungan air dan debu kelas flagship.'],
                'screen_size' => [9.10, 'Ukuran ideal untuk keseimbangan portabilitas dan layar.'],
                'display_type' => [9.50, 'Panel LTPO OLED dengan akurasi warna tinggi.'],
                'resolution' => [9.40, 'Ketajaman tinggi.'],
                'refresh_rate' => [9.40, 'Adaptif hingga 120Hz.'],
                'peak_brightness' => [9.50, 'Mudah terbaca di bawah sinar matahari.'],
                'screen_protection' => [9.30, 'Proteksi kaca generasi modern.'],
                'processor' => [9.10, 'Fokus kuat pada efisiensi AI dan komputasi fotografi.'],
                'cpu_cores' => [9.00, 'Konfigurasi inti seimbang untuk tugas harian & AI.'],
                'cpu_frequency' => [8.80, 'Bukan yang tertinggi di angka clock, namun teroptimasi.'],
                'gpu' => [8.80, 'Cukup untuk gaming kasual-menengah, bukan fokus utama.'],
                'ram' => [9.40, 'RAM besar untuk menunjang fitur AI on-device.'],
                'internal_storage' => [9.10, 'Opsi penyimpanan memadai.'],
                'expandable_storage' => [2.00, 'Tidak mendukung slot microSD.'],
                'main_camera_resolution' => [9.60, 'Pemrosesan komputasional dan dynamic range sangat kuat.'],
                'ultrawide_camera' => [9.20, 'Ultrawide konsisten dengan warna kamera utama.'],
                'telephoto_camera' => [9.40, 'Telefoto andal untuk potret dan jarak menengah.'],
                'optical_zoom' => [9.20, 'Zoom optik kompetitif di ukuran bodi ringkas.'],
                'front_camera_resolution' => [9.40, 'Kamera depan sangat baik untuk selfie dan vlogging.'],
                'max_video_resolution' => [9.40, 'Stabilisasi dan pemrosesan video sangat mulus.'],
                'battery_capacity' => [8.90, 'Cukup untuk pemakaian normal harian.'],
                'wired_charging' => [8.40, 'Kecepatan pengisian kabel standar flagship modern.'],
                'wireless_charging' => [9.20, 'Mendukung pengisian nirkabel praktis.'],
                'battery_removable' => [1.00, 'Baterai tanam permanen.'],
                'stereo_speakers' => [9.20, 'Audio stereo bersih dan seimbang.'],
                'headphone_jack' => [1.00, 'Tidak memiliki jack audio 3.5mm.'],
                'network_5g' => [9.50, 'Dukungan 5G lengkap.'],
                'wifi_version' => [9.40, 'Wi-Fi generasi terbaru.'],
                'bluetooth_version' => [9.20, 'Koneksi Bluetooth stabil.'],
                'nfc' => [9.50, 'NFC lengkap untuk transaksi digital.'],
                'usb_type' => [9.00, 'USB-C standar modern.'],
                'fingerprint_sensor' => [9.40, 'Sensor sidik jari di layar cepat dan akurat.'],
                'operating_system' => [9.70, 'Pengalaman Android bersih dengan integrasi AI mendalam.'],
                'os_update_support' => [9.90, 'Komitmen pembaruan OS dan keamanan sangat panjang.'],
            ],
        ];

        // Contoh override manual admin (opsional)
        $manualOverrides = [
            'iphone-17-pro-max' => [
                'max_video_resolution' => [9.90, 'Dinaikkan manual oleh admin untuk kebutuhan videografi.'],
            ],
            'samsung-galaxy-s25-ultra' => [
                'optical_zoom' => [9.80, 'Dinaikkan manual oleh admin setelah pengujian zoom.'],
            ],
            'xiaomi-15-ultra' => [
                'telephoto_camera' => [9.85, 'Dinaikkan manual oleh admin untuk performa telefoto.'],
            ],
            'google-pixel-10-pro' => [
                'operating_system' => [9.85, 'Dinaikkan manual oleh admin untuk konsistensi pengalaman OS.'],
            ],
        ];

        DB::transaction(function () use ($products, $manualOverrides) {
            foreach ($products as $slug => $scores) {
                $product = Product::where('slug', $slug)->first();

                if (! $product) {
                    $this->command?->warn("Product tidak ditemukan: {$slug}");
                    continue;
                }

                // Ambil category_attributes yang terhubung dengan kategori produk
                $categoryAttributes = DB::table('category_attributes as ca')
                    ->join('attributes as a', 'a.id', '=', 'ca.attribute_id')
                    ->where('ca.category_id', $product->category_id)
                    ->select('ca.id as category_attribute_id', 'a.slug')
                    ->get();

                if ($categoryAttributes->isEmpty()) {
                    $this->command?->warn(
                        "CategoryAttribute tidak ditemukan untuk product '{$slug}' (category_id: {$product->category_id})."
                    );
                    continue;
                }

                $overridesForProduct = $manualOverrides[$slug] ?? [];

                foreach ($categoryAttributes as $ca) {
                    if (! isset($scores[$ca->slug])) {
                        continue;
                    }

                    [$calculatedScore, $defaultNote] = $scores[$ca->slug];

                    $hasManual = isset($overridesForProduct[$ca->slug]);
                    $manualScore = $hasManual ? $overridesForProduct[$ca->slug][0] : null;
                    $finalScore = $hasManual ? $manualScore : $calculatedScore;
                    $notes = $hasManual ? $overridesForProduct[$ca->slug][1] : $defaultNote;

                    DB::table('product_attribute_scores')->updateOrInsert(
                        [
                            'product_id' => $product->id,
                            'category_attribute_id' => $ca->category_attribute_id,
                        ],
                        [
                            'calculated_score' => $calculatedScore,
                            'manual_score' => $manualScore,
                            'final_score' => $finalScore,
                            'is_manual' => $hasManual,
                            'notes' => $notes,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );
                }
            }
        });

        $this->command?->info('ProductAttributeScoreSeeder berhasil dijalankan.');
    }
}
