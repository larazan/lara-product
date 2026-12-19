<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductFaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $now = now();

        $faqs = [
            // Produk 1: iPhone 17 Pro Max
            [
                'product_id' => 1,
                'question' => [
                    'en' => 'Does the iPhone 17 Pro Max support dual eSIM or physical SIM cards?',
                    'id' => 'Apakah iPhone 17 Pro Max mendukung dual eSIM atau kartu SIM fisik?',
                ],
                'answer' => [
                    'en' => 'Availability depends on the regional model, with eSIM supported on global variants and physical nano-SIM slots remaining on select markets.',
                    'id' => 'Ketersediaannya bergantung pada varian regional, dengan dukungan eSIM pada model global serta slot nano-SIM fisik di pasar tertentu.',
                ],
                'is_active' => true,
                'order_position' => 1,
            ],
            [
                'product_id' => 1,
                'question' => [
                    'en' => 'How fast is wired and wireless charging on the iPhone 17 Pro Max?',
                    'id' => 'Seberapa cepat pengisian daya kabel dan nirkabel di iPhone 17 Pro Max?',
                ],
                'answer' => [
                    'en' => 'It supports fast USB-C wired charging as well as MagSafe and Qi2 wireless charging when paired with a compatible adapter.',
                    'id' => 'Perangkat ini mendukung pengisian cepat kabel USB-C serta pengisian nirkabel MagSafe dan Qi2 jika menggunakan adaptor yang kompatibel.',
                ],
                'is_active' => true,
                'order_position' => 2,
            ],
            [
                'product_id' => 1,
                'question' => [
                    'en' => 'Is the iPhone 17 Pro Max water and dust resistant?',
                    'id' => 'Apakah iPhone 17 Pro Max tahan air dan debu?',
                ],
                'answer' => [
                    'en' => 'Yes, it features an IP68 ingress protection rating for everyday splashes, rain, and dust exposure, though warranty does not cover liquid damage.',
                    'id' => 'Ya, perangkat ini memiliki sertifikasi ketahanan IP68 terhadap percikan harian, hujan, dan debu, meskipun garansi tidak mencakup kerusakan akibat cairan.',
                ],
                'is_active' => true,
                'order_position' => 3,
            ],
            [
                'product_id' => 1,
                'question' => [
                    'en' => 'Does the box include a USB-C power adapter?',
                    'id' => 'Apakah adaptor daya USB-C sudah termasuk di dalam kotak?',
                ],
                'answer' => [
                    'en' => 'Typically the box includes a USB-C charging cable and documentation, while the power adapter is sold separately.',
                    'id' => 'Umumnya kotak berisi kabel pengisi daya USB-C dan dokumentasi, sementara kepala charger dijual terpisah.',
                ],
                'is_active' => true,
                'order_position' => 4,
            ],

            // Produk 2: Samsung Galaxy S25 Ultra
            [
                'product_id' => 2,
                'question' => [
                    'en' => 'Does the Samsung Galaxy S25 Ultra come with a built-in S Pen?',
                    'id' => 'Apakah Samsung Galaxy S25 Ultra sudah dilengkapi S Pen bawaan?',
                ],
                'answer' => [
                    'en' => 'Yes, the S Pen slots directly into the bottom chassis for note-taking, sketching, and precision navigation without needing an external case.',
                    'id' => 'Ya, S Pen tersimpan langsung di bodi bawah untuk mencatat, menggambar, dan navigasi presisi tanpa perlu casing tambahan.',
                ],
                'is_active' => true,
                'order_position' => 1,
            ],
            [
                'product_id' => 2,
                'question' => [
                    'en' => 'How long does Samsung provide OS and security updates for the Galaxy S25 Ultra?',
                    'id' => 'Berapa lama dukungan pembaruan OS dan keamanan Samsung Galaxy S25 Ultra?',
                ],
                'answer' => [
                    'en' => 'It is eligible for multi-year Android OS upgrades and security patches under Samsung’s flagship update commitment from the launch date.',
                    'id' => 'Perangkat ini masuk dalam komitmen pembaruan OS Android dan patch keamanan multi-tahun Samsung terhitung sejak tanggal rilis.',
                ],
                'is_active' => true,
                'order_position' => 2,
            ],
            [
                'product_id' => 2,
                'question' => [
                    'en' => 'Can I expand storage on the Galaxy S25 Ultra using a microSD card?',
                    'id' => 'Apakah penyimpanan Galaxy S25 Ultra bisa ditambah dengan kartu microSD?',
                ],
                'answer' => [
                    'en' => 'No, storage is fixed at purchase, so choose the internal capacity tier that fits your photo, 4K/8K video, and offline app needs.',
                    'id' => 'Tidak, kapasitas penyimpanan bersifat tetap saat pembelian, jadi pilih varian internal yang sesuai dengan kebutuhan foto, video, dan aplikasi Anda.',
                ],
                'is_active' => true,
                'order_position' => 3,
            ],
            [
                'product_id' => 2,
                'question' => [
                    'en' => 'Does the Galaxy S25 Ultra support wireless reverse charging?',
                    'id' => 'Apakah Galaxy S25 Ultra mendukung wireless reverse charging?',
                ],
                'answer' => [
                    'en' => 'Yes, Wireless PowerShare lets you top up compatible earbuds or smartwatches directly on the back of the phone.',
                    'id' => 'Ya, fitur Wireless PowerShare memungkinkan Anda mengisi daya earbuds atau smartwatch yang kompatibel langsung dari bagian belakang ponsel.',
                ],
                'is_active' => true,
                'order_position' => 4,
            ],
        ];

        $rows = array_map(function (array $faq) use ($now): array {
            return [
                'product_id' => $faq['product_id'],
                'question' => json_encode($faq['question'], JSON_UNESCAPED_UNICODE),
                'answer' => json_encode($faq['answer'], JSON_UNESCAPED_UNICODE),
                'is_active' => $faq['is_active'],
                'order_position' => $faq['order_position'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $faqs);

        DB::table('product_faqs')->insert($rows);
    }
}
