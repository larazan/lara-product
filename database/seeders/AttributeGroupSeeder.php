<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\AttributeGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttributeGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $groupsByCategory = [
            // Electronics & Computers
            'smartphones' => [
                ['en' => 'Design', 'id' => 'Desain', 'weight' => 1],
                ['en' => 'Display', 'id' => 'Layar', 'weight' => 1],
                ['en' => 'Performance', 'id' => 'Performa', 'weight' => 1],
                ['en' => 'Memory', 'id' => 'Memori', 'weight' => 1],
                ['en' => 'Cameras', 'id' => 'Kamera', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Audio', 'id' => 'Audio', 'weight' => 1],
                ['en' => 'Connectivity & Features', 'id' => 'Konektivitas & Fitur', 'weight' => 1],
                ['en' => 'Software', 'id' => 'Perangkat Lunak', 'weight' => 1],
            ],
            'ultrabooks' => [
                ['en' => 'Design & Mobility', 'id' => 'Desain & Mobilitas', 'weight' => 1],
                ['en' => 'Display', 'id' => 'Layar', 'weight' => 1],
                ['en' => 'Processor', 'id' => 'Prosesor', 'weight' => 1],
                ['en' => 'Graphics', 'id' => 'Grafis', 'weight' => 1],
                ['en' => 'Memory & Storage', 'id' => 'Memori & Penyimpanan', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Connectivity & Ports', 'id' => 'Konektivitas & Port', 'weight' => 1],
                ['en' => 'Features', 'id' => 'Fitur', 'weight' => 1],
            ],
            'gaming-laptops' => [
                ['en' => 'Design & Mobility', 'id' => 'Desain & Mobilitas', 'weight' => 1],
                ['en' => 'Display', 'id' => 'Layar', 'weight' => 1],
                ['en' => 'Processor', 'id' => 'Prosesor', 'weight' => 1],
                ['en' => 'Graphics', 'id' => 'Grafis', 'weight' => 1],
                ['en' => 'Memory & Storage', 'id' => 'Memori & Penyimpanan', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Connectivity & Ports', 'id' => 'Konektivitas & Port', 'weight' => 1],
                ['en' => 'Features', 'id' => 'Fitur', 'weight' => 1],
            ],
            'chromebooks' => [
                ['en' => 'Design & Mobility', 'id' => 'Desain & Mobilitas', 'weight' => 1],
                ['en' => 'Display', 'id' => 'Layar', 'weight' => 1],
                ['en' => 'Processor', 'id' => 'Prosesor', 'weight' => 1],
                ['en' => 'Graphics', 'id' => 'Grafis', 'weight' => 1],
                ['en' => 'Memory & Storage', 'id' => 'Memori & Penyimpanan', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Connectivity & Ports', 'id' => 'Konektivitas & Port', 'weight' => 1],
                ['en' => 'Features', 'id' => 'Fitur', 'weight' => 1],
            ],
            'desktop-towers' => [
                ['en' => 'Processor', 'id' => 'Prosesor', 'weight' => 1],
                ['en' => 'Graphics', 'id' => 'Grafis', 'weight' => 1],
                ['en' => 'Memory & Storage', 'id' => 'Memori & Penyimpanan', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Power & Cooling', 'id' => 'Daya & Pendinginan', 'weight' => 1],
                ['en' => 'Dimensions & Design', 'id' => 'Dimensi & Desain', 'weight' => 1],
            ],
            'all-in-ones-pcs' => [
                ['en' => 'Processor', 'id' => 'Prosesor', 'weight' => 1],
                ['en' => 'Graphics', 'id' => 'Grafis', 'weight' => 1],
                ['en' => 'Memory & Storage', 'id' => 'Memori & Penyimpanan', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Power & Cooling', 'id' => 'Daya & Pendinginan', 'weight' => 1],
                ['en' => 'Dimensions & Design', 'id' => 'Dimensi & Desain', 'weight' => 1],
            ],
            'tablets' => [
                ['en' => 'Processor', 'id' => 'Prosesor', 'weight' => 1],
                ['en' => 'Graphics', 'id' => 'Grafis', 'weight' => 1],
                ['en' => 'Memory & Storage', 'id' => 'Memori & Penyimpanan', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Power & Cooling', 'id' => 'Daya & Pendinginan', 'weight' => 1],
                ['en' => 'Dimensions & Design', 'id' => 'Dimensi & Desain', 'weight' => 1],
            ],
            'mini-pcs' => [
                ['en' => 'Processor', 'id' => 'Prosesor', 'weight' => 1],
                ['en' => 'Graphics', 'id' => 'Grafis', 'weight' => 1],
                ['en' => 'Memory & Storage', 'id' => 'Memori & Penyimpanan', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Power & Cooling', 'id' => 'Daya & Pendinginan', 'weight' => 1],
                ['en' => 'Dimensions & Design', 'id' => 'Dimensi & Desain', 'weight' => 1],
            ],
            'processors-cpus' => [
                ['en' => 'Core Specifications', 'id' => 'Spesifikasi Inti', 'weight' => 1],
                ['en' => 'Performance', 'id' => 'Performa', 'weight' => 1],
                ['en' => 'Power & Thermals', 'id' => 'Daya & Termal', 'weight' => 1],
                ['en' => 'Connectivity & Compatibility', 'id' => 'Konektivitas & Kompatibilitas', 'weight' => 1],
            ],
            'graphics-cards-gpu' => [
                ['en' => 'Core Specifications', 'id' => 'Spesifikasi Inti', 'weight' => 1],
                ['en' => 'Performance', 'id' => 'Performa', 'weight' => 1],
                ['en' => 'Power & Thermals', 'id' => 'Daya & Termal', 'weight' => 1],
                ['en' => 'Connectivity & Compatibility', 'id' => 'Konektivitas & Kompatibilitas', 'weight' => 1],
            ],
            'motherboards' => [
                ['en' => 'Core Specifications', 'id' => 'Spesifikasi Inti', 'weight' => 1],
                ['en' => 'Performance', 'id' => 'Performa', 'weight' => 1],
                ['en' => 'Power & Thermals', 'id' => 'Daya & Termal', 'weight' => 1],
                ['en' => 'Connectivity & Compatibility', 'id' => 'Konektivitas & Kompatibilitas', 'weight' => 1],
            ],
            'ram-modules' => [
                ['en' => 'Core Specifications', 'id' => 'Spesifikasi Inti', 'weight' => 1],
                ['en' => 'Performance', 'id' => 'Performa', 'weight' => 1],
                ['en' => 'Power & Thermals', 'id' => 'Daya & Termal', 'weight' => 1],
                ['en' => 'Connectivity & Compatibility', 'id' => 'Konektivitas & Kompatibilitas', 'weight' => 1],
            ],
            'monitors' => [
                ['en' => 'Display', 'id' => 'Layar', 'weight' => 1],
                ['en' => 'Performance', 'id' => 'Performa', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Ergonomics & Design', 'id' => 'Ergonomi & Desain', 'weight' => 1],
                ['en' => 'Power & Features', 'id' => 'Daya & Fitur', 'weight' => 1],
            ],
            'over-ear-headphones' => [
                ['en' => 'Design & Comfort', 'id' => 'Desain & Kenyamanan', 'weight' => 1],
                ['en' => 'Sound Quality', 'id' => 'Kualitas Suara', 'weight' => 1],
                ['en' => 'Noise Cancellation', 'id' => 'Peredam Bising', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Microphone & Controls', 'id' => 'Mikrofon & Kontrol', 'weight' => 1],
                ['en' => 'Features', 'id' => 'Fitur', 'weight' => 1],
            ],
            'in-ear-headphones' => [
                ['en' => 'Design & Comfort', 'id' => 'Desain & Kenyamanan', 'weight' => 1],
                ['en' => 'Sound Quality', 'id' => 'Kualitas Suara', 'weight' => 1],
                ['en' => 'Noise Cancellation', 'id' => 'Peredam Bising', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Microphone & Controls', 'id' => 'Mikrofon & Kontrol', 'weight' => 1],
                ['en' => 'Features', 'id' => 'Fitur', 'weight' => 1],
            ],
            'on-ear-headphones' => [
                ['en' => 'Design & Comfort', 'id' => 'Desain & Kenyamanan', 'weight' => 1],
                ['en' => 'Sound Quality', 'id' => 'Kualitas Suara', 'weight' => 1],
                ['en' => 'Noise Cancellation', 'id' => 'Peredam Bising', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Microphone & Controls', 'id' => 'Mikrofon & Kontrol', 'weight' => 1],
                ['en' => 'Features', 'id' => 'Fitur', 'weight' => 1],
            ],
            'true-wireless-earbuds-tws' => [
                ['en' => 'Design & Comfort', 'id' => 'Desain & Kenyamanan', 'weight' => 1],
                ['en' => 'Sound Quality', 'id' => 'Kualitas Suara', 'weight' => 1],
                ['en' => 'Noise Cancellation', 'id' => 'Peredam Bising', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Microphone & Controls', 'id' => 'Mikrofon & Kontrol', 'weight' => 1],
                ['en' => 'Features', 'id' => 'Fitur', 'weight' => 1],
            ],
            'bluetooth-speakers' => [
                ['en' => 'Sound Quality', 'id' => 'Kualitas Suara', 'weight' => 1],
                ['en' => 'Power & Volume', 'id' => 'Daya & Volume', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Durability & Design', 'id' => 'Ketahanan & Desain', 'weight' => 1],
            ],
            'oled-tvs' => [
                ['en' => 'Display', 'id' => 'Layar', 'weight' => 1],
                ['en' => 'Picture Quality', 'id' => 'Kualitas Gambar', 'weight' => 1],
                ['en' => 'Audio', 'id' => 'Audio', 'weight' => 1],
                ['en' => 'Smart Features', 'id' => 'Fitur Pintar', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Power & Dimensions', 'id' => 'Daya & Dimensi', 'weight' => 1],
            ],
            'qled-tvs' => [
                ['en' => 'Display', 'id' => 'Layar', 'weight' => 1],
                ['en' => 'Picture Quality', 'id' => 'Kualitas Gambar', 'weight' => 1],
                ['en' => 'Audio', 'id' => 'Audio', 'weight' => 1],
                ['en' => 'Smart Features', 'id' => 'Fitur Pintar', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Power & Dimensions', 'id' => 'Daya & Dimensi', 'weight' => 1],
            ],
            'led-tvs' => [
                ['en' => 'Display', 'id' => 'Layar', 'weight' => 1],
                ['en' => 'Picture Quality', 'id' => 'Kualitas Gambar', 'weight' => 1],
                ['en' => 'Audio', 'id' => 'Audio', 'weight' => 1],
                ['en' => 'Smart Features', 'id' => 'Fitur Pintar', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Power & Dimensions', 'id' => 'Daya & Dimensi', 'weight' => 1],
            ],
            'mirrorless-cameras' => [
                ['en' => 'Image Quality', 'id' => 'Kualitas Gambar', 'weight' => 1],
                ['en' => 'Sensor & Optics', 'id' => 'Sensor & Optik', 'weight' => 1],
                ['en' => 'Photography Features', 'id' => 'Fitur Fotografi', 'weight' => 1],
                ['en' => 'Video', 'id' => 'Video', 'weight' => 1],
                ['en' => 'Autofocus & Speed', 'id' => 'Autofokus & Kecepatan', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Design & Battery', 'id' => 'Desain & Baterai', 'weight' => 1],
            ],
            'dslr-cameras' => [
                ['en' => 'Image Quality', 'id' => 'Kualitas Gambar', 'weight' => 1],
                ['en' => 'Sensor & Optics', 'id' => 'Sensor & Optik', 'weight' => 1],
                ['en' => 'Photography Features', 'id' => 'Fitur Fotografi', 'weight' => 1],
                ['en' => 'Video', 'id' => 'Video', 'weight' => 1],
                ['en' => 'Autofocus & Speed', 'id' => 'Autofokus & Kecepatan', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Design & Battery', 'id' => 'Desain & Baterai', 'weight' => 1],
            ],
            'compact-cameras' => [
                ['en' => 'Image Quality', 'id' => 'Kualitas Gambar', 'weight' => 1],
                ['en' => 'Sensor & Optics', 'id' => 'Sensor & Optik', 'weight' => 1],
                ['en' => 'Photography Features', 'id' => 'Fitur Fotografi', 'weight' => 1],
                ['en' => 'Video', 'id' => 'Video', 'weight' => 1],
                ['en' => 'Autofocus & Speed', 'id' => 'Autofokus & Kecepatan', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Design & Battery', 'id' => 'Desain & Baterai', 'weight' => 1],
            ],
            'action-cameras' => [
                ['en' => 'Video & Image Quality', 'id' => 'Kualitas Video & Gambar', 'weight' => 1],
                ['en' => 'Stabilization', 'id' => 'Stabilisasi', 'weight' => 1],
                ['en' => 'Durability', 'id' => 'Ketahanan', 'weight' => 1],
                ['en' => 'Battery & Storage', 'id' => 'Baterai & Penyimpanan', 'weight' => 1],
                ['en' => 'Connectivity & Features', 'id' => 'Konektivitas & Fitur', 'weight' => 1],
            ],
            'camcorders' => [
                ['en' => 'Video & Image Quality', 'id' => 'Kualitas Video & Gambar', 'weight' => 1],
                ['en' => 'Stabilization', 'id' => 'Stabilisasi', 'weight' => 1],
                ['en' => 'Durability', 'id' => 'Ketahanan', 'weight' => 1],
                ['en' => 'Battery & Storage', 'id' => 'Baterai & Penyimpanan', 'weight' => 1],
                ['en' => 'Connectivity & Features', 'id' => 'Konektivitas & Fitur', 'weight' => 1],
            ],
            'smartwatches' => [
                ['en' => 'Design & Display', 'id' => 'Desain & Layar', 'weight' => 1],
                ['en' => 'Health & Fitness', 'id' => 'Kesehatan & Kebugaran', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Software & Compatibility', 'id' => 'Perangkat Lunak & Kompatibilitas', 'weight' => 1],
                ['en' => 'Sensors & Features', 'id' => 'Sensor & Fitur', 'weight' => 1],
            ],
            'fitness-trackers' => [
                ['en' => 'Design & Display', 'id' => 'Desain & Layar', 'weight' => 1],
                ['en' => 'Health & Fitness', 'id' => 'Kesehatan & Kebugaran', 'weight' => 1],
                ['en' => 'Battery', 'id' => 'Baterai', 'weight' => 1],
                ['en' => 'Connectivity', 'id' => 'Konektivitas', 'weight' => 1],
                ['en' => 'Software & Compatibility', 'id' => 'Perangkat Lunak & Kompatibilitas', 'weight' => 1],
                ['en' => 'Sensors & Features', 'id' => 'Sensor & Fitur', 'weight' => 1],
            ],

            // Home & Kitchen / Major Appliances
            'air-fryers' => [
                ['en' => 'Capacity & Design', 'id' => 'Kapasitas & Desain', 'weight' => 1],
                ['en' => 'Performance', 'id' => 'Performa', 'weight' => 1],
                ['en' => 'Programs & Features', 'id' => 'Program & Fitur', 'weight' => 1],
                ['en' => 'Power & Efficiency', 'id' => 'Daya & Efisiensi', 'weight' => 1],
            ],
            'blenders' => [
                ['en' => 'Capacity & Design', 'id' => 'Kapasitas & Desain', 'weight' => 1],
                ['en' => 'Performance', 'id' => 'Performa', 'weight' => 1],
                ['en' => 'Programs & Features', 'id' => 'Program & Fitur', 'weight' => 1],
                ['en' => 'Power & Efficiency', 'id' => 'Daya & Efisiensi', 'weight' => 1],
            ],
            'coffee-makers' => [
                ['en' => 'Capacity & Design', 'id' => 'Kapasitas & Desain', 'weight' => 1],
                ['en' => 'Performance', 'id' => 'Performa', 'weight' => 1],
                ['en' => 'Programs & Features', 'id' => 'Program & Fitur', 'weight' => 1],
                ['en' => 'Power & Efficiency', 'id' => 'Daya & Efisiensi', 'weight' => 1],
            ],
            'microwaves' => [
                ['en' => 'Capacity & Design', 'id' => 'Kapasitas & Desain', 'weight' => 1],
                ['en' => 'Performance', 'id' => 'Performa', 'weight' => 1],
                ['en' => 'Programs & Features', 'id' => 'Program & Fitur', 'weight' => 1],
                ['en' => 'Power & Efficiency', 'id' => 'Daya & Efisiensi', 'weight' => 1],
            ],
            'single-door-refrigerators' => [
                ['en' => 'Capacity & Dimensions', 'id' => 'Kapasitas & Dimensi', 'weight' => 1],
                ['en' => 'Cooling Performance', 'id' => 'Performa Pendinginan', 'weight' => 1],
                ['en' => 'Energy Efficiency', 'id' => 'Efisiensi Energi', 'weight' => 1],
                ['en' => 'Storage & Features', 'id' => 'Penyimpanan & Fitur', 'weight' => 1],
            ],
            'two-door-refrigerators' => [
                ['en' => 'Capacity & Dimensions', 'id' => 'Kapasitas & Dimensi', 'weight' => 1],
                ['en' => 'Cooling Performance', 'id' => 'Performa Pendinginan', 'weight' => 1],
                ['en' => 'Energy Efficiency', 'id' => 'Efisiensi Energi', 'weight' => 1],
                ['en' => 'Storage & Features', 'id' => 'Penyimpanan & Fitur', 'weight' => 1],
            ],
            'side-by-side-refrigerators' => [
                ['en' => 'Capacity & Dimensions', 'id' => 'Kapasitas & Dimensi', 'weight' => 1],
                ['en' => 'Cooling Performance', 'id' => 'Performa Pendinginan', 'weight' => 1],
                ['en' => 'Energy Efficiency', 'id' => 'Efisiensi Energi', 'weight' => 1],
                ['en' => 'Storage & Features', 'id' => 'Penyimpanan & Fitur', 'weight' => 1],
            ],
            'french-door-refrigerators' => [
                ['en' => 'Capacity & Dimensions', 'id' => 'Kapasitas & Dimensi', 'weight' => 1],
                ['en' => 'Cooling Performance', 'id' => 'Performa Pendinginan', 'weight' => 1],
                ['en' => 'Energy Efficiency', 'id' => 'Efisiensi Energi', 'weight' => 1],
                ['en' => 'Storage & Features', 'id' => 'Penyimpanan & Fitur', 'weight' => 1],
            ],
            'chest-freezers' => [
                ['en' => 'Capacity & Dimensions', 'id' => 'Kapasitas & Dimensi', 'weight' => 1],
                ['en' => 'Cooling Performance', 'id' => 'Performa Pendinginan', 'weight' => 1],
                ['en' => 'Energy Efficiency', 'id' => 'Efisiensi Energi', 'weight' => 1],
                ['en' => 'Storage & Features', 'id' => 'Penyimpanan & Fitur', 'weight' => 1],
            ],
            'upright-freezers' => [
                ['en' => 'Capacity & Dimensions', 'id' => 'Kapasitas & Dimensi', 'weight' => 1],
                ['en' => 'Cooling Performance', 'id' => 'Performa Pendinginan', 'weight' => 1],
                ['en' => 'Energy Efficiency', 'id' => 'Efisiensi Energi', 'weight' => 1],
                ['en' => 'Storage & Features', 'id' => 'Penyimpanan & Fitur', 'weight' => 1],
            ],
            'front-load-washing-machines' => [
                ['en' => 'Capacity & Dimensions', 'id' => 'Kapasitas & Dimensi', 'weight' => 1],
                ['en' => 'Washing Performance', 'id' => 'Performa Pencucian', 'weight' => 1],
                ['en' => 'Water & Energy Efficiency', 'id' => 'Efisiensi Air & Energi', 'weight' => 1],
                ['en' => 'Programs & Features', 'id' => 'Program & Fitur', 'weight' => 1],
            ],
            'top-load-washing-machines' => [
                ['en' => 'Capacity & Dimensions', 'id' => 'Kapasitas & Dimensi', 'weight' => 1],
                ['en' => 'Washing Performance', 'id' => 'Performa Pencucian', 'weight' => 1],
                ['en' => 'Water & Energy Efficiency', 'id' => 'Efisiensi Air & Energi', 'weight' => 1],
                ['en' => 'Programs & Features', 'id' => 'Program & Fitur', 'weight' => 1],
            ],

            // Automotive
            'car-wash-shampoos' => [
                ['en' => 'Product Details', 'id' => 'Detail Produk', 'weight' => 1],
                ['en' => 'Cleaning Performance', 'id' => 'Performa Pembersihan', 'weight' => 1],
                ['en' => 'Compatibility & Usage', 'id' => 'Kompatibilitas & Penggunaan', 'weight' => 1],
            ],
            'car-waxes' => [
                ['en' => 'Product Details', 'id' => 'Detail Produk', 'weight' => 1],
                ['en' => 'Cleaning Performance', 'id' => 'Performa Pembersihan', 'weight' => 1],
                ['en' => 'Compatibility & Usage', 'id' => 'Kompatibilitas & Penggunaan', 'weight' => 1],
            ],
            'car-polishes' => [
                ['en' => 'Product Details', 'id' => 'Detail Produk', 'weight' => 1],
                ['en' => 'Cleaning Performance', 'id' => 'Performa Pembersihan', 'weight' => 1],
                ['en' => 'Compatibility & Usage', 'id' => 'Kompatibilitas & Penggunaan', 'weight' => 1],
            ],
            'brake-pads' => [
                ['en' => 'Compatibility', 'id' => 'Kompatibilitas', 'weight' => 1],
                ['en' => 'Performance & Materials', 'id' => 'Performa & Material', 'weight' => 1],
                ['en' => 'Dimensions', 'id' => 'Dimensi', 'weight' => 1],
            ],
            'brake-rotors' => [
                ['en' => 'Compatibility', 'id' => 'Kompatibilitas', 'weight' => 1],
                ['en' => 'Performance & Materials', 'id' => 'Performa & Material', 'weight' => 1],
                ['en' => 'Dimensions', 'id' => 'Dimensi', 'weight' => 1],
            ],
            'head-units' => [
                ['en' => 'Audio Performance', 'id' => 'Performa Audio', 'weight' => 1],
                ['en' => 'Connectivity & Compatibility', 'id' => 'Konektivitas & Kompatibilitas', 'weight' => 1],
                ['en' => 'Display & Controls', 'id' => 'Layar & Kontrol', 'weight' => 1],
                ['en' => 'Features', 'id' => 'Fitur', 'weight' => 1],
            ],
            'car-speakers' => [
                ['en' => 'Audio Performance', 'id' => 'Performa Audio', 'weight' => 1],
                ['en' => 'Connectivity & Compatibility', 'id' => 'Konektivitas & Kompatibilitas', 'weight' => 1],
                ['en' => 'Display & Controls', 'id' => 'Layar & Kontrol', 'weight' => 1],
                ['en' => 'Features', 'id' => 'Fitur', 'weight' => 1],
            ],
            'dash-cams' => [
                ['en' => 'Recording & Navigation', 'id' => 'Perekaman & Navigasi', 'weight' => 1],
                ['en' => 'Display & Sensors', 'id' => 'Layar & Sensor', 'weight' => 1],
                ['en' => 'Storage & Connectivity', 'id' => 'Penyimpanan & Konektivitas', 'weight' => 1],
                ['en' => 'Safety & Features', 'id' => 'Keselamatan & Fitur', 'weight' => 1],
            ],
            'gps-navigators' => [
                ['en' => 'Recording & Navigation', 'id' => 'Perekaman & Navigasi', 'weight' => 1],
                ['en' => 'Display & Sensors', 'id' => 'Layar & Sensor', 'weight' => 1],
                ['en' => 'Storage & Connectivity', 'id' => 'Penyimpanan & Konektivitas', 'weight' => 1],
                ['en' => 'Safety & Features', 'id' => 'Keselamatan & Fitur', 'weight' => 1],
            ],
        ];

        $missingCategories = [];

        foreach ($groupsByCategory as $categorySlug => $groups) {
            $category = Category::where('slug', $categorySlug)->first();

            if (! $category) {
                $missingCategories[] = $categorySlug;
                continue;
            }

            foreach ($groups as $index => $group) {
                $name = [
                    'en' => $group['en'],
                    'id' => $group['id'],
                ];

                // Idempotent without requiring a unique index on a JSON column.
                $attributeGroup = AttributeGroup::query()
                    ->where('category_id', $category->id)
                    ->get()
                    ->first(function (AttributeGroup $existing) use ($group) {
                        $existingName = $existing->getTranslations('name');

                        return ($existingName['en'] ?? null) === $group['en'];
                    });

                if (! $attributeGroup) {
                    $attributeGroup = new AttributeGroup();
                    $attributeGroup->category_id = $category->id;
                    $attributeGroup->name = $name;
                } else {
                    $attributeGroup->name = $name;
                }

                $attributeGroup->label = $name;
                $attributeGroup->order = $index + 1;
                $attributeGroup->icon = $this->iconFor($group['en']);
                $attributeGroup->score_weight = $group['weight'] ?? 1;
                $attributeGroup->save();
            }
        }

        if ($missingCategories) {
            $this->command?->warn(
                'Kategori tidak ditemukan (slug harus cocok dengan CategorySeeder): '
                    . implode(', ', $missingCategories)
            );
        }
    }

    private function iconFor(string $name): string
    {
        return match ($name) {
            'Design', 'Design & Mobility', 'Design & Comfort', 'Design & Display',
            'Ergonomics & Design', 'Dimensions & Design' => 'smartphone',
            'Display', 'Display & Controls', 'Display & Sensors' => 'monitor',
            'Performance', 'Washing Performance', 'Cooling Performance', 'Audio Performance',
            'Cleaning Performance' => 'gauge',
            'Memory', 'Memory & Storage', 'Battery & Storage', 'Storage & Features' => 'database',
            'Cameras', 'Image Quality', 'Video & Image Quality', 'Recording & Navigation' => 'camera',
            'Battery', 'Design & Battery' => 'battery-charging',
            'Audio', 'Sound Quality' => 'volume-2',
            'Connectivity', 'Connectivity & Features', 'Connectivity & Ports',
            'Connectivity & Compatibility', 'Storage & Connectivity' => 'wifi',
            'Software', 'Software & Compatibility', 'Smart Features' => 'settings',
            'Processor', 'Core Specifications' => 'cpu',
            'Graphics' => 'gpu',
            'Noise Cancellation' => 'audio-lines',
            'Health & Fitness', 'Sensors & Features' => 'activity',
            'Capacity & Dimensions', 'Dimensions' => 'ruler',
            'Energy Efficiency', 'Water & Energy Efficiency', 'Power & Efficiency',
            'Power & Cooling' => 'zap',
            'Safety & Features', 'Compatibility', 'Compatibility & Usage' => 'shield-check',
            default => 'list',
        };
    }
}
