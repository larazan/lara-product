<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $faqs = [
            [
                'question' => [
                    'en' => 'What is this platform and how does it differ from a regular spec sheet?',
                    'id' => 'Apa platform ini dan apa bedanya dengan tabel spesifikasi biasa?'
                ],
                'answer' => [
                    'en' => 'We are a product review and head-to-head comparison platform. Instead of raw spec dumps, we normalize attributes, apply weighted scoring, and highlight practical trade-offs.',
                    'id' => 'Kami adalah platform ulasan dan komparasi produk head-to-head. Daripada sekadar daftar spesifikasi mentah, kami menstandarkan atribut, menerapkan skor berbobot, dan menyoroti kelebihan serta kekurangan praktisnya.'
                ],
                'order_position' => 1,
                'is_active' => true,
            ],
            [
                'question' => [
                    'en' => 'How are comparison scores and rankings calculated?',
                    'id' => 'Bagaimana skor komparasi dan peringkat dihitung?'
                ],
                'answer' => [
                    'en' => 'Scores are computed using category-specific weights across performance, features, efficiency, value for money, and verified review signals. Changing weight presets recalculates rankings dynamically.',
                    'id' => 'Skor dihitung menggunakan bobot khusus per kategori—mencakup performa, fitur, efisiensi, nilai harga, dan sinyal ulasan terverifikasi. Mengubah preset bobot akan menghitung ulang peringkat secara dinamis.'
                ],
                'order_position' => 2,
                'is_active' => true,
            ],
            [
                'question' => [
                    'en' => 'Can I compare products across different categories or only within the same one?',
                    'id' => 'Apakah saya bisa membandingkan produk lintas kategori atau hanya di kategori yang sama?'
                ],
                'answer' => [
                    'en' => 'Side-by-side score comparisons work best within the same category where criteria are apples-to-apples, though you can still open individual product pages to inspect shared specs.',
                    'id' => 'Komparasi skor berdampingan paling akurat di kategori yang sama karena kriterianya sepadan, namun Anda tetap bisa membuka halaman tiap produk untuk melihat atribut yang relevan.'
                ],
                'order_position' => 3,
                'is_active' => true,
            ],
            [
                'question' => [
                    'en' => 'How do you handle missing specs or conflicting manufacturer claims?',
                    'id' => 'Bagaimana cara menangani spesifikasi yang kosong atau klaim pabrikan yang berbeda?'
                ],
                'answer' => [
                    'en' => 'We prioritize official datasheets, regional variants, and independent benchmarks. Missing fields are marked as unavailable rather than guessed, and conflicting claims are flagged for review.',
                    'id' => 'Kami memprioritaskan datasheet resmi, varian regional, dan benchmark independen. Data yang kosong ditandai tidak tersedia alih-alih ditebak, dan klaim yang bertentangan ditandai untuk verifikasi.'
                ],
                'order_position' => 4,
                'is_active' => true,
            ],
            [
                'question' => [
                    'en' => 'Do you accept paid placements or sponsorships in comparison scores?',
                    'id' => 'Apakah penempatan berbayar atau sponsor memengaruhi skor komparasi?'
                ],
                'answer' => [
                    'en' => 'No. Formulaic scores and editorial verdicts are separated from commercial placements. Any sponsored module, featured slot, or affiliate link is clearly labeled.',
                    'id' => 'Tidak. Skor berbasis formula dan penilaian editorial dipisahkan dari slot komersial. Modul sponsor, penempatan unggulan, atau tautan afiliasi selalu diberi label yang jelas.'
                ],
                'order_position' => 5,
                'is_active' => true,
            ],
            [
                'question' => [
                    'en' => 'How do affiliate links work when I buy through a comparison page?',
                    'id' => 'Bagaimana cara kerja tautan afiliasi saat saya membeli dari halaman komparasi?'
                ],
                'answer' => [
                    'en' => 'Some merchant buttons use affiliate tracking. If you complete a purchase, we may earn a commission at no extra cost to you, which helps fund data maintenance and hosting.',
                    'id' => 'Sebagian tombol toko menggunakan pelacakan afiliasi. Jika transaksi berhasil, kami bisa mendapat komisi tanpa biaya tambahan bagi Anda untuk membantu biaya data dan infrastruktur.'
                ],
                'order_position' => 6,
                'is_active' => true,
            ],
            [
                'question' => [
                    'en' => 'Why do prices and availability differ from my local store?',
                    'id' => 'Mengapa harga dan ketersediaan bisa berbeda dengan toko lokal saya?'
                ],
                'answer' => [
                    'en' => 'Pricing reflects regional feeds, flash sales, taxes, and stock snapshots that can change rapidly. Always verify the final checkout price and warranty terms on the merchant page.',
                    'id' => 'Harga mengikuti feed regional, promo kilat, pajak, dan snapshot stok yang cepat berubah. Selalu pastikan harga akhir saat checkout serta ketentuan garansi di halaman merchant.'
                ],
                'order_position' => 7,
                'is_active' => true,
            ],
            [
                'question' => [
                    'en' => 'Can users submit reviews, corrections, or missing products?',
                    'id' => 'Apakah pengguna bisa mengirim ulasan, koreksi data, atau produk yang belum ada?'
                ],
                'answer' => [
                    'en' => 'Yes. You can submit pros/cons reviews, report outdated specs with a source URL, or request a new product entry. Submissions go through moderation before publishing.',
                    'id' => 'Ya. Anda bisa mengirim ulasan pro/kontra, melaporkan spesifikasi usang beserta sumbernya, atau mengajukan produk baru. Semua kiriman melewati moderasi sebelum tayang.'
                ],
                'order_position' => 8,
                'is_active' => true,
            ],
            [
                'question' => [
                    'en' => 'How can I share a specific product matchup with someone else?',
                    'id' => 'Bagaimana cara membagikan perbandingan produk tertentu ke orang lain?'
                ],
                'answer' => [
                    'en' => 'Every matchup generates a canonical comparison URL—and custom weight presets can be shared directly so recipients see the exact same side-by-side breakdown.',
                    'id' => 'Setiap duel produk memiliki URL komparasi kanonis—dan preset bobot kustom bisa dibagikan langsung agar penerima melihat rincian berdampingan yang sama.'
                ],
                'order_position' => 9,
                'is_active' => true,
            ],
            [
                'question' => [
                    'en' => 'Do I need an account to compare products or save watchlists?',
                    'id' => 'Apakah perlu akun untuk membandingkan produk atau menyimpan daftar pantauan?'
                ],
                'answer' => [
                    'en' => 'You can run comparisons and read reviews without an account. Signing in lets you save comparison lists, track price/spec updates, and manage submitted reviews.',
                    'id' => 'Anda bisa membandingkan produk dan membaca ulasan tanpa akun. Masuk diperlukan untuk menyimpan daftar komparasi, memantau perubahan data, dan mengelola ulasan yang dikirim.'
                ],
                'order_position' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faqData) {
            Faq::create($faqData);
            // The slug will be automatically generated by the HasSlug trait
        }
    }
}
