<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $taxonomy = [
            // =========================================================================
            // 1. ELECTRONICS & COMPUTERS
            // =========================================================================
            [
                'en' => 'Electronics & Computers',
                'id' => 'Elektronik & Komputer',
                'children' => [
                    [
                        'en' => 'Cell Phones & Accessories',
                        'id' => 'Ponsel & Aksesori',
                        'children' => [
                            ['en' => 'Smartphones', 'id' => 'Smartphone'],
                            ['en' => 'Feature Phones', 'id' => 'Ponsel Fitur'],
                            ['en' => 'Phone Cases', 'id' => 'Casing Ponsel'],
                            ['en' => 'Screen Protectors', 'id' => 'Pelindung Layar'],
                            ['en' => 'Wall Chargers', 'id' => 'Adaptor Charger'],
                            ['en' => 'Wireless Chargers', 'id' => 'Pengisi Daya Nirkabel'],
                            ['en' => 'Power Banks', 'id' => 'Power Bank'],
                            ['en' => 'Charging Cables', 'id' => 'Kabel Data & Charger'],
                            ['en' => 'Phone Mounts', 'id' => 'Dudukan Ponsel'],
                            ['en' => 'Phone Gimbals', 'id' => 'Gimbal Ponsel'],
                        ],
                    ],
                    [
                        'en' => 'Laptops & Computers',
                        'id' => 'Laptop & Komputer',
                        'children' => [
                            ['en' => 'Ultrabooks', 'id' => 'Ultrabook'],
                            ['en' => 'Gaming Laptops', 'id' => 'Laptop Gaming'],
                            ['en' => 'Chromebooks', 'id' => 'Chromebook'],
                            ['en' => '2-in-1 Laptops', 'id' => 'Laptop 2-in-1'],
                            ['en' => 'Tablets', 'id' => 'Tablet'],
                            ['en' => 'E-Readers', 'id' => 'E-Reader'],
                            ['en' => 'Desktop Towers', 'id' => 'PC Desktop Tower'],
                            ['en' => 'All-in-One PCs', 'id' => 'PC All-in-One'],
                            ['en' => 'Mini PCs', 'id' => 'Mini PC'],
                            ['en' => 'Monitors', 'id' => 'Monitor'],
                        ],
                    ],
                    [
                        'en' => 'Computer Components & Peripherals',
                        'id' => 'Komponen & Periferal Komputer',
                        'children' => [
                            ['en' => 'Processors (CPU)', 'id' => 'Prosesor (CPU)'],
                            ['en' => 'Graphics Cards (GPU)', 'id' => 'Kartu Grafis (GPU)'],
                            ['en' => 'Motherboards', 'id' => 'Motherboard'],
                            ['en' => 'RAM Modules', 'id' => 'RAM'],
                            ['en' => 'Internal SSDs', 'id' => 'SSD Internal'],
                            ['en' => 'Internal Hard Drives', 'id' => 'Hard Disk Internal'],
                            ['en' => 'External SSDs', 'id' => 'SSD Eksternal'],
                            ['en' => 'External Hard Drives', 'id' => 'Hard Disk Eksternal'],
                            ['en' => 'Power Supplies (PSU)', 'id' => 'Power Supply (PSU)'],
                            ['en' => 'PC Cases', 'id' => 'Casing PC'],
                            ['en' => 'CPU Coolers', 'id' => 'Pendingin CPU'],
                            ['en' => 'Keyboards', 'id' => 'Keyboard'],
                            ['en' => 'Mice', 'id' => 'Mouse'],
                            ['en' => 'Webcams', 'id' => 'Webcam'],
                            ['en' => 'USB Hubs', 'id' => 'USB Hub'],
                            ['en' => 'Printers', 'id' => 'Printer'],
                            ['en' => 'Scanners', 'id' => 'Scanner'],
                        ],
                    ],
                    [
                        'en' => 'Networking',
                        'id' => 'Jaringan',
                        'children' => [
                            ['en' => 'Wi-Fi Routers', 'id' => 'Router Wi-Fi'],
                            ['en' => 'Mesh Wi-Fi Systems', 'id' => 'Sistem Mesh Wi-Fi'],
                            ['en' => 'Network Switches', 'id' => 'Switch Jaringan'],
                            ['en' => 'Wi-Fi Extenders', 'id' => 'Penguat Sinyal Wi-Fi'],
                            ['en' => 'Modems', 'id' => 'Modem'],
                            ['en' => 'Access Points', 'id' => 'Access Point'],
                        ],
                    ],
                    [
                        'en' => 'Audio',
                        'id' => 'Audio',
                        'children' => [
                            ['en' => 'Over-Ear Headphones', 'id' => 'Headphone Over-Ear'],
                            ['en' => 'On-Ear Headphones', 'id' => 'Headphone On-Ear'],
                            ['en' => 'In-Ear Monitors (IEM)', 'id' => 'In-Ear Monitor (IEM)'],
                            ['en' => 'True Wireless Earbuds (TWS)', 'id' => 'Earbuds TWS'],
                            ['en' => 'Bluetooth Speakers', 'id' => 'Speaker Bluetooth'],
                            ['en' => 'Soundbars', 'id' => 'Soundbar'],
                            ['en' => 'Subwoofers', 'id' => 'Subwoofer'],
                            ['en' => 'Bookshelf Speakers', 'id' => 'Speaker Bookshelf'],
                            ['en' => 'Microphones', 'id' => 'Mikrofon'],
                            ['en' => 'Audio Interfaces', 'id' => 'Audio Interface'],
                            ['en' => 'Turntables', 'id' => 'Pemutar Piringan Hitam'],
                        ],
                    ],
                    [
                        'en' => 'TV & Video',
                        'id' => 'TV & Video',
                        'children' => [
                            ['en' => 'OLED TVs', 'id' => 'TV OLED'],
                            ['en' => 'QLED TVs', 'id' => 'TV QLED'],
                            ['en' => 'LED TVs', 'id' => 'TV LED'],
                            ['en' => 'Mini-LED TVs', 'id' => 'TV Mini-LED'],
                            ['en' => 'Projectors', 'id' => 'Proyektor'],
                            ['en' => 'Streaming Sticks', 'id' => 'Streaming Stick'],
                            ['en' => 'TV Boxes', 'id' => 'TV Box'],
                            ['en' => 'TV Wall Mounts', 'id' => 'Braket TV Dinding'],
                        ],
                    ],
                    [
                        'en' => 'Cameras & Drones',
                        'id' => 'Kamera & Drone',
                        'children' => [
                            ['en' => 'Mirrorless Cameras', 'id' => 'Kamera Mirrorless'],
                            ['en' => 'DSLR Cameras', 'id' => 'Kamera DSLR'],
                            ['en' => 'Compact Cameras', 'id' => 'Kamera Kompak'],
                            ['en' => 'Action Cameras', 'id' => 'Kamera Aksi'],
                            ['en' => 'Camcorders', 'id' => 'Camcorder'],
                            ['en' => 'Instant Cameras', 'id' => 'Kamera Instan'],
                            ['en' => 'Camera Lenses', 'id' => 'Lensa Kamera'],
                            ['en' => 'Tripods', 'id' => 'Tripod'],
                            ['en' => 'Camera Gimbals', 'id' => 'Gimbal Kamera'],
                            ['en' => 'Camera Flashes', 'id' => 'Flash Kamera'],
                            ['en' => 'Drones', 'id' => 'Drone'],
                        ],
                    ],
                    [
                        'en' => 'Wearables',
                        'id' => 'Perangkat Wearable',
                        'children' => [
                            ['en' => 'Smartwatches', 'id' => 'Smartwatch'],
                            ['en' => 'Fitness Trackers', 'id' => 'Pelacak Kebugaran'],
                            ['en' => 'Smart Rings', 'id' => 'Cincin Pintar'],
                            ['en' => 'VR Headsets', 'id' => 'Headset VR'],
                            ['en' => 'Smart Glasses', 'id' => 'Kacamata Pintar'],
                        ],
                    ],
                ],
            ],

            // =========================================================================
            // 2. FURNITURE
            // =========================================================================
            [
                'en' => 'Furniture',
                'id' => 'Furnitur',
                'children' => [
                    [
                        'en' => 'Sofas & Lounge Seating',
                        'id' => 'Sofa & Tempat Duduk Santai',
                        'children' => [
                            ['en' => '1-Seater Sofas', 'id' => 'Sofa 1 Dudukan'],
                            ['en' => '2-Seater Sofas', 'id' => 'Sofa 2 Dudukan'],
                            ['en' => '3-Seater Sofas', 'id' => 'Sofa 3 Dudukan'],
                            ['en' => 'L-Shape Sectional Sofas', 'id' => 'Sofa Sudut L'],
                            ['en' => 'U-Shape Sectional Sofas', 'id' => 'Sofa Bentuk U'],
                            ['en' => 'Sofa Beds', 'id' => 'Sofa Bed'],
                            ['en' => 'Recliner Sofas', 'id' => 'Sofa Recliner'],
                            ['en' => 'Modular Sofas', 'id' => 'Sofa Modular'],
                            ['en' => 'Chesterfield Sofas', 'id' => 'Sofa Chesterfield'],
                            ['en' => 'Chaise Lounges', 'id' => 'Chaise Lounge'],
                            ['en' => 'Armchairs', 'id' => 'Armchair'],
                            ['en' => 'Bean Bags', 'id' => 'Bean Bag'],
                        ],
                    ],
                    [
                        'en' => 'Chairs & Stools',
                        'id' => 'Kursi & Bangku',
                        'children' => [
                            ['en' => 'Dining Chairs', 'id' => 'Kursi Makan'],
                            ['en' => 'Ergonomic Office Chairs', 'id' => 'Kursi Kerja Ergonomis'],
                            ['en' => 'Executive Chairs', 'id' => 'Kursi Direktur'],
                            ['en' => 'Gaming Chairs', 'id' => 'Kursi Gaming'],
                            ['en' => 'Bar Stools', 'id' => 'Kursi Bar'],
                            ['en' => 'Counter Stools', 'id' => 'Kursi Counter'],
                            ['en' => 'Rocking Chairs', 'id' => 'Kursi Goyang'],
                            ['en' => 'Folding Chairs', 'id' => 'Kursi Lipat'],
                            ['en' => 'Vanity Stools', 'id' => 'Bangku Meja Rias'],
                            ['en' => 'Benches', 'id' => 'Bangku Panjang'],
                            ['en' => 'Storage Benches', 'id' => 'Bangku Penyimpanan'],
                            ['en' => 'Ottomans', 'id' => 'Ottoman'],
                            ['en' => 'Poufs', 'id' => 'Pouf'],
                        ],
                    ],
                    [
                        'en' => 'Tables & Desks',
                        'id' => 'Meja',
                        'children' => [
                            ['en' => 'Dining Tables', 'id' => 'Meja Makan'],
                            ['en' => 'Extendable Dining Tables', 'id' => 'Meja Makan Ekstensi'],
                            ['en' => 'Coffee Tables', 'id' => 'Meja Kopi'],
                            ['en' => 'Side Tables', 'id' => 'Meja Samping'],
                            ['en' => 'Console Tables', 'id' => 'Meja Konsol'],
                            ['en' => 'Nightstands', 'id' => 'Nakas'],
                            ['en' => 'Writing Desks', 'id' => 'Meja Tulis'],
                            ['en' => 'Computer Desks', 'id' => 'Meja Komputer'],
                            ['en' => 'Study Desks', 'id' => 'Meja Belajar'],
                            ['en' => 'L-Shaped Desks', 'id' => 'Meja Sudut L'],
                            ['en' => 'Standing Desks', 'id' => 'Meja Berdiri'],
                            ['en' => 'Vanity Tables', 'id' => 'Meja Rias'],
                            ['en' => 'Nesting Tables', 'id' => 'Meja Susun'],
                            ['en' => 'Wall-Mounted Folding Tables', 'id' => 'Meja Lipat Dinding'],
                            ['en' => 'Bar Tables', 'id' => 'Meja Bar'],
                        ],
                    ],
                    [
                        'en' => 'Beds & Frames',
                        'id' => 'Tempat Tidur & Rangka',
                        'children' => [
                            ['en' => 'Platform Beds', 'id' => 'Dipan Platform'],
                            ['en' => 'Storage Beds', 'id' => 'Ranjang Penyimpanan'],
                            ['en' => 'Bunk Beds', 'id' => 'Ranjang Tingkat'],
                            ['en' => 'Loft Beds', 'id' => 'Ranjang Loteng'],
                            ['en' => 'Trundle Beds', 'id' => 'Ranjang Sorong'],
                            ['en' => 'Daybeds', 'id' => 'Daybed'],
                            ['en' => 'Canopy Beds', 'id' => 'Ranjang Kanopi'],
                            ['en' => 'Murphy Beds', 'id' => 'Ranjang Lipat Dinding'],
                            ['en' => 'Baby Cribs', 'id' => 'Boks Bayi'],
                            ['en' => 'Mattresses', 'id' => 'Kasur'],
                        ],
                    ],
                    [
                        'en' => 'Storage & Cabinets',
                        'id' => 'Lemari, Rak & Penyimpanan',
                        'children' => [
                            ['en' => 'Hinged Wardrobes', 'id' => 'Lemari Pakaian Pintu Ayun'],
                            ['en' => 'Sliding Wardrobes', 'id' => 'Lemari Pakaian Pintu Geser'],
                            ['en' => 'Chest of Drawers', 'id' => 'Lemari Laci Tinggi'],
                            ['en' => 'Dressers', 'id' => 'Lemari Laci Rendah'],
                            ['en' => 'Bookcases', 'id' => 'Rak Buku'],
                            ['en' => 'Floating Shelves', 'id' => 'Ambalan Dinding'],
                            ['en' => 'Cube Organizers', 'id' => 'Rak Kubus'],
                            ['en' => 'TV Stands', 'id' => 'Meja TV'],
                            ['en' => 'Wall-Mounted TV Units', 'id' => 'Kabinet TV Gantung'],
                            ['en' => 'Sideboards', 'id' => 'Bufet'],
                            ['en' => 'Display Cabinets', 'id' => 'Lemari Pajangan'],
                            ['en' => 'Shoe Racks', 'id' => 'Rak Sepatu Terbuka'],
                            ['en' => 'Shoe Cabinets', 'id' => 'Kabinet Sepatu Tertutup'],
                            ['en' => 'Kitchen Base Cabinets', 'id' => 'Kabinet Dapur Bawah'],
                            ['en' => 'Kitchen Wall Cabinets', 'id' => 'Kabinet Dapur Atas'],
                            ['en' => 'Kitchen Islands', 'id' => 'Kitchen Island'],
                            ['en' => 'Pantry Cabinets', 'id' => 'Lemari Pantry'],
                            ['en' => 'Filing Cabinets', 'id' => 'Lemari Arsip'],
                        ],
                    ],
                    [
                        'en' => 'Outdoor & Accent Furniture',
                        'id' => 'Furnitur Luar Ruangan & Pelengkap',
                        'children' => [
                            ['en' => 'Patio Dining Sets', 'id' => 'Set Meja Makan Teras'],
                            ['en' => 'Sun Loungers', 'id' => 'Kursi Santai Kolam'],
                            ['en' => 'Garden Swings', 'id' => 'Ayunan Taman'],
                            ['en' => 'Hammocks', 'id' => 'Tempat Tidur Gantung'],
                            ['en' => 'Patio Umbrellas', 'id' => 'Payung Taman'],
                            ['en' => 'Room Dividers', 'id' => 'Partisi Penyekat Ruang'],
                            ['en' => 'Standing Mirrors', 'id' => 'Cermin Berdiri'],
                            ['en' => 'Coat Racks', 'id' => 'Gantungan Mantel'],
                            ['en' => 'Bar Carts', 'id' => 'Troli Minuman'],
                            ['en' => 'Plant Stands', 'id' => 'Penyangga Tanaman'],
                        ],
                    ],
                ],
            ],

            // =========================================================================
            // 3. HOME APPLIANCES
            // =========================================================================
            [
                'en' => 'Home Appliances',
                'id' => 'Peralatan Rumah Tangga Elektronik',
                'children' => [
                    [
                        'en' => 'Cooling & Refrigerators',
                        'id' => 'Kulkas & Pendingin',
                        'children' => [
                            ['en' => 'Single Door Refrigerators', 'id' => 'Kulkas 1 Pintu'],
                            ['en' => 'Two Door Refrigerators', 'id' => 'Kulkas 2 Pintu'],
                            ['en' => 'Side-by-Side Refrigerators', 'id' => 'Kulkas Side-by-Side'],
                            ['en' => 'French Door Refrigerators', 'id' => 'Kulkas French Door'],
                            ['en' => 'Mini Fridges', 'id' => 'Kulkas Mini'],
                            ['en' => 'Chest Freezers', 'id' => 'Chest Freezer'],
                            ['en' => 'Upright Freezers', 'id' => 'Upright Freezer'],
                            ['en' => 'Wine Coolers', 'id' => 'Wine Cooler'],
                        ],
                    ],
                    [
                        'en' => 'Laundry Appliances',
                        'id' => 'Peralatan Cuci & Setrika',
                        'children' => [
                            ['en' => 'Front Load Washing Machines', 'id' => 'Mesin Cuci Bukaan Depan'],
                            ['en' => 'Top Load Washing Machines', 'id' => 'Mesin Cuci Bukaan Atas'],
                            ['en' => 'Twin Tub Washing Machines', 'id' => 'Mesin Cuci 2 Tabung'],
                            ['en' => 'Clothes Dryers', 'id' => 'Mesin Pengering Pakaian'],
                            ['en' => 'Washer Dryer Combos', 'id' => 'Mesin Cuci Pengering'],
                            ['en' => 'Dry Irons', 'id' => 'Setrika Kering'],
                            ['en' => 'Steam Irons', 'id' => 'Setrika Uap'],
                            ['en' => 'Garment Steamers', 'id' => 'Garment Steamer'],
                        ],
                    ],
                    [
                        'en' => 'Air Quality & Climate',
                        'id' => 'Pendingin & Kualitas Udara',
                        'children' => [
                            ['en' => 'Split Air Conditioners', 'id' => 'AC Split Wall'],
                            ['en' => 'Portable Air Conditioners', 'id' => 'AC Portabel'],
                            ['en' => 'Air Coolers', 'id' => 'Air Cooler'],
                            ['en' => 'Air Purifiers', 'id' => 'Air Purifier'],
                            ['en' => 'Humidifiers', 'id' => 'Humidifier'],
                            ['en' => 'Dehumidifiers', 'id' => 'Dehumidifier'],
                            ['en' => 'Standing Fans', 'id' => 'Kipas Angin Berdiri'],
                            ['en' => 'Wall Fans', 'id' => 'Kipas Angin Dinding'],
                            ['en' => 'Desk Fans', 'id' => 'Kipas Angin Meja'],
                            ['en' => 'Ceiling Fans', 'id' => 'Kipas Angin Plafon'],
                            ['en' => 'Water Heaters', 'id' => 'Pemanas Air'],
                            ['en' => 'Water Pumps', 'id' => 'Pompa Air'],
                        ],
                    ],
                    [
                        'en' => 'Small Kitchen Appliances',
                        'id' => 'Elektronik Dapur Kecil',
                        'children' => [
                            ['en' => 'Rice Cookers', 'id' => 'Rice Cooker'],
                            ['en' => 'Slow Cookers', 'id' => 'Slow Cooker'],
                            ['en' => 'Air Fryers', 'id' => 'Air Fryer'],
                            ['en' => 'Microwaves', 'id' => 'Microwave'],
                            ['en' => 'Electric Ovens', 'id' => 'Oven Listrik'],
                            ['en' => 'Toasters', 'id' => 'Pemanggang Roti'],
                            ['en' => 'Sandwich Makers', 'id' => 'Pembuat Sandwich'],
                            ['en' => 'Waffle Makers', 'id' => 'Pembuat Wafel'],
                            ['en' => 'Electric Grills', 'id' => 'Pemanggang Listrik'],
                            ['en' => 'Blenders', 'id' => 'Blender'],
                            ['en' => 'Hand Blenders', 'id' => 'Hand Blender'],
                            ['en' => 'Food Processors', 'id' => 'Food Processor'],
                            ['en' => 'Choppers', 'id' => 'Chopper'],
                            ['en' => 'Stand Mixers', 'id' => 'Stand Mixer'],
                            ['en' => 'Hand Mixers', 'id' => 'Hand Mixer'],
                            ['en' => 'Meat Grinders', 'id' => 'Penggiling Daging'],
                            ['en' => 'Electric Kettles', 'id' => 'Teko Listrik'],
                            ['en' => 'Water Dispensers', 'id' => 'Dispenser Air'],
                            ['en' => 'Coffee Makers', 'id' => 'Pembuat Kopi'],
                            ['en' => 'Espresso Machines', 'id' => 'Mesin Espresso'],
                            ['en' => 'Coffee Grinders', 'id' => 'Penggiling Kopi'],
                            ['en' => 'Slow Juicers', 'id' => 'Slow Juicer'],
                        ],
                    ],
                    [
                        'en' => 'Major Cooking & Dishwashers',
                        'id' => 'Kompor, Cooker Hood & Mesin Cuci Piring',
                        'children' => [
                            ['en' => 'Gas Stoves', 'id' => 'Kompor Gas'],
                            ['en' => 'Built-in Gas Hobs', 'id' => 'Kompor Tanam Gas'],
                            ['en' => 'Induction Cooktops', 'id' => 'Kompor Induksi'],
                            ['en' => 'Freestanding Ranges', 'id' => 'Kompor Freestanding'],
                            ['en' => 'Range Hoods', 'id' => 'Penghisap Asap Dapur'],
                            ['en' => 'Built-In Dishwashers', 'id' => 'Mesin Pencuci Piring Tanam'],
                            ['en' => 'Countertop Dishwashers', 'id' => 'Mesin Pencuci Piring Meja'],
                        ],
                    ],
                    [
                        'en' => 'Cleaning Appliances',
                        'id' => 'Elektronik Kebersihan',
                        'children' => [
                            ['en' => 'Corded Vacuum Cleaners', 'id' => 'Vacuum Cleaner Kabel'],
                            ['en' => 'Cordless Stick Vacuums', 'id' => 'Vacuum Cleaner Tanpa Kabel'],
                            ['en' => 'Robot Vacuum Cleaners', 'id' => 'Robot Vacuum'],
                            ['en' => 'Wet and Dry Vacuums', 'id' => 'Vacuum Basah & Kering'],
                            ['en' => 'Steam Mops', 'id' => 'Pel Uap'],
                            ['en' => 'Pressure Washers', 'id' => 'Mesin Semprot Bertekanan'],
                        ],
                    ],
                ],
            ],

            // =========================================================================
            // 4. KITCHEN, DINING & HOUSEHOLD
            // =========================================================================
            [
                'en' => 'Kitchen & Household',
                'id' => 'Dapur & Perlengkapan Rumah',
                'children' => [
                    [
                        'en' => 'Cookware & Bakeware',
                        'id' => 'Peralatan Masak & Panggang',
                        'children' => [
                            ['en' => 'Frying Pans', 'id' => 'Wajan Penggorengan'],
                            ['en' => 'Woks', 'id' => 'Wajan Kuali'],
                            ['en' => 'Grill Pans', 'id' => 'Wajan Pemanggang'],
                            ['en' => 'Saucepans', 'id' => 'Panci Saus'],
                            ['en' => 'Stock Pots', 'id' => 'Panci Kuah'],
                            ['en' => 'Pressure Cookers', 'id' => 'Panci Presto'],
                            ['en' => 'Steamers', 'id' => 'Panci Kukus'],
                            ['en' => 'Dutch Ovens', 'id' => 'Panci Dutch Oven'],
                            ['en' => 'Baking Pans', 'id' => 'Loyang Kue'],
                            ['en' => 'Chef Knives', 'id' => 'Pisau Koki'],
                            ['en' => 'Cutting Boards', 'id' => 'Talenan'],
                            ['en' => 'Kitchen Scales', 'id' => 'Timbangan Dapur'],
                        ],
                    ],
                    [
                        'en' => 'Tableware & Storage',
                        'id' => 'Peralatan Makan & Wadah',
                        'children' => [
                            ['en' => 'Dinner Plates', 'id' => 'Piring Makan'],
                            ['en' => 'Bowls', 'id' => 'Mangkuk'],
                            ['en' => 'Spoons', 'id' => 'Sendok'],
                            ['en' => 'Forks', 'id' => 'Garpu'],
                            ['en' => 'Chopsticks', 'id' => 'Sumpit'],
                            ['en' => 'Drinking Glasses', 'id' => 'Gelas Minum'],
                            ['en' => 'Mugs', 'id' => 'Mug'],
                            ['en' => 'Tumblers', 'id' => 'Tumbler'],
                            ['en' => 'Thermos Flasks', 'id' => 'Termos'],
                            ['en' => 'Food Storage Containers', 'id' => 'Toples & Wadah Makanan'],
                            ['en' => 'Lunch Boxes', 'id' => 'Kotak Makan'],
                            ['en' => 'Spice Racks', 'id' => 'Rak Bumbu'],
                            ['en' => 'Rice Dispensers', 'id' => 'Tempat Beras'],
                            ['en' => 'Dish Drying Racks', 'id' => 'Rak Pengering Piring'],
                        ],
                    ],
                    [
                        'en' => 'Manual Cleaning & Laundry',
                        'id' => 'Alat Kebersihan & Jemuran',
                        'children' => [
                            ['en' => 'Brooms', 'id' => 'Sapu'],
                            ['en' => 'Dustpans', 'id' => 'Pengki'],
                            ['en' => 'Spin Mops', 'id' => 'Alat Pel Putar'],
                            ['en' => 'Flat Mops', 'id' => 'Alat Pel Datar'],
                            ['en' => 'Trash Cans', 'id' => 'Tempat Sampah'],
                            ['en' => 'Ironing Boards', 'id' => 'Meja Setrika'],
                            ['en' => 'Drying Racks', 'id' => 'Jemuran Lipat'],
                            ['en' => 'Laundry Baskets', 'id' => 'Keranjang Cucian'],
                            ['en' => 'Clothes Hangers', 'id' => 'Gantungan Baju'],
                        ],
                    ],
                    [
                        'en' => 'Bedding & Bath Textiles',
                        'id' => 'Tekstil Tidur & Kamar Mandi',
                        'children' => [
                            ['en' => 'Bed Sheets', 'id' => 'Seprai'],
                            ['en' => 'Pillows', 'id' => 'Bantal'],
                            ['en' => 'Bolsters', 'id' => 'Guling'],
                            ['en' => 'Blankets', 'id' => 'Selimut'],
                            ['en' => 'Duvet Covers', 'id' => 'Sarung Duvet'],
                            ['en' => 'Mattress Toppers', 'id' => 'Mattress Topper'],
                            ['en' => 'Bath Towels', 'id' => 'Handuk Mandi'],
                            ['en' => 'Bath Mats', 'id' => 'Keset Kamar Mandi'],
                            ['en' => 'Shower Curtains', 'id' => 'Tirai Kamar Mandi'],
                        ],
                    ],
                    [
                        'en' => 'Home Decor & Lighting',
                        'id' => 'Dekorasi & Pencahayaan',
                        'children' => [
                            ['en' => 'LED Bulbs', 'id' => 'Lampu Bohlam LED'],
                            ['en' => 'Desk Lamps', 'id' => 'Lampu Meja'],
                            ['en' => 'Floor Lamps', 'id' => 'Lampu Lantai'],
                            ['en' => 'Pendant Lights', 'id' => 'Lampu Gantung'],
                            ['en' => 'Area Rugs', 'id' => 'Karpet'],
                            ['en' => 'Curtains', 'id' => 'Gorden'],
                            ['en' => 'Wall Clocks', 'id' => 'Jam Dinding'],
                            ['en' => 'Scented Candles', 'id' => 'Lilin Aromaterapi'],
                            ['en' => 'Vases', 'id' => 'Vas Bunga'],
                            ['en' => 'Picture Frames', 'id' => 'Bingkai Foto'],
                        ],
                    ],
                ],
            ],
            // =========================================================================
            // 5. BEAUTY & PERSONAL CARE
            // =========================================================================
            [
                'en' => 'Beauty & Personal Care',
                'id' => 'Kecantikan & Perawatan Diri',
                'children' => [
                    [
                        'en' => 'Makeup',
                        'id' => 'Riasan',
                        'children' => [
                            [
                                'en' => 'Face',
                                'id' => 'Wajah',
                                'children' => [
                                    ['en' => 'Face Primers', 'id' => 'Primer Wajah'],
                                    ['en' => 'Liquid Foundations', 'id' => 'Foundation Cair'],
                                    ['en' => 'Powder Foundations', 'id' => 'Foundation Bedak'],
                                    ['en' => 'Cushion Foundations', 'id' => 'Cushion Foundation'],
                                    ['en' => 'Skin Tints', 'id' => 'Skin Tint'],
                                    ['en' => 'BB Creams', 'id' => 'Krim BB'],
                                    ['en' => 'CC Creams', 'id' => 'Krim CC'],
                                    ['en' => 'Concealers', 'id' => 'Concealer'],
                                    ['en' => 'Color Correctors', 'id' => 'Color Corrector'],
                                    ['en' => 'Loose Setting Powders', 'id' => 'Bedak Tabur Pengunci'],
                                    ['en' => 'Pressed Setting Powders', 'id' => 'Bedak Padat Pengunci'],
                                    ['en' => 'Setting Sprays', 'id' => 'Semprotan Pengunci Riasan'],
                                    ['en' => 'Powder Blushes', 'id' => 'Blush Bubuk'],
                                    ['en' => 'Cream Blushes', 'id' => 'Blush Krim'],
                                    ['en' => 'Liquid Blushes', 'id' => 'Blush Cair'],
                                    ['en' => 'Bronzers', 'id' => 'Bronzer'],
                                    ['en' => 'Contour Products', 'id' => 'Produk Kontur'],
                                    ['en' => 'Highlighters', 'id' => 'Highlighter'],
                                    ['en' => 'Face Palettes', 'id' => 'Palet Wajah'],
                                ],
                            ],
                            [
                                'en' => 'Eyes',
                                'id' => 'Mata',
                                'children' => [
                                    ['en' => 'Eyeshadow Palettes', 'id' => 'Palet Eyeshadow'],
                                    ['en' => 'Single Eyeshadows', 'id' => 'Eyeshadow Satuan'],
                                    ['en' => 'Liquid Eyeshadows', 'id' => 'Eyeshadow Cair'],
                                    ['en' => 'Eyeshadow Primers', 'id' => 'Primer Mata'],
                                    ['en' => 'Liquid Eyeliners', 'id' => 'Eyeliner Cair'],
                                    ['en' => 'Pencil Eyeliners', 'id' => 'Eyeliner Pensil'],
                                    ['en' => 'Gel Eyeliners', 'id' => 'Eyeliner Gel'],
                                    ['en' => 'Mascaras', 'id' => 'Maskara'],
                                    ['en' => 'Tubing Mascaras', 'id' => 'Tubing Mascara'],
                                    ['en' => 'Eyebrow Pencils', 'id' => 'Pensil Alis'],
                                    ['en' => 'Eyebrow Gels', 'id' => 'Gel Alis'],
                                    ['en' => 'Eyebrow Pomades', 'id' => 'Pomade Alis'],
                                    ['en' => 'False Eyelashes', 'id' => 'Bulu Mata Palsu'],
                                    ['en' => 'Eyelash Glues', 'id' => 'Lem Bulu Mata'],
                                ],
                            ],
                            [
                                'en' => 'Lips',
                                'id' => 'Bibir',
                                'children' => [
                                    ['en' => 'Lipsticks', 'id' => 'Lipstik'],
                                    ['en' => 'Liquid Lipsticks', 'id' => 'Lipstik Cair'],
                                    ['en' => 'Lip Tints', 'id' => 'Lip Tint'],
                                    ['en' => 'Lip Glosses', 'id' => 'Lip Gloss'],
                                    ['en' => 'Lip Oils', 'id' => 'Minyak Bibir'],
                                    ['en' => 'Lip Liners', 'id' => 'Pensil Bibir'],
                                    ['en' => 'Lip Plumpers', 'id' => 'Lip Plumper'],
                                    ['en' => 'Lip Stains', 'id' => 'Lip Stain'],
                                ],
                            ],
                            [
                                'en' => 'Nails',
                                'id' => 'Kuku',
                                'children' => [
                                    ['en' => 'Nail Polishes', 'id' => 'Cat Kuku'],
                                    ['en' => 'Base Coats', 'id' => 'Base Coat Kuku'],
                                    ['en' => 'Top Coats', 'id' => 'Top Coat Kuku'],
                                    ['en' => 'Nail Polish Removers', 'id' => 'Pembersih Cat Kuku'],
                                    ['en' => 'Press-On Nails', 'id' => 'Kuku Palsu Tempel'],
                                ],
                            ],
                            [
                                'en' => 'Makeup Removers',
                                'id' => 'Pembersih Riasan',
                                'children' => [
                                    ['en' => 'Micellar Waters', 'id' => 'Micellar Water'],
                                    ['en' => 'Cleansing Oils', 'id' => 'Minyak Pembersih'],
                                    ['en' => 'Cleansing Balms', 'id' => 'Balsem Pembersih'],
                                    ['en' => 'Makeup Removing Wipes', 'id' => 'Tisu Pembersih Riasan'],
                                    ['en' => 'Eye Makeup Removers', 'id' => 'Pembersih Riasan Mata'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'en' => 'Skincare',
                        'id' => 'Perawatan Kulit',
                        'children' => [
                            [
                                'en' => 'Cleansers',
                                'id' => 'Pembersih Wajah',
                                'children' => [
                                    ['en' => 'Gel Cleansers', 'id' => 'Pembersih Wajah Gel'],
                                    ['en' => 'Foaming Cleansers', 'id' => 'Pembersih Wajah Busa'],
                                    ['en' => 'Cream Cleansers', 'id' => 'Pembersih Wajah Krim'],
                                    ['en' => 'Cleansing Powders', 'id' => 'Bubuk Pembersih Wajah'],
                                ],
                            ],
                            [
                                'en' => 'Exfoliators',
                                'id' => 'Eksfoliator',
                                'children' => [
                                    ['en' => 'Face Scrubs', 'id' => 'Scrub Wajah'],
                                    ['en' => 'Exfoliating Toners', 'id' => 'Toner Eksfoliasi'],
                                    ['en' => 'Exfoliating Pads', 'id' => 'Kapas Eksfoliasi'],
                                    ['en' => 'Peeling Solutions', 'id' => 'Cairan Peeling'],
                                ],
                            ],
                            [
                                'en' => 'Toners & Essences',
                                'id' => 'Toner & Esens',
                                'children' => [
                                    ['en' => 'Hydrating Toners', 'id' => 'Toner Hidrasi'],
                                    ['en' => 'Soothing Toners', 'id' => 'Toner Penenang'],
                                    ['en' => 'Essences', 'id' => 'Esens Wajah'],
                                    ['en' => 'Face Mists', 'id' => 'Face Mist'],
                                ],
                            ],
                            [
                                'en' => 'Treatments & Serums',
                                'id' => 'Perawatan & Serum',
                                'children' => [
                                    ['en' => 'Face Serums', 'id' => 'Serum Wajah'],
                                    ['en' => 'Ampoules', 'id' => 'Ampul Wajah'],
                                    ['en' => 'Boosters', 'id' => 'Booster Wajah'],
                                    ['en' => 'Acne Spot Treatments', 'id' => 'Obat Totol Jerawat'],
                                    ['en' => 'Pore Strips', 'id' => 'Plester Pori'],
                                ],
                            ],
                            [
                                'en' => 'Moisturizers',
                                'id' => 'Pelembap',
                                'children' => [
                                    ['en' => 'Day Creams', 'id' => 'Krim Siang'],
                                    ['en' => 'Night Creams', 'id' => 'Krim Malam'],
                                    ['en' => 'Gel Moisturizers', 'id' => 'Pelembap Gel'],
                                    ['en' => 'Emulsions', 'id' => 'Emulsi Wajah'],
                                    ['en' => 'Facial Oils', 'id' => 'Minyak Wajah'],
                                    ['en' => 'Neck Creams', 'id' => 'Krim Leher'],
                                ],
                            ],
                            [
                                'en' => 'Masks',
                                'id' => 'Masker Wajah',
                                'children' => [
                                    ['en' => 'Sheet Masks', 'id' => 'Sheet Mask'],
                                    ['en' => 'Clay Masks', 'id' => 'Masker Tanah Liat'],
                                    ['en' => 'Wash-Off Masks', 'id' => 'Masker Bilas'],
                                    ['en' => 'Sleeping Masks', 'id' => 'Masker Tidur'],
                                    ['en' => 'Hydrogel Masks', 'id' => 'Masker Hidrogel'],
                                ],
                            ],
                            [
                                'en' => 'Eye Care',
                                'id' => 'Perawatan Mata',
                                'children' => [
                                    ['en' => 'Eye Creams', 'id' => 'Krim Mata'],
                                    ['en' => 'Eye Serums', 'id' => 'Serum Mata'],
                                    ['en' => 'Eye Gels', 'id' => 'Gel Mata'],
                                    ['en' => 'Eye Patches', 'id' => 'Patch Mata'],
                                ],
                            ],
                            [
                                'en' => 'Lip Care',
                                'id' => 'Perawatan Bibir',
                                'children' => [
                                    ['en' => 'Lip Balms', 'id' => 'Lip Balm'],
                                    ['en' => 'Lip Masks', 'id' => 'Masker Bibir'],
                                    ['en' => 'Lip Scrubs', 'id' => 'Scrub Bibir'],
                                ],
                            ],
                            [
                                'en' => 'Sun Care',
                                'id' => 'Perlindungan Matahari',
                                'children' => [
                                    ['en' => 'Face Sunscreens', 'id' => 'Tabir Surya Wajah'],
                                    ['en' => 'Sun Sticks', 'id' => 'Sun Stick'],
                                    ['en' => 'Sun Sprays', 'id' => 'Semprotan Tabir Surya'],
                                    ['en' => 'Tinted Sunscreens', 'id' => 'Tabir Surya Berwarna'],
                                    ['en' => 'After Sun Lotions', 'id' => 'Losion Setelah Berjemur'],
                                    ['en' => 'Self Tanners', 'id' => 'Produk Penggelap Kulit Mandiri'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'en' => 'Tools & Brushes',
                        'id' => 'Alat & Kuas',
                        'children' => [
                            [
                                'en' => 'Brushes',
                                'id' => 'Kuas',
                                'children' => [
                                    ['en' => 'Foundation Brushes', 'id' => 'Kuas Foundation'],
                                    ['en' => 'Powder Brushes', 'id' => 'Kuas Bedak'],
                                    ['en' => 'Blush Brushes', 'id' => 'Kuas Blush'],
                                    ['en' => 'Eyeshadow Brushes', 'id' => 'Kuas Eyeshadow'],
                                    ['en' => 'Eyeliner Brushes', 'id' => 'Kuas Eyeliner'],
                                    ['en' => 'Lip Brushes', 'id' => 'Kuas Bibir'],
                                    ['en' => 'Brush Sets', 'id' => 'Set Kuas'],
                                ],
                            ],
                            [
                                'en' => 'Sponges & Applicators',
                                'id' => 'Spons & Aplikator',
                                'children' => [
                                    ['en' => 'Makeup Sponges', 'id' => 'Spons Riasan'],
                                    ['en' => 'Powder Puffs', 'id' => 'Powder Puff'],
                                    ['en' => 'Silicone Applicators', 'id' => 'Aplikator Silikon'],
                                ],
                            ],
                            [
                                'en' => 'Accessories',
                                'id' => 'Aksesori',
                                'children' => [
                                    ['en' => 'Eyelash Curlers', 'id' => 'Penjepit Bulu Mata'],
                                    ['en' => 'Tweezers', 'id' => 'Pinset'],
                                    ['en' => 'Pencil Sharpeners', 'id' => 'Rautan Pensil'],
                                    ['en' => 'Brush Cleaners', 'id' => 'Pembersih Kuas'],
                                    ['en' => 'Makeup Bags', 'id' => 'Tas Riasan'],
                                    ['en' => 'Makeup Organizers', 'id' => 'Organiser Riasan'],
                                    ['en' => 'Hand Mirrors', 'id' => 'Cermin Tangan'],
                                ],
                            ],
                            [
                                'en' => 'Beauty Devices',
                                'id' => 'Perangkat Kecantikan',
                                'children' => [
                                    ['en' => 'Facial Cleansing Brushes', 'id' => 'Sikat Pembersih Wajah Elektrik'],
                                    ['en' => 'LED Face Masks', 'id' => 'Masker LED Wajah'],
                                    ['en' => 'Microcurrent Devices', 'id' => 'Alat Mikroarus Wajah'],
                                    ['en' => 'Jade Rollers', 'id' => 'Roller Giok'],
                                    ['en' => 'Gua Sha Tools', 'id' => 'Alat Gua Sha'],
                                    ['en' => 'Dermarollers', 'id' => 'Dermaroller'],
                                ],
                            ],
                            [
                                'en' => 'Manicure & Pedicure Tools',
                                'id' => 'Alat Manikur & Pedikur',
                                'children' => [
                                    ['en' => 'Nail Clippers', 'id' => 'Gunting Kuku'],
                                    ['en' => 'Nail Files', 'id' => 'Kikir Kuku'],
                                    ['en' => 'Cuticle Pushers', 'id' => 'Pendorong Kutikula'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'en' => 'Hair',
                        'id' => 'Rambut',
                        'children' => [
                            [
                                'en' => 'Shampoo & Conditioner',
                                'id' => 'Sampo & Kondisioner',
                                'children' => [
                                    ['en' => 'Shampoos', 'id' => 'Sampo'],
                                    ['en' => 'Dry Shampoos', 'id' => 'Sampo Kering'],
                                    ['en' => 'Clarifying Shampoos', 'id' => 'Sampo Detoks Kulit Kepala'],
                                    ['en' => 'Conditioners', 'id' => 'Kondisioner'],
                                    ['en' => 'Leave-In Conditioners', 'id' => 'Kondisioner Tanpa Bilas'],
                                ],
                            ],
                            [
                                'en' => 'Hair Treatments',
                                'id' => 'Perawatan Rambut',
                                'children' => [
                                    ['en' => 'Hair Masks', 'id' => 'Masker Rambut'],
                                    ['en' => 'Hair Oils', 'id' => 'Minyak Rambut'],
                                    ['en' => 'Hair Serums', 'id' => 'Serum Rambut'],
                                    ['en' => 'Hair Tonics', 'id' => 'Tonik Rambut'],
                                    ['en' => 'Scalp Scrubs', 'id' => 'Scrub Kulit Kepala'],
                                    ['en' => 'Scalp Serums', 'id' => 'Serum Kulit Kepala'],
                                    ['en' => 'Hair Dyes', 'id' => 'Pewarna Rambut'],
                                ],
                            ],
                            [
                                'en' => 'Styling',
                                'id' => 'Penataan Rambut',
                                'children' => [
                                    ['en' => 'Hair Sprays', 'id' => 'Hair Spray'],
                                    ['en' => 'Hair Mousses', 'id' => 'Mousse Rambut'],
                                    ['en' => 'Hair Gels', 'id' => 'Gel Rambut'],
                                    ['en' => 'Hair Waxes', 'id' => 'Wax Rambut'],
                                    ['en' => 'Hair Pomades', 'id' => 'Pomade Rambut'],
                                    ['en' => 'Heat Protectants', 'id' => 'Pelindung Panas Rambut'],
                                ],
                            ],
                            [
                                'en' => 'Hair Tools',
                                'id' => 'Peralatan Rambut',
                                'children' => [
                                    ['en' => 'Hair Dryers', 'id' => 'Pengering Rambut'],
                                    ['en' => 'Hair Straighteners', 'id' => 'Pelurus Rambut'],
                                    ['en' => 'Curling Irons', 'id' => 'Pengeriting Rambut'],
                                    ['en' => 'Hot Air Brushes', 'id' => 'Sisir Pengering Panas'],
                                    ['en' => 'Hairbrushes', 'id' => 'Sikat Rambut'],
                                    ['en' => 'Combs', 'id' => 'Sisir'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'en' => 'Bath & Body',
                        'id' => 'Mandi & Tubuh',
                        'children' => [
                            [
                                'en' => 'Bath & Shower',
                                'id' => 'Mandi & Pancuran',
                                'children' => [
                                    ['en' => 'Body Washes', 'id' => 'Sabun Mandi Cair'],
                                    ['en' => 'Bar Soaps', 'id' => 'Sabun Batang'],
                                    ['en' => 'Shower Oils', 'id' => 'Minyak Mandi'],
                                    ['en' => 'Body Scrubs', 'id' => 'Scrub Tubuh'],
                                    ['en' => 'Bath Salts', 'id' => 'Garam Mandi'],
                                    ['en' => 'Bath Bombs', 'id' => 'Bath Bomb'],
                                ],
                            ],
                            [
                                'en' => 'Body Moisturizers',
                                'id' => 'Pelembap Tubuh',
                                'children' => [
                                    ['en' => 'Body Lotions', 'id' => 'Losion Tubuh'],
                                    ['en' => 'Body Butters', 'id' => 'Body Butter'],
                                    ['en' => 'Body Creams', 'id' => 'Krim Tubuh'],
                                    ['en' => 'Body Oils', 'id' => 'Minyak Tubuh'],
                                    ['en' => 'Body Serums', 'id' => 'Serum Tubuh'],
                                    ['en' => 'Hand Creams', 'id' => 'Krim Tangan'],
                                    ['en' => 'Foot Creams', 'id' => 'Krim Kaki'],
                                ],
                            ],
                            [
                                'en' => 'Personal Care & Grooming',
                                'id' => 'Perawatan Diri & Grooming',
                                'children' => [
                                    ['en' => 'Deodorants', 'id' => 'Deodoran'],
                                    ['en' => 'Antiperspirants', 'id' => 'Antiperspiran'],
                                    ['en' => 'Manual Toothbrushes', 'id' => 'Sikat Gigi Manual'],
                                    ['en' => 'Electric Toothbrushes', 'id' => 'Sikat Gigi Elektrik'],
                                    ['en' => 'Toothpastes', 'id' => 'Pasta Gigi'],
                                    ['en' => 'Mouthwashes', 'id' => 'Obat Kumur'],
                                    ['en' => 'Razors', 'id' => 'Pisau Cukur'],
                                    ['en' => 'Electric Trimmers', 'id' => 'Trimmer Elektrik'],
                                    ['en' => 'Shaving Creams', 'id' => 'Krim Cukur'],
                                    ['en' => 'Aftershaves', 'id' => 'Aftershave'],
                                    ['en' => 'Waxing Strips', 'id' => 'Waxing Strip'],
                                    ['en' => 'Depilatory Creams', 'id' => 'Krim Perontok Bulu'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'en' => 'Fragrance',
                        'id' => 'Wewangian',
                        'children' => [
                            [
                                'en' => 'Women',
                                'id' => 'Wanita',
                                'children' => [
                                    ['en' => 'Eau de Parfum', 'id' => 'Eau de Parfum'],
                                    ['en' => 'Eau de Toilette', 'id' => 'Eau de Toilette'],
                                    ['en' => 'Extrait de Parfum', 'id' => 'Extrait de Parfum'],
                                    ['en' => 'Body Mists', 'id' => 'Body Mist'],
                                    ['en' => 'Rollerball Perfumes', 'id' => 'Parfum Roll-On'],
                                    ['en' => 'Solid Perfumes', 'id' => 'Parfum Padat'],
                                ],
                            ],
                            [
                                'en' => 'Men',
                                'id' => 'Pria',
                                'children' => [
                                    ['en' => 'Colognes', 'id' => 'Kolonye'],
                                    ['en' => 'Eau de Toilette', 'id' => 'Eau de Toilette'],
                                    ['en' => 'Eau de Parfum', 'id' => 'Eau de Parfum'],
                                    ['en' => 'Aftershave Lotions', 'id' => 'Losion Aftershave'],
                                ],
                            ],
                            [
                                'en' => 'Hair & Body Fragrance',
                                'id' => 'Wewangian Rambut & Tubuh',
                                'children' => [
                                    ['en' => 'Hair Mists', 'id' => 'Hair Mist'],
                                    ['en' => 'Perfumed Body Oils', 'id' => 'Minyak Tubuh Beraroma'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'en' => 'Home',
                        'id' => 'Rumah',
                        'children' => [
                            [
                                'en' => 'Home Fragrance',
                                'id' => 'Pengharum Ruangan',
                                'children' => [
                                    ['en' => 'Scented Candles', 'id' => 'Lilin Aromaterapi'],
                                    ['en' => 'Reed Diffusers', 'id' => 'Reed Diffuser'],
                                    ['en' => 'Room Sprays', 'id' => 'Semprotan Ruangan'],
                                    ['en' => 'Incense Sticks', 'id' => 'Dupa Aromaterapi'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // =========================================================================
            // 6. HEALTH & HOUSEHOLD
            // =========================================================================
            [
                'en' => 'Health & Household',
                'id' => 'Kesehatan & Rumah Tangga',
                'children' => [
                    [
                        'en' => 'Vitamins & Dietary Supplements',
                        'id' => 'Vitamin & Suplemen Makanan',
                        'children' => [
                            [
                                'en' => 'Multivitamins',
                                'id' => 'Multivitamin',
                                'children' => [
                                    ['en' => 'Men\'s Multivitamins', 'id' => 'Multivitamin Pria'],
                                    ['en' => 'Women\'s Multivitamins', 'id' => 'Multivitamin Wanita'],
                                    ['en' => 'Prenatal Multivitamins', 'id' => 'Multivitamin Ibu Hamil'],
                                    ['en' => 'Senior Multivitamins', 'id' => 'Multivitamin Lansia'],
                                    ['en' => 'Children\'s Multivitamins', 'id' => 'Multivitamin Anak'],
                                ],
                            ],
                            [
                                'en' => 'Single Vitamins',
                                'id' => 'Vitamin Tunggal',
                                'children' => [
                                    ['en' => 'Vitamin A', 'id' => 'Vitamin A'],
                                    ['en' => 'Vitamin B Complex', 'id' => 'Vitamin B Kompleks'],
                                    ['en' => 'Vitamin C', 'id' => 'Vitamin C'],
                                    ['en' => 'Vitamin D', 'id' => 'Vitamin D'],
                                    ['en' => 'Vitamin E', 'id' => 'Vitamin E'],
                                    ['en' => 'Vitamin K', 'id' => 'Vitamin K'],
                                ],
                            ],
                            [
                                'en' => 'Minerals',
                                'id' => 'Mineral',
                                'children' => [
                                    ['en' => 'Calcium', 'id' => 'Kalsium'],
                                    ['en' => 'Iron', 'id' => 'Zat Besi'],
                                    ['en' => 'Magnesium', 'id' => 'Magnesium'],
                                    ['en' => 'Zinc', 'id' => 'Zinc'],
                                    ['en' => 'Potassium', 'id' => 'Kalium'],
                                ],
                            ],
                            [
                                'en' => 'Sports Nutrition',
                                'id' => 'Nutrisi Olahraga',
                                'children' => [
                                    ['en' => 'Whey Protein Powder', 'id' => 'Bubuk Protein Whey'],
                                    ['en' => 'Plant-Based Protein Powder', 'id' => 'Bubuk Protein Nabati'],
                                    ['en' => 'Protein Bars', 'id' => 'Protein Bar'],
                                    ['en' => 'Ready-to-Drink Protein Shakes', 'id' => 'Minuman Protein Siap Minum'],
                                    ['en' => 'Creatine', 'id' => 'Kreatin'],
                                    ['en' => 'Pre-Workout Supplements', 'id' => 'Suplemen Pra-Latihan'],
                                    ['en' => 'BCAA & Amino Acids', 'id' => 'BCAA & Asam Amino'],
                                    ['en' => 'Electrolyte Powders', 'id' => 'Bubuk Elektrolit'],
                                ],
                            ],
                            [
                                'en' => 'Specialty & Herbal Supplements',
                                'id' => 'Suplemen Khusus & Herbal',
                                'children' => [
                                    ['en' => 'Omega-3 & Fish Oil', 'id' => 'Omega-3 & Minyak Ikan'],
                                    ['en' => 'Probiotics', 'id' => 'Probiotik'],
                                    ['en' => 'Collagen Supplements', 'id' => 'Suplemen Kolagen'],
                                    ['en' => 'Fiber Supplements', 'id' => 'Suplemen Serat'],
                                    ['en' => 'Melatonin', 'id' => 'Melatonin'],
                                    ['en' => 'Turmeric & Curcumin', 'id' => 'Kunyit & Kurkumin'],
                                    ['en' => 'Elderberry', 'id' => 'Elderberry'],
                                    ['en' => 'Ashwagandha', 'id' => 'Ashwagandha'],
                                    ['en' => 'Ginseng', 'id' => 'Ginseng'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'en' => 'Medicines & Treatments',
                        'id' => 'Obat-obatan & Perawatan',
                        'children' => [
                            [
                                'en' => 'Pain & Fever Relief',
                                'id' => 'Pereda Nyeri & Demam',
                                'children' => [
                                    ['en' => 'Acetaminophen', 'id' => 'Parasetamol'],
                                    ['en' => 'Ibuprofen', 'id' => 'Ibuprofen'],
                                    ['en' => 'Aspirin', 'id' => 'Aspirin'],
                                    ['en' => 'Naproxen', 'id' => 'Naproksen'],
                                    ['en' => 'Topical Pain Patches', 'id' => 'Koyo Pereda Nyeri'],
                                    ['en' => 'Pain Relief Creams', 'id' => 'Krim Pereda Nyeri'],
                                    ['en' => 'Pain Relief Gels', 'id' => 'Gel Pereda Nyeri'],
                                    ['en' => 'Heating Pads', 'id' => 'Bantalan Pemanas'],
                                    ['en' => 'Cold Therapy Packs', 'id' => 'Kompres Dingin'],
                                ],
                            ],
                            [
                                'en' => 'Allergy & Sinus',
                                'id' => 'Alergi & Sinus',
                                'children' => [
                                    ['en' => 'Oral Antihistamines', 'id' => 'Antihistamin Oral'],
                                    ['en' => 'Nasal Sprays', 'id' => 'Semprotan Hidung'],
                                    ['en' => 'Nasal Strips', 'id' => 'Plester Hidung'],
                                    ['en' => 'Allergy Eye Drops', 'id' => 'Obat Tetes Mata Alergi'],
                                ],
                            ],
                            [
                                'en' => 'Cough, Cold & Flu',
                                'id' => 'Batuk, Pilek & Flu',
                                'children' => [
                                    ['en' => 'Cough Syrups', 'id' => 'Sirup Batuk'],
                                    ['en' => 'Throat Lozenges', 'id' => 'Permen Pelega Tenggorokan'],
                                    ['en' => 'Vapor Rubs', 'id' => 'Balsem Pelega Pernapasan'],
                                    ['en' => 'Decongestants', 'id' => 'Dekongestan'],
                                    ['en' => 'Cold Sore Treatments', 'id' => 'Obat Herpes Bibir'],
                                ],
                            ],
                            [
                                'en' => 'Digestive Health',
                                'id' => 'Kesehatan Pencernaan',
                                'children' => [
                                    ['en' => 'Antacids', 'id' => 'Antasida'],
                                    ['en' => 'Anti-Diarrheals', 'id' => 'Obat Diare'],
                                    ['en' => 'Laxatives', 'id' => 'Obat Pencahar'],
                                    ['en' => 'Gas Relief Drops', 'id' => 'Obat Pereda Gas'],
                                    ['en' => 'Motion Sickness Tablets', 'id' => 'Tablet Mabuk Perjalanan'],
                                ],
                            ],
                            [
                                'en' => 'Sleep & Stop Smoking',
                                'id' => 'Tidur & Berhenti Merokok',
                                'children' => [
                                    ['en' => 'OTC Sleep Aids', 'id' => 'Obat Tidur Bebas'],
                                    ['en' => 'Anti-Snoring Devices', 'id' => 'Alat Anti-Dengkur'],
                                    ['en' => 'Nicotine Patches', 'id' => 'Koyo Nikotin'],
                                    ['en' => 'Nicotine Gum', 'id' => 'Permen Karet Nikotin'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'en' => 'Eye Care',
                        'id' => 'Perawatan Mata',
                        'children' => [
                            ['en' => 'Artificial Tears', 'id' => 'Air Mata Buatan'],
                            ['en' => 'Redness Relief Eye Drops', 'id' => 'Obat Tetes Mata Merah'],
                            ['en' => 'Contact Lens Solutions', 'id' => 'Cairan Lensa Kontak'],
                            ['en' => 'Contact Lens Cases', 'id' => 'Tempat Lensa Kontak'],
                            ['en' => 'Reading Glasses', 'id' => 'Kacamata Baca'],
                            ['en' => 'Eye Masks & Compresses', 'id' => 'Kompres Mata'],
                        ],
                    ],
                    [
                        'en' => 'Ear Care',
                        'id' => 'Perawatan Telinga',
                        'children' => [
                            ['en' => 'Earwax Removal Drops', 'id' => 'Obat Tetes Pembersih Kotoran Telinga'],
                            ['en' => 'Ear Syringes & Bulb Kits', 'id' => 'Alat Irigasi Telinga'],
                            ['en' => 'Earplugs', 'id' => 'Penutup Telinga (Earplug)'],
                            ['en' => 'OTC Hearing Aids', 'id' => 'Alat Bantu Dengar Bebas'],
                            ['en' => 'Hearing Aid Batteries', 'id' => 'Baterai Alat Bantu Dengar'],
                        ],
                    ],
                    [
                        'en' => 'Foot Care',
                        'id' => 'Perawatan Kaki',
                        'children' => [
                            ['en' => 'Corn & Callus Removers', 'id' => 'Penghilang Mata Ikan & Kapalan'],
                            ['en' => 'Wart Removers', 'id' => 'Penghilang Kutil'],
                            ['en' => 'Nail Fungus Treatments', 'id' => 'Obat Jamur Kuku'],
                            ['en' => 'Foot Creams & Balms', 'id' => 'Krim Pelembap Kaki'],
                            ['en' => 'Foot Odor Sprays', 'id' => 'Semprotan Penghilang Bau Kaki'],
                            ['en' => 'Orthotic Insoles', 'id' => 'Sol Ortotik Sepatu'],
                            ['en' => 'Heel Cushions', 'id' => 'Bantalan Tumit'],
                            ['en' => 'Bunion Shields', 'id' => 'Pelindung Bunion'],
                        ],
                    ],
                    [
                        'en' => 'Oral Care',
                        'id' => 'Perawatan Mulut & Gigi',
                        'children' => [
                            ['en' => 'Toothpaste', 'id' => 'Pasta Gigi'],
                            ['en' => 'Manual Toothbrushes', 'id' => 'Sikat Gigi Manual'],
                            ['en' => 'Electric Toothbrushes', 'id' => 'Sikat Gigi Elektrik'],
                            ['en' => 'Replacement Brush Heads', 'id' => 'Kepala Sikat Gigi Pengganti'],
                            ['en' => 'Mouthwash', 'id' => 'Obat Kumur'],
                            ['en' => 'Dental Floss', 'id' => 'Benang Gigi'],
                            ['en' => 'Teeth Whitening Strips', 'id' => 'Strip Pemutih Gigi'],
                            ['en' => 'Denture Adhesives', 'id' => 'Perekat Gigi Palsu'],
                            ['en' => 'Denture Cleansers', 'id' => 'Pembersih Gigi Palsu'],
                            ['en' => 'Interdental Brushes', 'id' => 'Sikat Sela Gigi'],
                        ],
                    ],
                    [
                        'en' => 'Feminine Care',
                        'id' => 'Perawatan Kewanitaan',
                        'children' => [
                            ['en' => 'Sanitary Pads', 'id' => 'Pembalut Wanita'],
                            ['en' => 'Panty Liners', 'id' => 'Pantyliner'],
                            ['en' => 'Tampons', 'id' => 'Tampon'],
                            ['en' => 'Menstrual Cups', 'id' => 'Cangkir Menstruasi'],
                            ['en' => 'Period Underwear', 'id' => 'Celana Dalam Menstruasi'],
                            ['en' => 'Feminine Washes', 'id' => 'Pembersih Kewanitaan'],
                            ['en' => 'Feminine Wipes', 'id' => 'Tisu Basah Kewanitaan'],
                        ],
                    ],
                    [
                        'en' => 'Hand & Body Care',
                        'id' => 'Perawatan Tangan & Tubuh',
                        'children' => [
                            ['en' => 'Body Lotions', 'id' => 'Losion Tubuh'],
                            ['en' => 'Body Butters', 'id' => 'Body Butter'],
                            ['en' => 'Hand Creams', 'id' => 'Krim Tangan'],
                            ['en' => 'Body Washes', 'id' => 'Sabun Mandi Cair'],
                            ['en' => 'Bar Soaps', 'id' => 'Sabun Batang'],
                            ['en' => 'Hand Sanitizers', 'id' => 'Hand Sanitizer'],
                            ['en' => 'Deodorants', 'id' => 'Deodoran'],
                            ['en' => 'Antiperspirants', 'id' => 'Antiperspiran'],
                            ['en' => 'Lip Balms', 'id' => 'Lip Balm'],
                        ],
                    ],
                    [
                        'en' => 'Hair Care',
                        'id' => 'Perawatan Rambut',
                        'children' => [
                            ['en' => 'Shampoos', 'id' => 'Sampo'],
                            ['en' => 'Conditioners', 'id' => 'Kondisioner'],
                            ['en' => 'Hair Masks', 'id' => 'Masker Rambut'],
                            ['en' => 'Hair Oils & Serums', 'id' => 'Minyak & Serum Rambut'],
                            ['en' => 'Hair Loss Treatments', 'id' => 'Perawatan Rambut Rontok'],
                            ['en' => 'Anti-Dandruff Shampoos', 'id' => 'Sampo Anti-Ketombe'],
                            ['en' => 'Hair Styling Gels', 'id' => 'Gel Penata Rambut'],
                            ['en' => 'Hair Sprays', 'id' => 'Hair Spray'],
                        ],
                    ],
                    [
                        'en' => 'Sun Care',
                        'id' => 'Perlindungan Matahari',
                        'children' => [
                            ['en' => 'Sunscreen Lotions', 'id' => 'Losion Tabir Surya'],
                            ['en' => 'Sunscreen Sprays', 'id' => 'Semprotan Tabir Surya'],
                            ['en' => 'Mineral Sunscreens', 'id' => 'Tabir Surya Mineral'],
                            ['en' => 'After-Sun Gels', 'id' => 'Gel Setelah Berjemur'],
                            ['en' => 'SPF Lip Balms', 'id' => 'Lip Balm SPF'],
                        ],
                    ],
                    [
                        'en' => 'Baby & Child Care',
                        'id' => 'Perawatan Bayi & Anak',
                        'children' => [
                            ['en' => 'Disposable Diapers', 'id' => 'Popok Sekali Pakai'],
                            ['en' => 'Training Pants', 'id' => 'Celana Latihan Toilet'],
                            ['en' => 'Baby Wipes', 'id' => 'Tisu Basah Bayi'],
                            ['en' => 'Diaper Rash Creams', 'id' => 'Krim Ruam Popok'],
                            ['en' => 'Baby Shampoos', 'id' => 'Sampo Bayi'],
                            ['en' => 'Baby Lotions', 'id' => 'Losion Bayi'],
                            ['en' => 'Baby Powders', 'id' => 'Bedak Bayi'],
                            ['en' => 'Baby Bottles', 'id' => 'Botol Susu Bayi'],
                            ['en' => 'Pacifiers', 'id' => 'Empeng Bayi'],
                        ],
                    ],
                    [
                        'en' => 'First Aid & Wound Care',
                        'id' => 'P3K & Perawatan Luka',
                        'children' => [
                            ['en' => 'First Aid Kits', 'id' => 'Kotak P3K'],
                            ['en' => 'Adhesive Bandages', 'id' => 'Plester Luka'],
                            ['en' => 'Gauze Pads', 'id' => 'Kasa Steril'],
                            ['en' => 'Medical Tape', 'id' => 'Plester Medis'],
                            ['en' => 'Antiseptic Sprays', 'id' => 'Semprotan Antiseptik'],
                            ['en' => 'Antibiotic Ointments', 'id' => 'Salep Antibiotik'],
                            ['en' => 'Burn Care Gels', 'id' => 'Gel Luka Bakar'],
                            ['en' => 'Scar Treatments', 'id' => 'Perawatan Bekas Luka'],
                            ['en' => 'Antifungal Creams', 'id' => 'Krim Antijamur'],
                            ['en' => 'Lice Treatments', 'id' => 'Obat Kutu Rambut'],
                        ],
                    ],
                    [
                        'en' => 'Medical Supplies & Equipment',
                        'id' => 'Perlengkapan & Peralatan Medis',
                        'children' => [
                            [
                                'en' => 'Monitoring & Diagnostics',
                                'id' => 'Pemantauan & Diagnostik',
                                'children' => [
                                    ['en' => 'Blood Pressure Monitors', 'id' => 'Tensimeter'],
                                    ['en' => 'Digital Thermometers', 'id' => 'Termometer Digital'],
                                    ['en' => 'Pulse Oximeters', 'id' => 'Oksimeter'],
                                    ['en' => 'Blood Glucose Monitors', 'id' => 'Alat Cek Gula Darah'],
                                    ['en' => 'Glucose Test Strips', 'id' => 'Strip Tes Gula Darah'],
                                    ['en' => 'COVID-19 Rapid Tests', 'id' => 'Alat Tes COVID-19'],
                                    ['en' => 'Pregnancy Tests', 'id' => 'Alat Tes Kehamilan'],
                                    ['en' => 'Ovulation Tests', 'id' => 'Alat Tes Masa Subur'],
                                ],
                            ],
                            [
                                'en' => 'Mobility Aids',
                                'id' => 'Alat Bantu Mobilitas',
                                'children' => [
                                    ['en' => 'Wheelchairs', 'id' => 'Kursi Roda'],
                                    ['en' => 'Transport Chairs', 'id' => 'Kursi Transportasi Pasien'],
                                    ['en' => 'Walkers', 'id' => 'Walker'],
                                    ['en' => 'Rollators', 'id' => 'Rollator'],
                                    ['en' => 'Walking Canes', 'id' => 'Tongkat Jalan'],
                                    ['en' => 'Crutches', 'id' => 'Kruk'],
                                ],
                            ],
                            [
                                'en' => 'Supports & Braces',
                                'id' => 'Penyangga & Penopang',
                                'children' => [
                                    ['en' => 'Knee Braces', 'id' => 'Penyangga Lutut'],
                                    ['en' => 'Wrist Braces', 'id' => 'Penyangga Pergelangan Tangan'],
                                    ['en' => 'Ankle Braces', 'id' => 'Penyangga Pergelangan Kaki'],
                                    ['en' => 'Back Braces', 'id' => 'Penyangga Punggung'],
                                    ['en' => 'Kinesiology Tape', 'id' => 'Pita Kinesiologi'],
                                ],
                            ],
                            [
                                'en' => 'Incontinence & Bathroom Safety',
                                'id' => 'Inkontinensia & Keamanan Kamar Mandi',
                                'children' => [
                                    ['en' => 'Adult Diapers', 'id' => 'Popok Dewasa'],
                                    ['en' => 'Incontinence Underpads', 'id' => 'Perlak Medis'],
                                    ['en' => 'Shower Chairs', 'id' => 'Kursi Mandi Medis'],
                                    ['en' => 'Grab Bars', 'id' => 'Pegangan Dinding Kamar Mandi'],
                                    ['en' => 'Raised Toilet Seats', 'id' => 'Dudukan Toilet Tinggi'],
                                ],
                            ],
                            [
                                'en' => 'Pill Organizers & Respiratory',
                                'id' => 'Kotak Obat & Pernapasan',
                                'children' => [
                                    ['en' => 'Pill Organizers', 'id' => 'Kotak Obat Harian'],
                                    ['en' => 'Pill Cutters', 'id' => 'Pemotong Pil'],
                                    ['en' => 'Nebulizers', 'id' => 'Nebulizer'],
                                    ['en' => 'Humidifiers', 'id' => 'Humidifier'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'en' => 'Sexual Wellness',
                        'id' => 'Kesehatan Seksual',
                        'children' => [
                            ['en' => 'Condoms', 'id' => 'Kondom'],
                            ['en' => 'Personal Lubricants', 'id' => 'Pelumas Intim'],
                            ['en' => 'Emergency Contraceptives', 'id' => 'Kontrasepsi Darurat'],
                            ['en' => 'Intimate Washes', 'id' => 'Pembersih Area Intim'],
                            ['en' => 'Vibrators', 'id' => 'Vibrator'],
                        ],
                    ],
                    [
                        'en' => 'Household Essentials',
                        'id' => 'Kebutuhan Rumah Tangga',
                        'children' => [
                            [
                                'en' => 'Laundry Care',
                                'id' => 'Perawatan Pakaian',
                                'children' => [
                                    ['en' => 'Liquid Laundry Detergent', 'id' => 'Deterjen Cair'],
                                    ['en' => 'Powder Laundry Detergent', 'id' => 'Deterjen Bubuk'],
                                    ['en' => 'Laundry Pods', 'id' => 'Kapsul Deterjen'],
                                    ['en' => 'Fabric Softener', 'id' => 'Pelembut Pakaian'],
                                    ['en' => 'Dryer Sheets', 'id' => 'Lembar Pengering Pakaian'],
                                    ['en' => 'Stain Removers', 'id' => 'Penghilang Noda Pakaian'],
                                    ['en' => 'Bleach', 'id' => 'Pemutih Pakaian'],
                                ],
                            ],
                            [
                                'en' => 'Paper & Disposable Products',
                                'id' => 'Produk Kertas & Sekali Pakai',
                                'children' => [
                                    ['en' => 'Toilet Paper', 'id' => 'Tisu Toilet'],
                                    ['en' => 'Paper Towels', 'id' => 'Tisu Dapur'],
                                    ['en' => 'Facial Tissues', 'id' => 'Tisu Wajah'],
                                    ['en' => 'Wet Wipes', 'id' => 'Tisu Basah'],
                                    ['en' => 'Napkins', 'id' => 'Serbet Kertas'],
                                    ['en' => 'Trash Bags', 'id' => 'Kantong Sampah'],
                                ],
                            ],
                            [
                                'en' => 'Cleaning Supplies',
                                'id' => 'Perlengkapan Pembersih',
                                'children' => [
                                    ['en' => 'All-Purpose Cleaners', 'id' => 'Pembersih Serbaguna'],
                                    ['en' => 'Disinfectant Sprays', 'id' => 'Semprotan Disinfektan'],
                                    ['en' => 'Floor Cleaners', 'id' => 'Pembersih Lantai'],
                                    ['en' => 'Glass Cleaners', 'id' => 'Pembersih Kaca'],
                                    ['en' => 'Bathroom Cleaners', 'id' => 'Pembersih Kamar Mandi'],
                                    ['en' => 'Dish Soap', 'id' => 'Sabun Cuci Piring'],
                                    ['en' => 'Dishwasher Detergents', 'id' => 'Deterjen Mesin Cuci Piring'],
                                    ['en' => 'Cleaning Sponges', 'id' => 'Spons Cuci'],
                                    ['en' => 'Air Fresheners', 'id' => 'Pengharum Ruangan'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // =========================================================================
            // 7. GROCERY, GOURMET FOOD & BEVERAGES
            // =========================================================================
            [
                'en' => 'Grocery, Gourmet Food & Beverage',
                'id' => 'Bahan Makanan, Makanan Premium & Minuman',
                'children' => [
                    // =========================================================================
                    // 1. MINUMAN (BEVERAGES)
                    // =========================================================================
                    [
                        'en' => 'Beverages',
                        'id' => 'Minuman',
                        'children' => [
                            [
                                'en' => 'Coffee',
                                'id' => 'Kopi',
                                'children' => [
                                    ['en' => 'Whole Bean Coffee', 'id' => 'Biji Kopi Sangrai'],
                                    ['en' => 'Ground Coffee', 'id' => 'Kopi Bubuk'],
                                    ['en' => 'Instant Coffee', 'id' => 'Kopi Instan'],
                                    ['en' => 'Coffee Capsules & Pods', 'id' => 'Kapsul & Pod Kopi'],
                                    ['en' => 'Drip Bag Coffee', 'id' => 'Kopi Drip Bag'],
                                    ['en' => 'Ready-to-Drink Coffee', 'id' => 'Kopi Siap Minum (RTD)'],
                                    ['en' => 'Cold Brew Concentrate', 'id' => 'Konsentrat Cold Brew'],
                                ],
                            ],
                            [
                                'en' => 'Tea',
                                'id' => 'Teh',
                                'children' => [
                                    ['en' => 'Loose Leaf Tea', 'id' => 'Teh Daun Kering (Loose Leaf)'],
                                    ['en' => 'Tea Bags', 'id' => 'Teh Celup'],
                                    ['en' => 'Matcha Powder', 'id' => 'Bubuk Matcha'],
                                    ['en' => 'Herbal & Floral Tea', 'id' => 'Teh Herbal & Bunga'],
                                    ['en' => 'Ready-to-Drink Tea', 'id' => 'Teh Siap Minum (RTD)'],
                                ],
                            ],
                            [
                                'en' => 'Milk & Plant-Based Beverages',
                                'id' => 'Susu & Minuman Nabati',
                                'children' => [
                                    ['en' => 'UHT Dairy Milk', 'id' => 'Susu UHT'],
                                    ['en' => 'Fresh Pasteurized Milk', 'id' => 'Susu Segar Pasteurisasi'],
                                    ['en' => 'Powdered Milk', 'id' => 'Susu Bubuk'],
                                    ['en' => 'Condensed Milk', 'id' => 'Susu Kental Manis'],
                                    ['en' => 'Oat Milk', 'id' => 'Susu Oat'],
                                    ['en' => 'Almond Milk', 'id' => 'Susu Almond'],
                                    ['en' => 'Soy Milk', 'id' => 'Susu Kedelai'],
                                    ['en' => 'Chocolate Drink Mixes', 'id' => 'Minuman Bubuk Cokelat'],
                                ],
                            ],
                            [
                                'en' => 'Water, Juices & Soft Drinks',
                                'id' => 'Air Mineral, Jus & Minuman Ringan',
                                'children' => [
                                    ['en' => 'Mineral Water', 'id' => 'Air Mineral'],
                                    ['en' => 'Sparkling Water', 'id' => 'Air Soda / Sparkling Water'],
                                    ['en' => 'Fruit Juices', 'id' => 'Jus Buah'],
                                    ['en' => 'Carbonated Soft Drinks', 'id' => 'Minuman Berkarbonasi / Soda'],
                                    ['en' => 'Isotonic & Sports Drinks', 'id' => 'Minuman Isotonik & Olahraga'],
                                    ['en' => 'Energy Drinks', 'id' => 'Minuman Berenergi'],
                                    ['en' => 'Kombucha & Probiotic Drinks', 'id' => 'Kombucha & Minuman Probiotik'],
                                    ['en' => 'Flavored Syrups & Concentrates', 'id' => 'Sirup & Konsentrat Minuman'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 2. BAHAN POKOK & DAPUR (PANTRY STAPLES)
                    // =========================================================================
                    [
                        'en' => 'Pantry Staples',
                        'id' => 'Bahan Pokok & Dapur',
                        'children' => [
                            [
                                'en' => 'Rice, Grains & Noodles',
                                'id' => 'Beras, Biji-bijian & Mi',
                                'children' => [
                                    ['en' => 'White Rice', 'id' => 'Beras Putih'],
                                    ['en' => 'Brown & Red Rice', 'id' => 'Beras Merah & Cokelat'],
                                    ['en' => 'Basmati & Jasmine Rice', 'id' => 'Beras Basmati & Jasmine'],
                                    ['en' => 'Quinoa & Specialty Grains', 'id' => 'Quinoa & Biji-bijian Premium'],
                                    ['en' => 'Oats & Oatmeal', 'id' => 'Oat & Oatmeal'],
                                    ['en' => 'Dry Pasta', 'id' => 'Pasta Kering'],
                                    ['en' => 'Instant Noodles', 'id' => 'Mi Instan'],
                                    ['en' => 'Dry Noodles & Vermicelli', 'id' => 'Mi Kering & Bihun'],
                                ],
                            ],
                            [
                                'en' => 'Cooking Oils, Vinegars & Ghee',
                                'id' => 'Minyak Goreng, Cuka & Ghee',
                                'children' => [
                                    ['en' => 'Palm & Vegetable Oils', 'id' => 'Minyak Goreng Kelapa Sawit / Nabati'],
                                    ['en' => 'Extra Virgin Olive Oil', 'id' => 'Minyak Zaitun (Extra Virgin Olive Oil)'],
                                    ['en' => 'Coconut Oil', 'id' => 'Minyak Kelapa'],
                                    ['en' => 'Sesame Oil', 'id' => 'Minyak Wijen'],
                                    ['en' => 'Avocado Oil', 'id' => 'Minyak Alpukat'],
                                    ['en' => 'Balsamic Vinegar', 'id' => 'Cuka Balsamic'],
                                    ['en' => 'Apple Cider Vinegar', 'id' => 'Cuka Apel'],
                                    ['en' => 'Ghee & Clarified Butter', 'id' => 'Minyak Samin / Ghee'],
                                ],
                            ],
                            [
                                'en' => 'Sauces, Condiments & Seasonings',
                                'id' => 'Saus, Kecap & Bumbu',
                                'children' => [
                                    ['en' => 'Sweet Soy Sauce', 'id' => 'Kecap Manis'],
                                    ['en' => 'Salty Soy Sauce', 'id' => 'Kecap Asin'],
                                    ['en' => 'Oyster Sauce', 'id' => 'Saus Tiram'],
                                    ['en' => 'Chili Sauce', 'id' => 'Saus Sambal'],
                                    ['en' => 'Tomato Ketchup', 'id' => 'Saus Tomat'],
                                    ['en' => 'Mayonnaise', 'id' => 'Mayones'],
                                    ['en' => 'Salad Dressings', 'id' => 'Saus Salad'],
                                    ['en' => 'Pasta Sauces', 'id' => 'Saus Pasta'],
                                    ['en' => 'Instant Cooking Pastes', 'id' => 'Bumbu Masak Instan'],
                                    ['en' => 'Bouillon & Broth Powders', 'id' => 'Kaldu Bubuk & Blok'],
                                    ['en' => 'Truffle Oils & Pastes', 'id' => 'Minyak & Pasta Truffle'],
                                ],
                            ],
                            [
                                'en' => 'Spices, Herbs & Sweeteners',
                                'id' => 'Rempah, Herbal & Pemanis',
                                'children' => [
                                    ['en' => 'Ground Spices', 'id' => 'Rempah Bubuk'],
                                    ['en' => 'Whole Spices', 'id' => 'Rempah Utuh'],
                                    ['en' => 'Dried Herbs', 'id' => 'Herbal Kering'],
                                    ['en' => 'Sea Salt & Specialty Salt', 'id' => 'Garam Laut & Garam Himalaya'],
                                    ['en' => 'Granulated & Raw Sugar', 'id' => 'Gula Pasir & Gula Merah'],
                                    ['en' => 'Low-Calorie Sweeteners', 'id' => 'Pemanis Rendah Kalori / Stevia'],
                                    ['en' => 'Natural Honey', 'id' => 'Madu Murni'],
                                    ['en' => 'Maple Syrup', 'id' => 'Sirup Maple'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 3. BAHAN KUE & ROTI (BAKING & BREADS)
                    // =========================================================================
                    [
                        'en' => 'Baking & Bakery',
                        'id' => 'Bahan Kue & Roti',
                        'children' => [
                            [
                                'en' => 'Baking Ingredients',
                                'id' => 'Bahan Pembuat Kue',
                                'children' => [
                                    ['en' => 'All-Purpose Flour', 'id' => 'Tepung Terigu'],
                                    ['en' => 'Gluten-Free & Nut Flours', 'id' => 'Tepung Almond & Bebas Gluten'],
                                    ['en' => 'Baking Mixes', 'id' => 'Tepung Premiks Kue'],
                                    ['en' => 'Cocoa Powder', 'id' => 'Cokelat Bubuk'],
                                    ['en' => 'Baking Chocolate & Chips', 'id' => 'Cokelat Batang & Choco Chips'],
                                    ['en' => 'Yeast & Leavening Agents', 'id' => 'Ragi & Baking Powder'],
                                    ['en' => 'Vanilla & Flavor Extracts', 'id' => 'Ekstrak Vanila & Perisa'],
                                    ['en' => 'Margarine & Shortening', 'id' => 'Margarin & Mentega Putih'],
                                ],
                            ],
                            [
                                'en' => 'Breads & Spreads',
                                'id' => 'Roti & Selai',
                                'children' => [
                                    ['en' => 'White & Whole Wheat Breads', 'id' => 'Roti Tawar Putih & Gandum'],
                                    ['en' => 'Artisan & Sourdough Breads', 'id' => 'Roti Artisan & Sourdough'],
                                    ['en' => 'Fruit Jams & Preserves', 'id' => 'Selai Buah'],
                                    ['en' => 'Peanut Butter', 'id' => 'Selai Kacang'],
                                    ['en' => 'Nut & Seed Butters', 'id' => 'Selai Almond & Kacang Lainnya'],
                                    ['en' => 'Chocolate & Hazelnut Spreads', 'id' => 'Selai Cokelat & Hazelnut'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 4. CAMILAN & PERMEN (SNACKS & CONFECTIONERY)
                    // =========================================================================
                    [
                        'en' => 'Snacks & Confectionery',
                        'id' => 'Camilan & Kembang Gula',
                        'children' => [
                            [
                                'en' => 'Savory Snacks',
                                'id' => 'Camilan Gurih',
                                'children' => [
                                    ['en' => 'Potato Chips', 'id' => 'Keripik Kentang'],
                                    ['en' => 'Tortilla & Corn Chips', 'id' => 'Keripik Tortilla & Jagung'],
                                    ['en' => 'Traditional Crackers', 'id' => 'Kerupuk & Keripik Tradisional'],
                                    ['en' => 'Popcorn', 'id' => 'Popcorn'],
                                    ['en' => 'Roasted Nuts', 'id' => 'Kacang Panggang & Goreng'],
                                    ['en' => 'Seaweed Snacks', 'id' => 'Camilan Rumput Laut'],
                                    ['en' => 'Beef & Meat Jerky', 'id' => 'Dendeng & Daging Kering'],
                                ],
                            ],
                            [
                                'en' => 'Sweet Snacks & Chocolates',
                                'id' => 'Camilan Manis & Cokelat',
                                'children' => [
                                    ['en' => 'Biscuits & Cookies', 'id' => 'Biskuit & Cookies'],
                                    ['en' => 'Wafers', 'id' => 'Wafer'],
                                    ['en' => 'Dark Chocolate Bars', 'id' => 'Cokelat Hitam (Dark Chocolate)'],
                                    ['en' => 'Milk & White Chocolate Bars', 'id' => 'Cokelat Susu & Putih'],
                                    ['en' => 'Gummies & Soft Candy', 'id' => 'Permen Jeli & Lunak'],
                                    ['en' => 'Hard Candy & Mints', 'id' => 'Permen Keras & Mint'],
                                    ['en' => 'Granola & Protein Bars', 'id' => 'Granola & Protein Bar'],
                                ],
                            ],
                            [
                                'en' => 'Breakfast Cereals',
                                'id' => 'Sereal Sarapan',
                                'children' => [
                                    ['en' => 'Cold Breakfast Cereals', 'id' => 'Sereal Siap Saji'],
                                    ['en' => 'Granola', 'id' => 'Granola'],
                                    ['en' => 'Muesli', 'id' => 'Muesli'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 5. PRODUK SUSU, TELUR & OLAHAN DINGIN (DAIRY, EGGS & CHILLED)
                    // =========================================================================
                    [
                        'en' => 'Dairy, Eggs & Chilled',
                        'id' => 'Produk Susu, Telur & Olahan Dingin',
                        'children' => [
                            [
                                'en' => 'Cheese & Butter',
                                'id' => 'Keju & Mentega',
                                'children' => [
                                    ['en' => 'Cheddar Cheese', 'id' => 'Keju Cheddar'],
                                    ['en' => 'Mozzarella Cheese', 'id' => 'Keju Mozzarella'],
                                    ['en' => 'Parmesan & Hard Cheeses', 'id' => 'Keju Parmesan & Keju Keras'],
                                    ['en' => 'Cream Cheese', 'id' => 'Keju Krim (Cream Cheese)'],
                                    ['en' => 'Artisan & Gourmet Cheeses', 'id' => 'Keju Artisan / Gourmet'],
                                    ['en' => 'Dairy Butter', 'id' => 'Mentega (Butter)'],
                                    ['en' => 'Whipping & Cooking Cream', 'id' => 'Krim Kocok & Masak'],
                                ],
                            ],
                            [
                                'en' => 'Yogurt & Eggs',
                                'id' => 'Yogurt & Telur',
                                'children' => [
                                    ['en' => 'Greek Yogurt', 'id' => 'Greek Yogurt'],
                                    ['en' => 'Drinkable Yogurt', 'id' => 'Yogurt Cair / Drink'],
                                    ['en' => 'Chicken & Omega Eggs', 'id' => 'Telur Ayam & Telur Omega'],
                                    ['en' => 'Plant-Based Meat Alternatives', 'id' => 'Alternatif Daging Nabati'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 6. MAKANAN KALENG & SIAP SAJI (CANNED & PREPARED)
                    // =========================================================================
                    [
                        'en' => 'Canned & Prepared Foods',
                        'id' => 'Makanan Kaleng & Siap Saji',
                        'children' => [
                            [
                                'en' => 'Canned Goods & Frozen Meals',
                                'id' => 'Makanan Kaleng & Beku',
                                'children' => [
                                    ['en' => 'Canned Fish & Seafood', 'id' => 'Ikan & Seafood Kaleng'],
                                    ['en' => 'Canned Meat', 'id' => 'Daging Kaleng / Kornet'],
                                    ['en' => 'Canned Vegetables & Beans', 'id' => 'Sayuran & Kacang Kaleng'],
                                    ['en' => 'Canned Fruits', 'id' => 'Buah Kaleng'],
                                    ['en' => 'Ready-to-Eat Meals', 'id' => 'Makanan Siap Santap'],
                                    ['en' => 'Frozen Nuggets & Sausages', 'id' => 'Nugget & Sosis Beku'],
                                    ['en' => 'Frozen Potatoes & Appetizers', 'id' => 'Kentang & Camilan Beku'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 7. MAKANAN SEHAT, ORGANIK & GOURMET (ORGANIC & SPECIALTY)
                    // =========================================================================
                    [
                        'en' => 'Gourmet & Specialty Diet',
                        'id' => 'Makanan Premium & Diet Khusus',
                        'children' => [
                            [
                                'en' => 'Superfoods & Dried Goods',
                                'id' => 'Superfood & Buah Kering',
                                'children' => [
                                    ['en' => 'Chia & Flax Seeds', 'id' => 'Biji Chia & Flaxseed'],
                                    ['en' => 'Dried Fruits', 'id' => 'Buah Kering'],
                                    ['en' => 'Dates', 'id' => 'Kurma'],
                                    ['en' => 'Caviar & Specialty Delicacies', 'id' => 'Kaviar & Hidangan Gourmet'],
                                    ['en' => 'Bird\'s Nest', 'id' => 'Sarang Burung Walet'],
                                    ['en' => 'Gourmet Gift Baskets', 'id' => 'Hampers & Paket Makanan Premium'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // =========================================================================
            // 8. CLOTHING SHOES & JEWELRY
            // =========================================================================
            [
                'en' => 'Clothing, Shoes & Jewelry',
                'id' => 'Pakaian, Sepatu & Perhiasan',
                'children' => [
                    // =========================================================================
                    // 1. PAKAIAN & SEPATU PRIA (MEN'S FASHION)
                    // =========================================================================
                    [
                        'en' => 'Men',
                        'id' => 'Pria',
                        'children' => [
                            [
                                'en' => 'Men\'s Tops',
                                'id' => 'Atasan Pria',
                                'children' => [
                                    ['en' => 'Men\'s T-Shirts', 'id' => 'Kaos Pria'],
                                    ['en' => 'Men\'s Polo Shirts', 'id' => 'Kaos Polo Pria'],
                                    ['en' => 'Men\'s Casual Shirts', 'id' => 'Kemeja Kasual Pria'],
                                    ['en' => 'Men\'s Dress Shirts', 'id' => 'Kemeja Formal Pria'],
                                    ['en' => 'Men\'s Flannel Shirts', 'id' => 'Kemeja Flanel Pria'],
                                    ['en' => 'Men\'s Batik Shirts', 'id' => 'Kemeja Batik Pria'],
                                    ['en' => 'Men\'s Sweaters', 'id' => 'Sweater Pria'],
                                    ['en' => 'Men\'s Hoodies', 'id' => 'Hoodie Pria'],
                                    ['en' => 'Men\'s Cardigans', 'id' => 'Kardigan Pria'],
                                    ['en' => 'Men\'s Tank Tops', 'id' => 'Kaos Tanpa Lengan / Singlet'],
                                ],
                            ],
                            [
                                'en' => 'Men\'s Outerwear & Suits',
                                'id' => 'Jaket, Outer & Jas Pria',
                                'children' => [
                                    ['en' => 'Men\'s Denim Jackets', 'id' => 'Jaket Denim Pria'],
                                    ['en' => 'Men\'s Bomber Jackets', 'id' => 'Jaket Bomber Pria'],
                                    ['en' => 'Men\'s Leather Jackets', 'id' => 'Jaket Kulit Pria'],
                                    ['en' => 'Men\'s Windbreakers', 'id' => 'Jaket Windbreaker Pria'],
                                    ['en' => 'Men\'s Parkas', 'id' => 'Jaket Parka Pria'],
                                    ['en' => 'Men\'s Blazers', 'id' => 'Blazer Pria'],
                                    ['en' => 'Men\'s Suit Sets', 'id' => 'Setelan Jas Pria'],
                                ],
                            ],
                            [
                                'en' => 'Men\'s Bottoms',
                                'id' => 'Bawahan Pria',
                                'children' => [
                                    ['en' => 'Men\'s Jeans', 'id' => 'Celana Jeans Pria'],
                                    ['en' => 'Men\'s Chino Pants', 'id' => 'Celana Chino Pria'],
                                    ['en' => 'Men\'s Cargo Pants', 'id' => 'Celana Cargo Pria'],
                                    ['en' => 'Men\'s Formal Trousers', 'id' => 'Celana Bahan / Formal Pria'],
                                    ['en' => 'Men\'s Joggers', 'id' => 'Celana Jogger Pria'],
                                    ['en' => 'Men\'s Shorts', 'id' => 'Celana Pendek Pria'],
                                ],
                            ],
                            [
                                'en' => 'Men\'s Shoes',
                                'id' => 'Sepatu Pria',
                                'children' => [
                                    ['en' => 'Men\'s Sneakers', 'id' => 'Sneakers Pria'],
                                    ['en' => 'Men\'s Dress Shoes', 'id' => 'Sepatu Pantofel / Formal Pria'],
                                    ['en' => 'Men\'s Loafers', 'id' => 'Sepatu Loafer Pria'],
                                    ['en' => 'Men\'s Boots', 'id' => 'Sepatu Boots Pria'],
                                    ['en' => 'Men\'s Sandals', 'id' => 'Sandal Pria'],
                                    ['en' => 'Men\'s Slip-Ons', 'id' => 'Sepatu Slip-On Pria'],
                                ],
                            ],
                            [
                                'en' => 'Men\'s Underwear & Sleepwear',
                                'id' => 'Pakaian Dalam & Piyama Pria',
                                'children' => [
                                    ['en' => 'Men\'s Boxer Briefs', 'id' => 'Celana Dalam Boxer Brief'],
                                    ['en' => 'Men\'s Briefs', 'id' => 'Celana Dalam Segitiga Pria'],
                                    ['en' => 'Men\'s Undershirts', 'id' => 'Kaos Dalam Pria'],
                                    ['en' => 'Men\'s Pajama Sets', 'id' => 'Piyama Pria'],
                                    ['en' => 'Men\'s Socks', 'id' => 'Kaus Kaki Pria'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 2. PAKAIAN & SEPATU WANITA (WOMEN'S FASHION)
                    // =========================================================================
                    [
                        'en' => 'Women',
                        'id' => 'Wanita',
                        'children' => [
                            [
                                'en' => 'Women\'s Tops & Dresses',
                                'id' => 'Atasan & Gaun Wanita',
                                'children' => [
                                    ['en' => 'Women\'s T-Shirts', 'id' => 'Kaos Wanita'],
                                    ['en' => 'Women\'s Blouses', 'id' => 'Blouse Wanita'],
                                    ['en' => 'Women\'s Shirts', 'id' => 'Kemeja Wanita'],
                                    ['en' => 'Women\'s Tunics', 'id' => 'Tunik Wanita'],
                                    ['en' => 'Women\'s Sweaters', 'id' => 'Sweater Wanita'],
                                    ['en' => 'Women\'s Cardigans', 'id' => 'Kardigan Wanita'],
                                    ['en' => 'Women\'s Hoodies', 'id' => 'Hoodie Wanita'],
                                    ['en' => 'Casual Dresses', 'id' => 'Dress Kasual'],
                                    ['en' => 'Evening Dresses', 'id' => 'Gaun Pesta / Malam'],
                                    ['en' => 'Jumpsuits', 'id' => 'Jumpsuit Wanita'],
                                    ['en' => 'Hijabs & Scarves', 'id' => 'Hijab & Jilbab'],
                                    ['en' => 'Modest Dresses (Gamis)', 'id' => 'Gamis / Abaya'],
                                ],
                            ],
                            [
                                'en' => 'Women\'s Outerwear',
                                'id' => 'Jaket & Outer Wanita',
                                'children' => [
                                    ['en' => 'Women\'s Blazers', 'id' => 'Blazer Wanita'],
                                    ['en' => 'Women\'s Denim Jackets', 'id' => 'Jaket Denim Wanita'],
                                    ['en' => 'Women\'s Trench Coats', 'id' => 'Trench Coat Wanita'],
                                    ['en' => 'Women\'s Parkas', 'id' => 'Jaket Parka Wanita'],
                                ],
                            ],
                            [
                                'en' => 'Women\'s Bottoms',
                                'id' => 'Bawahan Wanita',
                                'children' => [
                                    ['en' => 'Women\'s Jeans', 'id' => 'Celana Jeans Wanita'],
                                    ['en' => 'Women\'s Culottes', 'id' => 'Celana Kulot'],
                                    ['en' => 'Women\'s Leggings', 'id' => 'Legging Wanita'],
                                    ['en' => 'Women\'s Trousers', 'id' => 'Celana Bahan Wanita'],
                                    ['en' => 'Women\'s Shorts', 'id' => 'Celana Pendek Wanita'],
                                    ['en' => 'Mini Skirts', 'id' => 'Rok Mini'],
                                    ['en' => 'Midi & Maxi Skirts', 'id' => 'Rok Midi & Panjang'],
                                ],
                            ],
                            [
                                'en' => 'Women\'s Shoes',
                                'id' => 'Sepatu Wanita',
                                'children' => [
                                    ['en' => 'Women\'s Sneakers', 'id' => 'Sneakers Wanita'],
                                    ['en' => 'High Heels', 'id' => 'Sepatu Hak Tinggi (Heels)'],
                                    ['en' => 'Wedges', 'id' => 'Sepatu Wedges'],
                                    ['en' => 'Flat Shoes', 'id' => 'Flat Shoes'],
                                    ['en' => 'Women\'s Loafers', 'id' => 'Loafer Wanita'],
                                    ['en' => 'Women\'s Boots', 'id' => 'Sepatu Boots Wanita'],
                                    ['en' => 'Women\'s Sandals', 'id' => 'Sandal Wanita'],
                                ],
                            ],
                            [
                                'en' => 'Women\'s Lingerie & Sleepwear',
                                'id' => 'Pakaian Dalam & Piyama Wanita',
                                'children' => [
                                    ['en' => 'Everyday Bras', 'id' => 'Bra Harian'],
                                    ['en' => 'Sports Bras', 'id' => 'Sport Bra'],
                                    ['en' => 'Women\'s Panties', 'id' => 'Celana Dalam Wanita'],
                                    ['en' => 'Shapewear', 'id' => 'Korset / Shapewear'],
                                    ['en' => 'Women\'s Pajama Sets', 'id' => 'Piyama Wanita'],
                                    ['en' => 'Women\'s Socks', 'id' => 'Kaus Kaki Wanita'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 3. ANAK & BAYI (KIDS & BABY)
                    // =========================================================================
                    [
                        'en' => 'Kids & Baby',
                        'id' => 'Anak & Bayi',
                        'children' => [
                            [
                                'en' => 'Boys & Girls Clothing',
                                'id' => 'Pakaian Anak',
                                'children' => [
                                    ['en' => 'Kids T-Shirts', 'id' => 'Kaos Anak'],
                                    ['en' => 'Kids Shirts', 'id' => 'Kemeja Anak'],
                                    ['en' => 'Kids Dresses', 'id' => 'Dress Anak'],
                                    ['en' => 'Kids Pants', 'id' => 'Celana Panjang Anak'],
                                    ['en' => 'Kids Shorts', 'id' => 'Celana Pendek Anak'],
                                    ['en' => 'Kids Jackets', 'id' => 'Jaket Anak'],
                                    ['en' => 'Kids Pajamas', 'id' => 'Piyama Anak'],
                                ],
                            ],
                            [
                                'en' => 'Baby Clothing',
                                'id' => 'Pakaian Bayi',
                                'children' => [
                                    ['en' => 'Baby Bodysuits', 'id' => 'Baju Jumper Bayi'],
                                    ['en' => 'Baby Rompers', 'id' => 'Romper Bayi'],
                                    ['en' => 'Baby Sleepwear', 'id' => 'Baju Tidur Bayi'],
                                ],
                            ],
                            [
                                'en' => 'Kids & Baby Shoes',
                                'id' => 'Sepatu Anak & Bayi',
                                'children' => [
                                    ['en' => 'Kids Sneakers', 'id' => 'Sneakers Anak'],
                                    ['en' => 'Kids School Shoes', 'id' => 'Sepatu Sekolah Anak'],
                                    ['en' => 'Kids Sandals', 'id' => 'Sandal Anak'],
                                    ['en' => 'Baby Prewalker Shoes', 'id' => 'Sepatu Bayi (Prewalker)'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 4. TAS & KOPER (BAGS & LUGGAGE)
                    // =========================================================================
                    [
                        'en' => 'Bags & Luggage',
                        'id' => 'Tas & Koper',
                        'children' => [
                            [
                                'en' => 'Bags',
                                'id' => 'Tas',
                                'children' => [
                                    ['en' => 'Backpacks', 'id' => 'Tas Ransel'],
                                    ['en' => 'Laptop Backpacks', 'id' => 'Ransel Laptop'],
                                    ['en' => 'Tote Bags', 'id' => 'Tote Bag'],
                                    ['en' => 'Crossbody & Sling Bags', 'id' => 'Tas Selempang (Sling Bag)'],
                                    ['en' => 'Shoulder Bags', 'id' => 'Tas Bahu'],
                                    ['en' => 'Clutches', 'id' => 'Tas Pesta / Clutch'],
                                    ['en' => 'Messenger Bags', 'id' => 'Tas Kurir / Messenger Bag'],
                                    ['en' => 'Waist Bags', 'id' => 'Tas Pinggang'],
                                ],
                            ],
                            [
                                'en' => 'Wallets & Travel Luggage',
                                'id' => 'Dompet & Koper Travel',
                                'children' => [
                                    ['en' => 'Men\'s Wallets', 'id' => 'Dompet Pria'],
                                    ['en' => 'Women\'s Wallets', 'id' => 'Dompet Wanita'],
                                    ['en' => 'Card Holders', 'id' => 'Dompet Kartu (Card Holder)'],
                                    ['en' => 'Hardside Suitcases', 'id' => 'Koper Hardcase'],
                                    ['en' => 'Softside Suitcases', 'id' => 'Koper Softcase'],
                                    ['en' => 'Duffel Bags', 'id' => 'Tas Travel / Duffel Bag'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 5. JAM TANGAN & PERHIASAN (WATCHES & JEWELRY)
                    // =========================================================================
                    [
                        'en' => 'Watches & Jewelry',
                        'id' => 'Jam Tangan & Perhiasan',
                        'children' => [
                            [
                                'en' => 'Watches',
                                'id' => 'Jam Tangan',
                                'children' => [
                                    ['en' => 'Analog Watches', 'id' => 'Jam Tangan Analog'],
                                    ['en' => 'Digital Watches', 'id' => 'Jam Tangan Digital'],
                                    ['en' => 'Automatic Watches', 'id' => 'Jam Tangan Otomatis / Mekanik'],
                                    ['en' => 'Chronograph Watches', 'id' => 'Jam Tangan Chronograph'],
                                    ['en' => 'Dive Watches', 'id' => 'Jam Tangan Diver'],
                                    ['en' => 'Watch Straps', 'id' => 'Tali Jam Tangan (Strap)'],
                                ],
                            ],
                            [
                                'en' => 'Fine & Fashion Jewelry',
                                'id' => 'Perhiasan Emas & Fesyen',
                                'children' => [
                                    ['en' => 'Rings', 'id' => 'Cincin'],
                                    ['en' => 'Necklaces', 'id' => 'Kalung'],
                                    ['en' => 'Pendants', 'id' => 'Liontin'],
                                    ['en' => 'Bracelets', 'id' => 'Gelang'],
                                    ['en' => 'Bangles', 'id' => 'Gelang Kaku (Bangle)'],
                                    ['en' => 'Earrings', 'id' => 'Anting'],
                                    ['en' => 'Brooches & Pins', 'id' => 'Bros & Pin'],
                                    ['en' => 'Gold Bars & Precious Metals', 'id' => 'Logam Mulia / Emas Batangan'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 6. KACAMATA & AKSESORI FESYEN (EYEWEAR & ACCESSORIES)
                    // =========================================================================
                    [
                        'en' => 'Eyewear & Fashion Accessories',
                        'id' => 'Kacamata & Aksesori Fesyen',
                        'children' => [
                            [
                                'en' => 'Eyewear',
                                'id' => 'Kacamata',
                                'children' => [
                                    ['en' => 'Sunglasses', 'id' => 'Kacamata Hitam'],
                                    ['en' => 'Eyeglass Frames', 'id' => 'Frame Kacamata Minus'],
                                    ['en' => 'Blue Light Glasses', 'id' => 'Kacamata Anti Radiasi / Blue Light'],
                                    ['en' => 'Reading Glasses', 'id' => 'Kacamata Baca'],
                                ],
                            ],
                            [
                                'en' => 'Belts, Hats & Ties',
                                'id' => 'Ikat Pinggang, Topi & Dasi',
                                'children' => [
                                    ['en' => 'Leather Belts', 'id' => 'Ikat Pinggang Kulit'],
                                    ['en' => 'Canvas Belts', 'id' => 'Ikat Pinggang Kanvas'],
                                    ['en' => 'Baseball Caps', 'id' => 'Topi Baseball'],
                                    ['en' => 'Bucket Hats', 'id' => 'Bucket Hat'],
                                    ['en' => 'Beanies', 'id' => 'Kupluk (Beanie)'],
                                    ['en' => 'Neckties', 'id' => 'Dasi'],
                                    ['en' => 'Umbrellas', 'id' => 'Payung'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // =========================================================================
            // 9. TOOLS & HOME IMPROVEMENT
            // =========================================================================
            [
                'en' => 'Tools & Home Improvement',
                'id' => 'Perkakas & Perbaikan Rumah',
                'children' => [
                    // =========================================================================
                    // 1. PERKAKAS LISTRIK & BATERAI (POWER TOOLS)
                    // =========================================================================
                    [
                        'en' => 'Power Tools',
                        'id' => 'Perkakas Listrik & Baterai',
                        'children' => [
                            [
                                'en' => 'Drills & Drivers',
                                'id' => 'Bor & Obeng Elektrik',
                                'children' => [
                                    ['en' => 'Cordless Drill Drivers', 'id' => 'Bor Baterai (Cordless Drill)'],
                                    ['en' => 'Hammer Drills', 'id' => 'Bor Tembok / Hammer Drill'],
                                    ['en' => 'Rotary Hammers', 'id' => 'Rotary Hammer / SDS'],
                                    ['en' => 'Impact Drivers', 'id' => 'Impact Driver'],
                                    ['en' => 'Impact Wrenches', 'id' => 'Impact Wrench'],
                                    ['en' => 'Cordless Screwdrivers', 'id' => 'Obeng Elektrik'],
                                ],
                            ],
                            [
                                'en' => 'Saws & Cutters',
                                'id' => 'Gergaji & Pemotong Elektrik',
                                'children' => [
                                    ['en' => 'Circular Saws', 'id' => 'Gergaji Circular'],
                                    ['en' => 'Jigsaws', 'id' => 'Jigsaw'],
                                    ['en' => 'Miter Saws', 'id' => 'Miter Saw'],
                                    ['en' => 'Reciprocating Saws', 'id' => 'Reciprocating Saw / Sabre Saw'],
                                    ['en' => 'Angle Grinders', 'id' => 'Gerinda Tangan'],
                                    ['en' => 'Tile Cutters', 'id' => 'Mesin Potong Keramik'],
                                ],
                            ],
                            [
                                'en' => 'Sanders, Routers & Woodwork',
                                'id' => 'Amplas, Router & Pertukangan Kayu',
                                'children' => [
                                    ['en' => 'Random Orbital Sanders', 'id' => 'Mesin Amplas Orbital'],
                                    ['en' => 'Belt Sanders', 'id' => 'Mesin Amplas Belt'],
                                    ['en' => 'Wood Routers', 'id' => 'Router / Trimmer Kayu'],
                                    ['en' => 'Electric Planers', 'id' => 'Mesin Serut Kayu'],
                                ],
                            ],
                            [
                                'en' => 'Power Tool Accessories & Batteries',
                                'id' => 'Baterai & Aksesori Power Tool',
                                'children' => [
                                    ['en' => 'Tool Battery Packs', 'id' => 'Baterai Power Tool'],
                                    ['en' => 'Tool Chargers', 'id' => 'Charger Baterai Power Tool'],
                                    ['en' => 'Drill Bit Sets', 'id' => 'Mata Bor'],
                                    ['en' => 'Saw Blades', 'id' => 'Mata Gergaji'],
                                    ['en' => 'Grinding Discs', 'id' => 'Mata Gerinda'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 2. PERKAKAS TANGAN (HAND TOOLS)
                    // =========================================================================
                    [
                        'en' => 'Hand Tools',
                        'id' => 'Perkakas Tangan',
                        'children' => [
                            [
                                'en' => 'Wrenches, Pliers & Screwdrivers',
                                'id' => 'Kunci, Tang & Obeng',
                                'children' => [
                                    ['en' => 'Combination Wrenches', 'id' => 'Kunci Pas / Ring'],
                                    ['en' => 'Adjustable Wrenches', 'id' => 'Kunci Inggris'],
                                    ['en' => 'Socket Wrench Sets', 'id' => 'Kunci Sock Set'],
                                    ['en' => 'Torque Wrenches', 'id' => 'Kunci Momen / Torque Wrench'],
                                    ['en' => 'Combination Pliers', 'id' => 'Tang Kombinasi'],
                                    ['en' => 'Needle-Nose Pliers', 'id' => 'Tang Lancip'],
                                    ['en' => 'Wire Strippers', 'id' => 'Tang Kupas Kabel'],
                                    ['en' => 'Screwdriver Sets', 'id' => 'Obeng Set'],
                                    ['en' => 'Hex Key Sets', 'id' => 'Kunci L Set'],
                                ],
                            ],
                            [
                                'en' => 'Hammers, Measuring & Cutting',
                                'id' => 'Palu, Ukur & Pemotong Manual',
                                'children' => [
                                    ['en' => 'Claw Hammers', 'id' => 'Palu Kambing'],
                                    ['en' => 'Rubber Mallets', 'id' => 'Palu Karet'],
                                    ['en' => 'Tape Measures', 'id' => 'Meteran Gulung'],
                                    ['en' => 'Laser Levels', 'id' => 'Laser Level / Waterpass Laser'],
                                    ['en' => 'Spirit Levels', 'id' => 'Waterpass Manual'],
                                    ['en' => 'Utility Knives', 'id' => 'Cutter / Pisau Utility'],
                                    ['en' => 'Hand Saws', 'id' => 'Gergaji Manual'],
                                    ['en' => 'Chisels', 'id' => 'Pahat Kayu / Besi'],
                                    ['en' => 'Clamps & Vises', 'id' => 'Klem & Ragum'],
                                ],
                            ],
                            [
                                'en' => 'Tool Storage',
                                'id' => 'Penyimpanan Perkakas',
                                'children' => [
                                    ['en' => 'Toolboxes', 'id' => 'Kotak Perkakas (Toolbox)'],
                                    ['en' => 'Rolling Tool Chests', 'id' => 'Lemari / Troli Perkakas'],
                                    ['en' => 'Tool Bags', 'id' => 'Tas Perkakas'],
                                    ['en' => 'Tool Organizers', 'id' => 'Rak & Organizer Baut'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 3. KELISTRIKAN & SMART HOME (ELECTRICAL & SMART HOME)
                    // =========================================================================
                    [
                        'en' => 'Electrical & Smart Home',
                        'id' => 'Kelistrikan & Smart Home',
                        'children' => [
                            [
                                'en' => 'Wiring, Outlets & Breakers',
                                'id' => 'Kabel, Stop Kontak & MCB',
                                'children' => [
                                    ['en' => 'Electrical Cables', 'id' => 'Kabel Listrik'],
                                    ['en' => 'Extension Cords', 'id' => 'Kabel Roll / Ekstensi'],
                                    ['en' => 'Wall Outlets', 'id' => 'Stop Kontak Dinding'],
                                    ['en' => 'Wall Switches', 'id' => 'Saklar Dinding'],
                                    ['en' => 'Circuit Breakers (MCB)', 'id' => 'MCB / Panel Listrik'],
                                    ['en' => 'Surge Protectors', 'id' => 'Pelindung Lonjakan Tegangan'],
                                ],
                            ],
                            [
                                'en' => 'Smart Home & Security Hardware',
                                'id' => 'Perangkat Smart Home & Keamanan',
                                'children' => [
                                    ['en' => 'Smart Switches', 'id' => 'Saklar Pintar (Smart Switch)'],
                                    ['en' => 'Smart Plugs', 'id' => 'Smart Plug'],
                                    ['en' => 'Smart Door Locks', 'id' => 'Kunci Pintu Pintar (Smart Lock)'],
                                    ['en' => 'Video Doorbells', 'id' => 'Bel Pintu Kamera'],
                                    ['en' => 'Security Cameras', 'id' => 'Kamera CCTV / Keamanan'],
                                    ['en' => 'Smart Thermostats', 'id' => 'Termostat Pintar'],
                                    ['en' => 'Smoke & CO Detectors', 'id' => 'Detektor Asap & Gas'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 4. PERPIPAAN & KAMAR MANDI (PLUMBING & BATHROOM FIXTURES)
                    // =========================================================================
                    [
                        'en' => 'Plumbing & Fixtures',
                        'id' => 'Perpipaan & Sanitasi',
                        'children' => [
                            [
                                'en' => 'Pipes, Valves & Pumps',
                                'id' => 'Pipa, Kran & Pompa Air',
                                'children' => [
                                    ['en' => 'PVC Pipes', 'id' => 'Pipa PVC'],
                                    ['en' => 'PPR Pipes', 'id' => 'Pipa PPR'],
                                    ['en' => 'Pipe Fittings', 'id' => 'Fitting / Sambungan Pipa'],
                                    ['en' => 'Ball Valves & Stopcocks', 'id' => 'Stop Kran / Valve'],
                                    ['en' => 'Water Pumps', 'id' => 'Pompa Air Rumah'],
                                    ['en' => 'Submersible Pumps', 'id' => 'Pompa Celup / Satelit'],
                                    ['en' => 'Water Tanks', 'id' => 'Tandon / Tangki Air'],
                                    ['en' => 'Whole-House Water Filters', 'id' => 'Filter Air Rumah'],
                                ],
                            ],
                            [
                                'en' => 'Faucets, Sinks & Toilets',
                                'id' => 'Kran, Wastafel & Kloset',
                                'children' => [
                                    ['en' => 'Kitchen Faucets', 'id' => 'Kran Dapur'],
                                    ['en' => 'Bathroom Faucets', 'id' => 'Kran Wastafel'],
                                    ['en' => 'Shower Heads', 'id' => 'Kepala Shower'],
                                    ['en' => 'Shower Sets', 'id' => 'Set Shower Mandi'],
                                    ['en' => 'Water Heaters', 'id' => 'Water Heater / Pemanas Air'],
                                    ['en' => 'Kitchen Sinks', 'id' => 'Bak Cuci Piring (Sink)'],
                                    ['en' => 'Bathroom Sinks', 'id' => 'Wastafel'],
                                    ['en' => 'Toilets', 'id' => 'Kloset Duduk & Jongkok'],
                                    ['en' => 'Bidet Sprayers', 'id' => 'Jet Shower / Bidet'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 5. PENCAHAYAAN & KIPAS PLAFON (LIGHTING & CEILING FANS)
                    // =========================================================================
                    [
                        'en' => 'Lighting & Ceiling Fans',
                        'id' => 'Pencahayaan & Kipas Plafon',
                        'children' => [
                            [
                                'en' => 'Bulbs & Fixtures',
                                'id' => 'Bohlam & Armatur Lampu',
                                'children' => [
                                    ['en' => 'LED Bulbs', 'id' => 'Bohlam LED'],
                                    ['en' => 'Downlights & Recessed Lights', 'id' => 'Lampu Downlight / Tanam'],
                                    ['en' => 'LED Strip Lights', 'id' => 'Lampu LED Strip'],
                                    ['en' => 'Pendant Lights', 'id' => 'Lampu Gantung'],
                                    ['en' => 'Wall Sconces', 'id' => 'Lampu Dinding'],
                                    ['en' => 'Floodlights', 'id' => 'Lampu Sorot / Floodlight'],
                                    ['en' => 'Solar Garden Lights', 'id' => 'Lampu Taman Tenaga Surya'],
                                ],
                            ],
                            [
                                'en' => 'Ceiling & Exhaust Fans',
                                'id' => 'Kipas Plafon & Exhaust',
                                'children' => [
                                    ['en' => 'Ceiling Fans', 'id' => 'Kipas Angin Plafon'],
                                    ['en' => 'Exhaust Fans', 'id' => 'Exhaust Fan'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 6. PERANGKAT KERAS & PENGENCANG (HARDWARE & FASTENERS)
                    // =========================================================================
                    [
                        'en' => 'Hardware & Fasteners',
                        'id' => 'Engsel, Kunci & Pengencang',
                        'children' => [
                            [
                                'en' => 'Doors, Hinges & Locks',
                                'id' => 'Engsel, Gagang & Kunci Pintu',
                                'children' => [
                                    ['en' => 'Door Knobs & Levers', 'id' => 'Gagang Pintu'],
                                    ['en' => 'Mortise Locks', 'id' => 'Kunci Pintu Tanam / Mortise'],
                                    ['en' => 'Padlocks', 'id' => 'Gembok'],
                                    ['en' => 'Door Hinges', 'id' => 'Engsel Pintu'],
                                    ['en' => 'Cabinet Hinges', 'id' => 'Engsel Kabinet'],
                                    ['en' => 'Drawer Slides', 'id' => 'Rel Laci'],
                                ],
                            ],
                            [
                                'en' => 'Fasteners & Anchors',
                                'id' => 'Sekrup, Baut & Fisher',
                                'children' => [
                                    ['en' => 'Wood Screws', 'id' => 'Sekrup Kayu'],
                                    ['en' => 'Machine Screws & Bolts', 'id' => 'Baut & Mur'],
                                    ['en' => 'Wall Anchors', 'id' => 'Fisher Dinding'],
                                    ['en' => 'Nails & Staples', 'id' => 'Paku & Isi Staples'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 7. CAT, PEREKAT & FINISHING (PAINT, ADHESIVES & WALL FINISHES)
                    // =========================================================================
                    [
                        'en' => 'Paint, Adhesives & Finishes',
                        'id' => 'Cat, Perekat & Finishing',
                        'children' => [
                            [
                                'en' => 'Paints & Coatings',
                                'id' => 'Cat & Pelapis',
                                'children' => [
                                    ['en' => 'Interior Wall Paints', 'id' => 'Cat Tembok Interior'],
                                    ['en' => 'Exterior Wall Paints', 'id' => 'Cat Tembok Eksterior'],
                                    ['en' => 'Wood & Metal Paints', 'id' => 'Cat Kayu & Besi'],
                                    ['en' => 'Waterproofing Coatings', 'id' => 'Cat Pelapis Anti Bocor'],
                                    ['en' => 'Spray Paints', 'id' => 'Cat Semprot (Spray Paint)'],
                                    ['en' => 'Wood Stains & Varnishes', 'id' => 'Pernis & Wood Stain'],
                                ],
                            ],
                            [
                                'en' => 'Adhesives, Sealants & Painting Tools',
                                'id' => 'Lem, Sealant & Alat Cat',
                                'children' => [
                                    ['en' => 'Silicone Sealants', 'id' => 'Lem Silikon / Sealant'],
                                    ['en' => 'Construction Adhesives', 'id' => 'Lem Konstruksi'],
                                    ['en' => 'Epoxy Resins', 'id' => 'Lem Epoxy'],
                                    ['en' => 'Paint Rollers', 'id' => 'Roller Cat'],
                                    ['en' => 'Paint Brushes', 'id' => 'Kuas Cat'],
                                    ['en' => 'Painter\'s Tapes', 'id' => 'Lakban Kertas / Masking Tape'],
                                    ['en' => 'Paint Sprayers', 'id' => 'Spray Gun Cat'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 8. KESELAMATAN KERJA & AKSES (SAFETY, LADDERS & WORKWEAR)
                    // =========================================================================
                    [
                        'en' => 'Safety, Ladders & Workwear',
                        'id' => 'APD, Tangga & Perlengkapan Kerja',
                        'children' => [
                            [
                                'en' => 'Ladders & Scaffolding',
                                'id' => 'Tangga & Scaffolding',
                                'children' => [
                                    ['en' => 'Step Ladders', 'id' => 'Tangga Lipat / A-Frame'],
                                    ['en' => 'Extension Ladders', 'id' => 'Tangga Teleskopik / Ekstensi'],
                                ],
                            ],
                            [
                                'en' => 'PPE & Workwear',
                                'id' => 'Alat Pelindung Diri (APD)',
                                'children' => [
                                    ['en' => 'Safety Helmets', 'id' => 'Helm Proyek'],
                                    ['en' => 'Safety Glasses', 'id' => 'Kacamata Safety'],
                                    ['en' => 'Work Gloves', 'id' => 'Sarung Tangan Kerja'],
                                    ['en' => 'Ear Protection', 'id' => 'Earplug & Earmuff'],
                                    ['en' => 'Respirator Masks', 'id' => 'Masker Respirator'],
                                    ['en' => 'Safety Shoes', 'id' => 'Sepatu Safety'],
                                    ['en' => 'High-Visibility Vests', 'id' => 'Rompi Safety'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // =========================================================================
            // 10. PATIO LAWN & GARDEN
            // =========================================================================
            [
                'en' => 'Patio, Lawn & Garden',
                'id' => 'Teras, Halaman & Taman',
                'children' => [
                    // =========================================================================
                    // 1. FURNITUR TERAS & PENEDUH (PATIO FURNITURE & SHADE)
                    // =========================================================================
                    [
                        'en' => 'Patio Furniture & Shade',
                        'id' => 'Furnitur Teras & Peneduh',
                        'children' => [
                            [
                                'en' => 'Outdoor Seating & Tables',
                                'id' => 'Kursi & Meja Teras',
                                'children' => [
                                    ['en' => 'Patio Dining Sets', 'id' => 'Set Meja Makan Teras'],
                                    ['en' => 'Outdoor Sofas', 'id' => 'Sofa Teras / Outdoor'],
                                    ['en' => 'Patio Chairs', 'id' => 'Kursi Teras'],
                                    ['en' => 'Outdoor Benches', 'id' => 'Bangku Taman'],
                                    ['en' => 'Outdoor Lounge Chairs', 'id' => 'Kursi Santai / Lounger'],
                                    ['en' => 'Outdoor Coffee Tables', 'id' => 'Meja Kopi Teras'],
                                    ['en' => 'Porch Swings', 'id' => 'Ayunan Teras'],
                                    ['en' => 'Outdoor Hammocks', 'id' => 'Hammock Taman'],
                                    ['en' => 'Patio Furniture Covers', 'id' => 'Sarung Penutup Furnitur Teras'],
                                ],
                            ],
                            [
                                'en' => 'Umbrellas, Canopies & Gazebos',
                                'id' => 'Payung, Kanopi & Gazebo',
                                'children' => [
                                    ['en' => 'Patio Umbrellas', 'id' => 'Payung Taman / Teras'],
                                    ['en' => 'Umbrella Bases', 'id' => 'Pemberat / Kaki Payung Taman'],
                                    ['en' => 'Gazebos', 'id' => 'Gazebo'],
                                    ['en' => 'Pergolas', 'id' => 'Pergola'],
                                    ['en' => 'Pop-Up Canopies', 'id' => 'Tenda Kanopi Lipat'],
                                    ['en' => 'Shade Sails', 'id' => 'Paranet / Shade Sail'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 2. MEMASAK OUTDOOR & PANGGANGAN (OUTDOOR COOKING & GRILLS)
                    // =========================================================================
                    [
                        'en' => 'Outdoor Cooking & Grills',
                        'id' => 'Panggangan & Masak Outdoor',
                        'children' => [
                            [
                                'en' => 'Grills & Smokers',
                                'id' => 'Alat Panggang & Smoker',
                                'children' => [
                                    ['en' => 'Charcoal Grills', 'id' => 'Panggangan Arang'],
                                    ['en' => 'Gas Grills', 'id' => 'Panggangan Gas'],
                                    ['en' => 'Pellet Grills', 'id' => 'Panggangan Pellet'],
                                    ['en' => 'Electric Outdoor Grills', 'id' => 'Panggangan Elektrik Outdoor'],
                                    ['en' => 'BBQ Smokers', 'id' => 'Alat Asap / BBQ Smoker'],
                                    ['en' => 'Outdoor Pizza Ovens', 'id' => 'Oven Pizza Outdoor'],
                                    ['en' => 'Portable Grills', 'id' => 'Panggangan BBQ Portable'],
                                ],
                            ],
                            [
                                'en' => 'Grill Accessories & Fire Pits',
                                'id' => 'Aksesori BBQ & Perapian Taman',
                                'children' => [
                                    ['en' => 'Grill Tool Sets', 'id' => 'Set Peralatan BBQ'],
                                    ['en' => 'Grill Covers', 'id' => 'Sarung Penutup Panggangan'],
                                    ['en' => 'Meat Thermometers', 'id' => 'Termometer Daging BBQ'],
                                    ['en' => 'Charcoal Briquettes', 'id' => 'Briket Arang BBQ'],
                                    ['en' => 'Fire Pits', 'id' => 'Tungku Api Taman (Fire Pit)'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 3. PERAWATAN RUMPUT & MESIN TAMAN (LAWN CARE & POWER EQUIPMENT)
                    // =========================================================================
                    [
                        'en' => 'Lawn Care & Power Equipment',
                        'id' => 'Perawatan Rumput & Mesin Taman',
                        'children' => [
                            [
                                'en' => 'Mowers & Trimmers',
                                'id' => 'Mesin Potong Rumput & Pemangkas',
                                'children' => [
                                    ['en' => 'Push Lawn Mowers', 'id' => 'Mesin Potong Rumput Dorong'],
                                    ['en' => 'Robotic Lawn Mowers', 'id' => 'Robot Pemotong Rumput'],
                                    ['en' => 'String Trimmers', 'id' => 'Mesin Potong Rumput Gendong / Senar'],
                                    ['en' => 'Hedge Trimmers', 'id' => 'Mesin Pangkas Pagar Tanaman'],
                                    ['en' => 'Chainsaws', 'id' => 'Gergaji Mesin (Chainsaw)'],
                                    ['en' => 'Leaf Blowers', 'id' => 'Blower Daun'],
                                ],
                            ],
                            [
                                'en' => 'Cleaning & Wood Care',
                                'id' => 'Pembersih Tekanan Tinggi & Taman',
                                'children' => [
                                    ['en' => 'Pressure Washers', 'id' => 'Mesin Cuci Steam / Jet Cleaner'],
                                    ['en' => 'Wood Chippers', 'id' => 'Mesin Pencacah Ranting'],
                                    ['en' => 'Wheelbarrows', 'id' => 'Gerobak Sorong Taman'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 4. BERKEBUN & PERAWATAN TANAMAN (GARDENING & PLANT CARE)
                    // =========================================================================
                    [
                        'en' => 'Gardening & Plant Care',
                        'id' => 'Berkebun & Perawatan Tanaman',
                        'children' => [
                            [
                                'en' => 'Gardening Hand Tools',
                                'id' => 'Alat Berkebun Manual',
                                'children' => [
                                    ['en' => 'Pruning Shears', 'id' => 'Gunting Dahan / Pangkas'],
                                    ['en' => 'Loppers', 'id' => 'Gunting Ranting Panjang'],
                                    ['en' => 'Garden Trowels', 'id' => 'Sekop Taman Mini'],
                                    ['en' => 'Garden Shovels', 'id' => 'Sekop Gali'],
                                    ['en' => 'Garden Rakes', 'id' => 'Garu / Penggaruk Taman'],
                                    ['en' => 'Garden Hoes', 'id' => 'Cangkul'],
                                    ['en' => 'Garden Gloves', 'id' => 'Sarung Tangan Berkebun'],
                                ],
                            ],
                            [
                                'en' => 'Planters, Pots & Greenhouses',
                                'id' => 'Pot, Media Tanam & Rumah Kaca',
                                'children' => [
                                    ['en' => 'Plant Pots', 'id' => 'Pot Tanaman'],
                                    ['en' => 'Hanging Planters', 'id' => 'Pot Gantung'],
                                    ['en' => 'Raised Garden Beds', 'id' => 'Kotak Bedeng Tanaman'],
                                    ['en' => 'Hydroponic Growing Systems', 'id' => 'Kit Hidroponik'],
                                    ['en' => 'Indoor Grow Lights', 'id' => 'Lampu Tumbuh Tanaman (Grow Light)'],
                                    ['en' => 'Greenhouses', 'id' => 'Greenhouse Mini'],
                                    ['en' => 'Compost Bins', 'id' => 'Tong Kompos'],
                                ],
                            ],
                            [
                                'en' => 'Soil, Seeds & Fertilizers',
                                'id' => 'Media Tanam, Benih & Pupuk',
                                'children' => [
                                    ['en' => 'Potting Soil', 'id' => 'Tanah & Media Tanam'],
                                    ['en' => 'Plant Fertilizers', 'id' => 'Pupuk Tanaman'],
                                    ['en' => 'Vegetable Seeds', 'id' => 'Benih Sayuran'],
                                    ['en' => 'Flower Seeds', 'id' => 'Benih Bunga'],
                                    ['en' => 'Weed Killers', 'id' => 'Herbisida / Pembasmi Gulma'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 5. PENYIRAMAN & IRIGASI (WATERING & IRRIGATION)
                    // =========================================================================
                    [
                        'en' => 'Watering & Irrigation',
                        'id' => 'Penyiraman & Irigasi',
                        'children' => [
                            [
                                'en' => 'Hoses, Sprinklers & Timers',
                                'id' => 'Selang, Sprinkler & Timer Air',
                                'children' => [
                                    ['en' => 'Garden Hoses', 'id' => 'Selang Air Taman'],
                                    ['en' => 'Hose Reels', 'id' => 'Gulungan Selang'],
                                    ['en' => 'Spray Nozzles', 'id' => 'Semprotan Selang (Nozzle)'],
                                    ['en' => 'Lawn Sprinklers', 'id' => 'Sprinkler Penyiram Rumput'],
                                    ['en' => 'Drip Irrigation Kits', 'id' => 'Kit Irigasi Tetes'],
                                    ['en' => 'Watering Timers', 'id' => 'Timer Penyiraman Otomatis'],
                                    ['en' => 'Watering Cans', 'id' => 'Gembor / Penyiram Tanaman'],
                                    ['en' => 'Garden Sprayers', 'id' => 'Sprayer Pompa / Hama'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 6. PENGENDALIAN HAMA OUTDOOR (PEST CONTROL)
                    // =========================================================================
                    [
                        'en' => 'Outdoor Pest Control',
                        'id' => 'Pengendalian Hama Taman',
                        'children' => [
                            [
                                'en' => 'Insect & Rodent Control',
                                'id' => 'Pembasmi Serangga & Tikus',
                                'children' => [
                                    ['en' => 'Bug Zappers', 'id' => 'Lampu Perangkap Nyamuk / Serangga'],
                                    ['en' => 'Mosquito Traps', 'id' => 'Perangkap Nyamuk'],
                                    ['en' => 'Insect Repellents', 'id' => 'Pengusir Serangga'],
                                    ['en' => 'Rodent Traps', 'id' => 'Perangkap Tikus'],
                                    ['en' => 'Insecticides', 'id' => 'Insektisida / Obat Hama'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 7. DEKORASI, PAGAR & LAMPU TAMAN (OUTDOOR DECOR & LIGHTING)
                    // =========================================================================
                    [
                        'en' => 'Outdoor Decor & Lighting',
                        'id' => 'Dekorasi & Lampu Taman',
                        'children' => [
                            [
                                'en' => 'Landscape & Pathway Lighting',
                                'id' => 'Pencahayaan Taman & Jalur',
                                'children' => [
                                    ['en' => 'Solar Pathway Lights', 'id' => 'Lampu Taman Tenaga Surya'],
                                    ['en' => 'Outdoor String Lights', 'id' => 'Lampu Hias Gantung Outdoor'],
                                    ['en' => 'Garden Spotlights', 'id' => 'Lampu Sorot Taman'],
                                ],
                            ],
                            [
                                'en' => 'Garden Structures & Accents',
                                'id' => 'Ornamen & Struktur Taman',
                                'children' => [
                                    ['en' => 'Garden Fountains', 'id' => 'Air Mancur Taman'],
                                    ['en' => 'Garden Statues', 'id' => 'Patung & Ornamen Taman'],
                                    ['en' => 'Garden Fencing', 'id' => 'Pagar Taman'],
                                    ['en' => 'Outdoor Rugs', 'id' => 'Karpet Outdoor'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 8. KOLAM RENANG & KOLAM TAMAN (POOLS & WATER FEATURES)
                    // =========================================================================
                    [
                        'en' => 'Pools & Water Features',
                        'id' => 'Kolam Renang & Kolam Taman',
                        'children' => [
                            [
                                'en' => 'Pools, Pumps & Maintenance',
                                'id' => 'Kolam, Pompa & Perawatan Air',
                                'children' => [
                                    ['en' => 'Above-Ground Pools', 'id' => 'Kolam Renang Portable / Frame'],
                                    ['en' => 'Pool Pumps', 'id' => 'Pompa Kolam Renang'],
                                    ['en' => 'Pool Filters', 'id' => 'Filter Kolam Renang'],
                                    ['en' => 'Robotic Pool Cleaners', 'id' => 'Robot Pembersih Kolam'],
                                    ['en' => 'Pool Chemicals', 'id' => 'Obat & Kaporit Kolam'],
                                    ['en' => 'Pool Test Kits', 'id' => 'Alat Tes pH Kolam'],
                                    ['en' => 'Pond Pumps', 'id' => 'Pompa Kolam Ikan / Taman'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // =========================================================================
            // 11. SPORTS & OUTDOORS
            // =========================================================================
            [
                'en' => 'Sports & Outdoors',
                'id' => 'Olahraga & Aktivitas Luar Ruangan',
                'children' => [
                    // =========================================================================
                    // 1. FITNESS & GYM
                    // =========================================================================
                    [
                        'en' => 'Exercise & Fitness',
                        'id' => 'Fitness & Gym',
                        'children' => [
                            [
                                'en' => 'Cardio Machines',
                                'id' => 'Alat Kardio',
                                'children' => [
                                    ['en' => 'Treadmills', 'id' => 'Treadmill'],
                                    ['en' => 'Exercise Bikes', 'id' => 'Sepeda Statis'],
                                    ['en' => 'Elliptical Machines', 'id' => 'Elliptical Machine'],
                                    ['en' => 'Rowing Machines', 'id' => 'Mesin Dayung (Rowing Machine)'],
                                    ['en' => 'Jump Ropes', 'id' => 'Tali Skipping'],
                                ],
                            ],
                            [
                                'en' => 'Strength Training Equipment',
                                'id' => 'Alat Latihan Beban',
                                'children' => [
                                    ['en' => 'Dumbbells', 'id' => 'Dumbbell'],
                                    ['en' => 'Adjustable Dumbbells', 'id' => 'Dumbbell Adjustable'],
                                    ['en' => 'Kettlebells', 'id' => 'Kettlebell'],
                                    ['en' => 'Barbells', 'id' => 'Barbell'],
                                    ['en' => 'Weight Plates', 'id' => 'Pelat Beban (Weight Plate)'],
                                    ['en' => 'Weight Benches', 'id' => 'Bangku Fitness (Weight Bench)'],
                                    ['en' => 'Power Racks', 'id' => 'Power Rack / Squat Rack'],
                                    ['en' => 'Pull-Up Bars', 'id' => 'Pull-Up Bar'],
                                    ['en' => 'Resistance Bands', 'id' => 'Resistance Band'],
                                ],
                            ],
                            [
                                'en' => 'Yoga, Pilates & Recovery',
                                'id' => 'Yoga, Pilates & Pemulihan',
                                'children' => [
                                    ['en' => 'Yoga Mats', 'id' => 'Matras Yoga'],
                                    ['en' => 'Yoga Blocks', 'id' => 'Blok Yoga'],
                                    ['en' => 'Exercise Balls', 'id' => 'Bola Gym / Swiss Ball'],
                                    ['en' => 'Foam Rollers', 'id' => 'Foam Roller'],
                                    ['en' => 'Massage Guns', 'id' => 'Massage Gun'],
                                    ['en' => 'Weightlifting Gloves', 'id' => 'Sarung Tangan Gym'],
                                    ['en' => 'Lifting Belts', 'id' => 'Sabuk Angkat Beban'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 2. CAMPING & HIKING
                    // =========================================================================
                    [
                        'en' => 'Camping & Hiking',
                        'id' => 'Camping & Pendakian',
                        'children' => [
                            [
                                'en' => 'Tents & Sleeping Gear',
                                'id' => 'Tenda & Perlengkapan Tidur',
                                'children' => [
                                    ['en' => 'Camping Tents', 'id' => 'Tenda Camping'],
                                    ['en' => 'Sleeping Bags', 'id' => 'Sleeping Bag'],
                                    ['en' => 'Sleeping Pads', 'id' => 'Matras Angin / Sleeping Pad'],
                                    ['en' => 'Hammocks', 'id' => 'Hammock'],
                                    ['en' => 'Camping Chairs', 'id' => 'Kursi Lipat Camping'],
                                    ['en' => 'Camping Tables', 'id' => 'Meja Lipat Camping'],
                                ],
                            ],
                            [
                                'en' => 'Backpacks & Navigation',
                                'id' => 'Tas Gunung & Navigasi',
                                'children' => [
                                    ['en' => 'Hiking Backpacks', 'id' => 'Tas Carrier / Gunung'],
                                    ['en' => 'Daypacks', 'id' => 'Daypack'],
                                    ['en' => 'Hydration Packs', 'id' => 'Tas Hidrasi (Hydration Pack)'],
                                    ['en' => 'Trekking Poles', 'id' => 'Trekking Pole'],
                                    ['en' => 'Headlamps', 'id' => 'Headlamp'],
                                    ['en' => 'Camping Lanterns', 'id' => 'Lampu Tenda / Lentera'],
                                    ['en' => 'Handheld GPS', 'id' => 'GPS Genggam Outdoor'],
                                ],
                            ],
                            [
                                'en' => 'Camp Kitchen & Hydration',
                                'id' => 'Dapur Camping & Hidrasi',
                                'children' => [
                                    ['en' => 'Camping Stoves', 'id' => 'Kompor Camping'],
                                    ['en' => 'Camping Cookware Sets', 'id' => 'Alat Masak Camping (Nesting)'],
                                    ['en' => 'Cooler Boxes', 'id' => 'Cooler Box'],
                                    ['en' => 'Insulated Water Bottles', 'id' => 'Botol Minum Tahan Suhu (Tumbler)'],
                                    ['en' => 'Water Filters', 'id' => 'Filter Air Portable Outdoor'],
                                ],
                            ],
                            [
                                'en' => 'Hiking Apparel & Footwear',
                                'id' => 'Pakaian & Sepatu Gunung',
                                'children' => [
                                    ['en' => 'Hiking Boots', 'id' => 'Sepatu Gunung (Hiking Boots)'],
                                    ['en' => 'Trail Running Shoes', 'id' => 'Sepatu Trail Running'],
                                    ['en' => 'Hiking Sandals', 'id' => 'Sandal Gunung'],
                                    ['en' => 'Waterproof Jackets', 'id' => 'Jaket Waterproof Gunung'],
                                    ['en' => 'Trekking Pants', 'id' => 'Celana Gunung'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 3. CYCLING (SEPEDA)
                    // =========================================================================
                    [
                        'en' => 'Cycling',
                        'id' => 'Sepeda',
                        'children' => [
                            [
                                'en' => 'Bicycles',
                                'id' => 'Unit Sepeda',
                                'children' => [
                                    ['en' => 'Road Bikes', 'id' => 'Sepeda Balap (Road Bike)'],
                                    ['en' => 'Mountain Bikes (MTB)', 'id' => 'Sepeda Gunung (MTB)'],
                                    ['en' => 'Gravel Bikes', 'id' => 'Sepeda Gravel'],
                                    ['en' => 'Folding Bikes', 'id' => 'Sepeda Lipat'],
                                    ['en' => 'Electric Bikes (E-Bikes)', 'id' => 'Sepeda Listrik (E-Bike)'],
                                    ['en' => 'BMX Bikes', 'id' => 'Sepeda BMX'],
                                ],
                            ],
                            [
                                'en' => 'Bike Components & Parts',
                                'id' => 'Komponen & Suku Cadang Sepeda',
                                'children' => [
                                    ['en' => 'Bike Tires', 'id' => 'Ban Luar Sepeda'],
                                    ['en' => 'Bike Wheelsets', 'id' => 'Wheelset Sepeda'],
                                    ['en' => 'Bike Saddles', 'id' => 'Sadel Sepeda'],
                                    ['en' => 'Bike Pedals', 'id' => 'Pedal Sepeda'],
                                    ['en' => 'Bike Chains', 'id' => 'Rantai Sepeda'],
                                    ['en' => 'Bike Brakes', 'id' => 'Rem Sepeda'],
                                ],
                            ],
                            [
                                'en' => 'Cycling Gear & Electronics',
                                'id' => 'Perlengkapan & Elektronik Sepeda',
                                'children' => [
                                    ['en' => 'Bike Helmets', 'id' => 'Helm Sepeda'],
                                    ['en' => 'Cycling Jerseys', 'id' => 'Jersey Sepeda'],
                                    ['en' => 'Cycling Shoes', 'id' => 'Sepatu Sepeda (Cleat)'],
                                    ['en' => 'Bike Computers', 'id' => 'Cyclocomputer / GPS Sepeda'],
                                    ['en' => 'Bike Lights', 'id' => 'Lampu Sepeda'],
                                    ['en' => 'Bike Locks', 'id' => 'Gembok Sepeda'],
                                    ['en' => 'Bike Pumps', 'id' => 'Pompa Sepeda'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 4. RUNNING (LARI)
                    // =========================================================================
                    [
                        'en' => 'Running',
                        'id' => 'Lari',
                        'children' => [
                            [
                                'en' => 'Running Footwear & Gear',
                                'id' => 'Sepatu & Perlengkapan Lari',
                                'children' => [
                                    ['en' => 'Road Running Shoes', 'id' => 'Sepatu Lari (Road Running)'],
                                    ['en' => 'Carbon-Plated Running Shoes', 'id' => 'Sepatu Lari Carbon Plate'],
                                    ['en' => 'Running Vests', 'id' => 'Rompi Lari (Running Vest)'],
                                    ['en' => 'Running Belts', 'id' => 'Sabuk / Tas Pinggang Lari'],
                                    ['en' => 'Compression Socks', 'id' => 'Kaus Kaki Kompresi'],
                                    ['en' => 'GPS Running Watches', 'id' => 'Jam Tangan GPS Lari'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 5. TEAM SPORTS (OLAHRAGA TIM)
                    // =========================================================================
                    [
                        'en' => 'Team Sports',
                        'id' => 'Olahraga Tim',
                        'children' => [
                            [
                                'en' => 'Football & Futsal',
                                'id' => 'Sepak Bola & Futsal',
                                'children' => [
                                    ['en' => 'Football Boots', 'id' => 'Sepatu Bola'],
                                    ['en' => 'Futsal Shoes', 'id' => 'Sepatu Futsal'],
                                    ['en' => 'Soccer Balls', 'id' => 'Bola Sepak'],
                                    ['en' => 'Futsal Balls', 'id' => 'Bola Futsal'],
                                    ['en' => 'Goalkeeper Gloves', 'id' => 'Sarung Tangan Kiper'],
                                    ['en' => 'Shin Guards', 'id' => 'Pelindung Tulang Kering (Deker)'],
                                    ['en' => 'Football Jerseys', 'id' => 'Jersey Bola'],
                                ],
                            ],
                            [
                                'en' => 'Basketball & Volleyball',
                                'id' => 'Basket & Voli',
                                'children' => [
                                    ['en' => 'Basketballs', 'id' => 'Bola Basket'],
                                    ['en' => 'Basketball Shoes', 'id' => 'Sepatu Basket'],
                                    ['en' => 'Basketball Hoops', 'id' => 'Ring Basket'],
                                    ['en' => 'Volleyballs', 'id' => 'Bola Voli'],
                                    ['en' => 'Volleyball Shoes', 'id' => 'Sepatu Voli'],
                                    ['en' => 'Knee Pads', 'id' => 'Pelindung Lutut (Knee Pad)'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 6. RACKET SPORTS (OLAHRAGA RAKET)
                    // =========================================================================
                    [
                        'en' => 'Racket Sports',
                        'id' => 'Olahraga Raket',
                        'children' => [
                            [
                                'en' => 'Badminton',
                                'id' => 'Bulu Tangkis',
                                'children' => [
                                    ['en' => 'Badminton Rackets', 'id' => 'Raket Bulu Tangkis'],
                                    ['en' => 'Shuttlecocks', 'id' => 'Shuttlecock / Kok'],
                                    ['en' => 'Badminton Shoes', 'id' => 'Sepatu Bulu Tangkis'],
                                    ['en' => 'Badminton Strings', 'id' => 'Senar Raket Bulu Tangkis'],
                                    ['en' => 'Badminton Bags', 'id' => 'Tas Raket Bulu Tangkis'],
                                ],
                            ],
                            [
                                'en' => 'Tennis, Padel & Pickleball',
                                'id' => 'Tenis, Padel & Pickleball',
                                'children' => [
                                    ['en' => 'Tennis Rackets', 'id' => 'Raket Tenis'],
                                    ['en' => 'Tennis Balls', 'id' => 'Bola Tenis'],
                                    ['en' => 'Tennis Shoes', 'id' => 'Sepatu Tenis'],
                                    ['en' => 'Padel Rackets', 'id' => 'Raket Padel'],
                                    ['en' => 'Pickleball Paddles', 'id' => 'Paddle Pickleball'],
                                    ['en' => 'Table Tennis Paddles', 'id' => 'Bet Tenis Meja / Pingpong'],
                                    ['en' => 'Table Tennis Balls', 'id' => 'Bola Pingpong'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 7. WATER SPORTS & SWIMMING
                    // =========================================================================
                    [
                        'en' => 'Water Sports & Swimming',
                        'id' => 'Olahraga Air & Renang',
                        'children' => [
                            [
                                'en' => 'Swimming Gear',
                                'id' => 'Perlengkapan Renang',
                                'children' => [
                                    ['en' => 'Swim Goggles', 'id' => 'Kacamata Renang'],
                                    ['en' => 'Swimwear', 'id' => 'Baju Renang'],
                                    ['en' => 'Swim Caps', 'id' => 'Topi Renang'],
                                    ['en' => 'Kickboards', 'id' => 'Papan Pelampung Renang'],
                                    ['en' => 'Swim Fins', 'id' => 'Kaki Katak Renang'],
                                ],
                            ],
                            [
                                'en' => 'Diving, Surfing & Paddling',
                                'id' => 'Menyelam, Selancar & Dayung',
                                'children' => [
                                    ['en' => 'Snorkel Sets', 'id' => 'Set Snorkeling'],
                                    ['en' => 'Diving Masks', 'id' => 'Masker Selam'],
                                    ['en' => 'Wetsuits', 'id' => 'Wetsuit / Baju Selam'],
                                    ['en' => 'Surfboards', 'id' => 'Papan Selancar (Surfboard)'],
                                    ['en' => 'Stand-Up Paddleboards', 'id' => 'Papan Dayung (SUP)'],
                                    ['en' => 'Kayaks', 'id' => 'Kayak'],
                                    ['en' => 'Life Jackets', 'id' => 'Pelampung Keselamatan (Life Jacket)'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 8. FISHING (MEMANCING)
                    // =========================================================================
                    [
                        'en' => 'Fishing',
                        'id' => 'Memancing',
                        'children' => [
                            [
                                'en' => 'Fishing Tackle',
                                'id' => 'Peralatan Pancing',
                                'children' => [
                                    ['en' => 'Fishing Rods', 'id' => 'Joran Pancing'],
                                    ['en' => 'Spinning Reels', 'id' => 'Reel Spinning'],
                                    ['en' => 'Baitcasting Reels', 'id' => 'Reel Baitcasting'],
                                    ['en' => 'Fishing Lines', 'id' => 'Senar Pancing'],
                                    ['en' => 'Fishing Lures', 'id' => 'Umpan Tiruan (Lure)'],
                                    ['en' => 'Fishing Hooks', 'id' => 'Kail Pancing'],
                                    ['en' => 'Tackle Boxes', 'id' => 'Kotak Pancing (Tackle Box)'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 9. GOLF & COMBAT SPORTS
                    // =========================================================================
                    [
                        'en' => 'Golf & Combat Sports',
                        'id' => 'Golf & Bela Diri',
                        'children' => [
                            [
                                'en' => 'Golf Equipment',
                                'id' => 'Perlengkapan Golf',
                                'children' => [
                                    ['en' => 'Golf Clubs', 'id' => 'Stik Golf'],
                                    ['en' => 'Golf Balls', 'id' => 'Bola Golf'],
                                    ['en' => 'Golf Bags', 'id' => 'Tas Golf'],
                                    ['en' => 'Golf Shoes', 'id' => 'Sepatu Golf'],
                                    ['en' => 'Golf Rangefinders', 'id' => 'Rangefinder Golf'],
                                ],
                            ],
                            [
                                'en' => 'Boxing & Martial Arts',
                                'id' => 'Tinju & Bela Diri',
                                'children' => [
                                    ['en' => 'Boxing Gloves', 'id' => 'Sarung Tinju'],
                                    ['en' => 'Punching Bags', 'id' => 'Samsak Tinju'],
                                    ['en' => 'Hand Wraps', 'id' => 'Hand Wrap Tinju'],
                                    ['en' => 'Martial Arts Uniforms', 'id' => 'Seragam Bela Diri (Gi / Dobok)'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // =========================================================================
            // 12. TOYS & GAMES
            // =========================================================================
            [
                'en' => 'Toys & Games',
                'id' => 'Mainan & Permainan',
                'children' => [
                    // =========================================================================
                    // 1. ACTION FIGURES, COLLECTIBLES & STATUES
                    // =========================================================================
                    [
                        'en' => 'Action Figures & Collectibles',
                        'id' => 'Action Figure & Koleksi',
                        'children' => [
                            [
                                'en' => 'Figures & Statues',
                                'id' => 'Figur & Patung Koleksi',
                                'children' => [
                                    ['en' => 'Articulated Action Figures', 'id' => 'Action Figure Artikulasi'],
                                    ['en' => 'Scale Statues', 'id' => 'Patung Skala (Statue)'],
                                    ['en' => 'PVC Figures', 'id' => 'Figur PVC'],
                                    ['en' => 'Nendoroids & Chibi Figures', 'id' => 'Figur Nendoroid & Chibi'],
                                    ['en' => 'Vinyl Designer Toys', 'id' => 'Vinyl Designer Toy'],
                                    ['en' => 'Bobbleheads', 'id' => 'Bobblehead'],
                                    ['en' => 'Blind Box Figures', 'id' => 'Blind Box Figur'],
                                ],
                            ],
                            [
                                'en' => 'Diecast & Replica Vehicles',
                                'id' => 'Diecast & Replika Kendaraan',
                                'children' => [
                                    ['en' => 'Diecast Cars', 'id' => 'Diecast Mobil'],
                                    ['en' => 'Diecast Motorcycles', 'id' => 'Diecast Motor'],
                                    ['en' => 'Diecast Aircraft', 'id' => 'Diecast Pesawat'],
                                    ['en' => 'Slot Cars', 'id' => 'Slot Car'],
                                ],
                            ],
                            [
                                'en' => 'Playsets & Props',
                                'id' => 'Playset & Properti',
                                'children' => [
                                    ['en' => 'Figure Playsets', 'id' => 'Playset Figur'],
                                    ['en' => 'Replica Weapons & Props', 'id' => 'Replika Senjata & Properti'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 2. BUILDING SETS & MODEL KITS
                    // =========================================================================
                    [
                        'en' => 'Building Sets & Model Kits',
                        'id' => 'Balok Rakitan & Model Kit',
                        'children' => [
                            [
                                'en' => 'Construction Blocks',
                                'id' => 'Balok Konstruksi',
                                'children' => [
                                    ['en' => 'Interlocking Brick Sets', 'id' => 'Set Balok Interlocking'],
                                    ['en' => 'Magnetic Building Tiles', 'id' => 'Ubin Magnetik Rakitan'],
                                    ['en' => 'Wooden Building Blocks', 'id' => 'Balok Kayu Rakitan'],
                                    ['en' => 'Marble Run Sets', 'id' => 'Set Jalur Kelereng (Marble Run)'],
                                ],
                            ],
                            [
                                'en' => 'Plastic & Metal Model Kits',
                                'id' => 'Model Kit Plastik & Logam',
                                'children' => [
                                    ['en' => 'Gunpla & Mecha Model Kits', 'id' => 'Model Kit Mecha / Gunpla'],
                                    ['en' => 'Scale Plastic Model Kits', 'id' => 'Model Kit Plastik Skala'],
                                    ['en' => '3D Metal Puzzles', 'id' => 'Puzzle Logam 3D'],
                                    ['en' => 'Wooden Miniature Kits', 'id' => 'Miniatur Kayu Rakitan'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 3. BOARD GAMES, CARD GAMES & PUZZLES
                    // =========================================================================
                    [
                        'en' => 'Board Games, Cards & Puzzles',
                        'id' => 'Papan Permainan, Kartu & Puzzle',
                        'children' => [
                            [
                                'en' => 'Tabletop & Board Games',
                                'id' => 'Board Game & Tabletop',
                                'children' => [
                                    ['en' => 'Strategy Board Games', 'id' => 'Board Game Strategi'],
                                    ['en' => 'Family Board Games', 'id' => 'Board Game Keluarga'],
                                    ['en' => 'Party Board Games', 'id' => 'Board Game Pesta / Kelompok'],
                                    ['en' => 'Cooperative Board Games', 'id' => 'Board Game Kooperatif'],
                                    ['en' => 'Miniature Wargames', 'id' => 'Wargame Miniatur'],
                                    ['en' => 'Role-Playing Games (RPG)', 'id' => 'Permainan Peran (RPG)'],
                                    ['en' => 'Chess Sets', 'id' => 'Set Catur'],
                                ],
                            ],
                            [
                                'en' => 'Card Games',
                                'id' => 'Permainan Kartu',
                                'children' => [
                                    ['en' => 'Trading Card Games (TCG)', 'id' => 'Kartu Koleksi (TCG)'],
                                    ['en' => 'Deck-Building Card Games', 'id' => 'Kartu Deck-Building'],
                                    ['en' => 'Standard Playing Cards', 'id' => 'Kartu Remi / Standar'],
                                    ['en' => 'Tarot & Oracle Decks', 'id' => 'Kartu Tarot & Oracle'],
                                ],
                            ],
                            [
                                'en' => 'Jigsaw & Brain Teasers',
                                'id' => 'Puzzle & Asah Otak',
                                'children' => [
                                    ['en' => 'Jigsaw Puzzles', 'id' => 'Jigsaw Puzzle'],
                                    ['en' => '3D Jigsaw Puzzles', 'id' => 'Puzzle 3D'],
                                    ['en' => 'Speed Cubes', 'id' => 'Rubik / Speed Cube'],
                                    ['en' => 'Mechanical Brain Teasers', 'id' => 'Puzzle Mekanik Asah Otak'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 4. DOLLS, PLUSH & PRETEND PLAY
                    // =========================================================================
                    [
                        'en' => 'Dolls, Plush & Pretend Play',
                        'id' => 'Boneka, Plush & Bermain Peran',
                        'children' => [
                            [
                                'en' => 'Dolls & Dollhouses',
                                'id' => 'Boneka & Rumah Boneka',
                                'children' => [
                                    ['en' => 'Fashion Dolls', 'id' => 'Boneka Mode'],
                                    ['en' => 'Baby Dolls', 'id' => 'Boneka Bayi'],
                                    ['en' => 'Ball-Jointed Dolls (BJD)', 'id' => 'Boneka Artikulasi (BJD)'],
                                    ['en' => 'Dollhouses', 'id' => 'Rumah Boneka'],
                                    ['en' => 'Doll Accessories', 'id' => 'Aksesori Boneka'],
                                ],
                            ],
                            [
                                'en' => 'Plush Toys',
                                'id' => 'Boneka Kain / Plush',
                                'children' => [
                                    ['en' => 'Stuffed Animals', 'id' => 'Boneka Hewan'],
                                    ['en' => 'Character Plushies', 'id' => 'Boneka Karakter'],
                                    ['en' => 'Weighted Plush Toys', 'id' => 'Boneka Pemberat (Weighted Plush)'],
                                    ['en' => 'Interactive Plush Toys', 'id' => 'Boneka Interaktif'],
                                ],
                            ],
                            [
                                'en' => 'Pretend & Role Play',
                                'id' => 'Bermain Peran (Pretend Play)',
                                'children' => [
                                    ['en' => 'Toy Kitchen Sets', 'id' => 'Set Masak-masakan'],
                                    ['en' => 'Doctor Playsets', 'id' => 'Set Dokter-dokteran'],
                                    ['en' => 'Tool Bench Playsets', 'id' => 'Set Pertukangan Mainan'],
                                    ['en' => 'Kids Costumes', 'id' => 'Kostum Anak'],
                                    ['en' => 'Play Tents', 'id' => 'Tenda Bermain Anak'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 5. RC VEHICLES, DRONES & ELECTRONICS
                    // =========================================================================
                    [
                        'en' => 'RC Vehicles & Electronic Toys',
                        'id' => 'Kendaraan RC & Mainan Elektronik',
                        'children' => [
                            [
                                'en' => 'Radio-Controlled (RC)',
                                'id' => 'Radio-Controlled (RC)',
                                'children' => [
                                    ['en' => 'RC Cars', 'id' => 'Mobil RC'],
                                    ['en' => 'RC Crawlers', 'id' => 'RC Crawler / Off-Road'],
                                    ['en' => 'RC Drones', 'id' => 'Drone Mainan / RC'],
                                    ['en' => 'RC Helicopters', 'id' => 'Helikopter RC'],
                                    ['en' => 'RC Boats', 'id' => 'Perahu RC'],
                                    ['en' => 'RC Batteries & Chargers', 'id' => 'Baterai & Charger RC'],
                                ],
                            ],
                            [
                                'en' => 'Electronic & Interactive Toys',
                                'id' => 'Mainan Elektronik & Interaktif',
                                'children' => [
                                    ['en' => 'Toy Robots', 'id' => 'Robot Mainan'],
                                    ['en' => 'Virtual Pets', 'id' => 'Hewan Peliharaan Virtual'],
                                    ['en' => 'Walkie-Talkies', 'id' => 'Walkie-Talkie Mainan'],
                                    ['en' => 'Kids Cameras', 'id' => 'Kamera Anak'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 6. LEARNING, STEM & ARTS CRAFTS
                    // =========================================================================
                    [
                        'en' => 'STEM, Learning & Arts Crafts',
                        'id' => 'STEM, Edukasi & Kerajinan',
                        'children' => [
                            [
                                'en' => 'STEM & Educational Toys',
                                'id' => 'Mainan STEM & Edukasi',
                                'children' => [
                                    ['en' => 'Coding Robots', 'id' => 'Robot Pemrograman / Coding'],
                                    ['en' => 'Science Experiment Kits', 'id' => 'Kit Eksperimen Sains'],
                                    ['en' => 'Electronics Learning Kits', 'id' => 'Kit Belajar Elektronika'],
                                    ['en' => 'Kids Microscopes', 'id' => 'Mikroskop Anak'],
                                    ['en' => 'Montessori Toys', 'id' => 'Mainan Montessori'],
                                ],
                            ],
                            [
                                'en' => 'Arts & Crafts',
                                'id' => 'Seni & Kerajinan',
                                'children' => [
                                    ['en' => 'Modeling Clay', 'id' => 'Tanah Liat / Clay Mainan'],
                                    ['en' => 'Slime Kits', 'id' => 'Kit Slime'],
                                    ['en' => 'Beading & Jewelry Kits', 'id' => 'Kit Manik & Perhiasan Anak'],
                                    ['en' => 'Drawing & Coloring Sets', 'id' => 'Set Menggambar & Mewarnai'],
                                    ['en' => 'Paint-by-Numbers Kits', 'id' => 'Kit Melukis Angka'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 7. OUTDOOR, RIDE-ONS & SPORT TOYS
                    // =========================================================================
                    [
                        'en' => 'Outdoor, Ride-Ons & Sports',
                        'id' => 'Outdoor, Ride-On & Olahraga Anak',
                        'children' => [
                            [
                                'en' => 'Ride-On Toys',
                                'id' => 'Mainan Tunggang (Ride-On)',
                                'children' => [
                                    ['en' => 'Electric Ride-On Cars', 'id' => 'Mobil Aki Anak'],
                                    ['en' => 'Balance Bikes', 'id' => 'Sepeda Keseimbangan (Balance Bike)'],
                                    ['en' => 'Kids Tricycles', 'id' => 'Sepeda Roda Tiga Anak'],
                                    ['en' => 'Kids Scooters', 'id' => 'Skuter Anak'],
                                ],
                            ],
                            [
                                'en' => 'Outdoor & Active Play',
                                'id' => 'Permainan Luar Ruang',
                                'children' => [
                                    ['en' => 'Water Guns & Blasters', 'id' => 'Pistol Air Mainan'],
                                    ['en' => 'Foam Dart Blasters', 'id' => 'Blaster Peluru Busa'],
                                    ['en' => 'Bubbles & Bubble Machines', 'id' => 'Gelembung Sabun & Mesin'],
                                    ['en' => 'Kites', 'id' => 'Layangan'],
                                    ['en' => 'Sand & Water Tables', 'id' => 'Meja Pasir & Air Anak'],
                                    ['en' => 'Trampolines', 'id' => 'Trampolin Anak'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 8. BABY & TODDLER TOYS
                    // =========================================================================
                    [
                        'en' => 'Baby & Toddler Toys',
                        'id' => 'Mainan Bayi & Balita',
                        'children' => [
                            [
                                'en' => 'Sensory & Early Development',
                                'id' => 'Sensorik & Tumbuh Kembang',
                                'children' => [
                                    ['en' => 'Rattles', 'id' => 'Kericingan Bayi (Rattle)'],
                                    ['en' => 'Teethers', 'id' => 'Gigitan Bayi (Teether)'],
                                    ['en' => 'Activity Gyms & Playmats', 'id' => 'Playmat & Activity Gym'],
                                    ['en' => 'Crib Mobiles', 'id' => 'Mainan Gantung Boks Bayi'],
                                    ['en' => 'Stacking & Sorting Toys', 'id' => 'Mainan Susun & Sortir'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // =========================================================================
            // 13. AUTOMOTIVE & POWERSPORTS
            // =========================================================================
            [
                'en' => 'Automotive & Powersports',
                'id' => 'Otomotif & Kendaraan',
                'children' => [
                    // =========================================================================
                    // 1. MOBIL (CAR / ICE)
                    // =========================================================================
                    [
                        'en' => 'Cars',
                        'id' => 'Mobil',
                        'children' => [
                            [
                                'en' => 'Engine & Fuel System',
                                'id' => 'Mesin & Sistem Bahan Bakar',
                                'children' => [
                                    ['en' => 'Oil Filters', 'id' => 'Filter Oli'],
                                    ['en' => 'Air Filters', 'id' => 'Filter Udara'],
                                    ['en' => 'Fuel Filters', 'id' => 'Filter Bahan Bakar'],
                                    ['en' => 'Spark Plugs', 'id' => 'Busi'],
                                    ['en' => 'Ignition Coils', 'id' => 'Koil Pengapian'],
                                    ['en' => 'Fuel Injectors', 'id' => 'Injektor Bahan Bakar'],
                                    ['en' => 'Fuel Pumps', 'id' => 'Pompa Bahan Bakar'],
                                    ['en' => 'Throttle Bodies', 'id' => 'Throttle Body'],
                                    ['en' => 'Timing Belts', 'id' => 'Timing Belt'],
                                    ['en' => 'Timing Chains', 'id' => 'Timing Chain'],
                                    ['en' => 'Serpentine Belts', 'id' => 'Fan Belt / V-Belt'],
                                    ['en' => 'Radiators', 'id' => 'Radiator'],
                                    ['en' => 'Water Pumps', 'id' => 'Pompa Air Radiator'],
                                    ['en' => 'Thermostats', 'id' => 'Termostat'],
                                    ['en' => 'Alternators', 'id' => 'Alternator'],
                                    ['en' => 'Starter Motors', 'id' => 'Dinamo Starter'],
                                    ['en' => 'Car Batteries', 'id' => 'Aki Mobil'],
                                    ['en' => 'Oxygen Sensors', 'id' => 'Sensor Oksigen'],
                                    ['en' => 'Turbochargers', 'id' => 'Turbocharger'],
                                    ['en' => 'Exhaust Mufflers', 'id' => 'Knalpot / Muffler'],
                                    ['en' => 'Catalytic Converters', 'id' => 'Catalytic Converter'],
                                ],
                            ],
                            [
                                'en' => 'Transmission & Drivetrain',
                                'id' => 'Transmisi & Penggerak',
                                'children' => [
                                    ['en' => 'Clutch Kits', 'id' => 'Set Kopling'],
                                    ['en' => 'Flywheels', 'id' => 'Flywheel'],
                                    ['en' => 'CV Axles', 'id' => 'As Roda / CV Joint'],
                                    ['en' => 'Driveshafts', 'id' => 'Propeller Shaft'],
                                    ['en' => 'Differentials', 'id' => 'Gardan / Differential'],
                                    ['en' => 'Transmission Filters', 'id' => 'Filter Transmisi'],
                                ],
                            ],
                            [
                                'en' => 'Brakes, Suspension & Steering',
                                'id' => 'Pengereman, Suspensi & Kemudi',
                                'children' => [
                                    ['en' => 'Brake Pads', 'id' => 'Kampas Rem'],
                                    ['en' => 'Brake Rotors', 'id' => 'Piringan Cakram'],
                                    ['en' => 'Brake Calipers', 'id' => 'Kaliper Rem'],
                                    ['en' => 'Brake Drums', 'id' => 'Tromol Rem'],
                                    ['en' => 'Brake Master Cylinders', 'id' => 'Master Rem'],
                                    ['en' => 'Shock Absorbers', 'id' => 'Shockbreaker'],
                                    ['en' => 'Coil Springs', 'id' => 'Per Keong'],
                                    ['en' => 'Control Arms', 'id' => 'Lower / Upper Arm'],
                                    ['en' => 'Ball Joints', 'id' => 'Ball Joint'],
                                    ['en' => 'Tie Rod Ends', 'id' => 'Tie Rod'],
                                    ['en' => 'Stabilizer Links', 'id' => 'Link Stabilizer'],
                                    ['en' => 'Steering Racks', 'id' => 'Rack Steer'],
                                    ['en' => 'Power Steering Pumps', 'id' => 'Pompa Power Steering'],
                                ],
                            ],
                            [
                                'en' => 'Tires & Wheels',
                                'id' => 'Ban & Velg Mobil',
                                'children' => [
                                    ['en' => 'Car Tires', 'id' => 'Ban Mobil'],
                                    ['en' => 'Alloy Wheels', 'id' => 'Velg Racing / Alloy'],
                                    ['en' => 'Steel Wheels', 'id' => 'Velg Kaleng / Baja'],
                                    ['en' => 'Wheel Bearings', 'id' => 'Bearing Roda'],
                                    ['en' => 'TPMS Sensors', 'id' => 'Sensor TPMS'],
                                    ['en' => 'Lug Nuts', 'id' => 'Baut Roda'],
                                ],
                            ],
                            [
                                'en' => 'Exterior & Lighting',
                                'id' => 'Eksterior & Pencahayaan',
                                'children' => [
                                    ['en' => 'Headlight Assemblies', 'id' => 'Lampu Depan / Headlamp'],
                                    ['en' => 'Tail Light Assemblies', 'id' => 'Lampu Belakang / Stoplamp'],
                                    ['en' => 'Fog Lights', 'id' => 'Lampu Kabut / Foglamp'],
                                    ['en' => 'LED Headlight Bulbs', 'id' => 'Bohlam LED Mobil'],
                                    ['en' => 'Wiper Blades', 'id' => 'Karet Wiper'],
                                    ['en' => 'Side Mirrors', 'id' => 'Kaca Spion'],
                                    ['en' => 'Front Bumpers', 'id' => 'Bumper Depan'],
                                    ['en' => 'Rear Bumpers', 'id' => 'Bumper Belakang'],
                                    ['en' => 'Front Grilles', 'id' => 'Grille Depan'],
                                    ['en' => 'Roof Racks', 'id' => 'Roof Rack'],
                                    ['en' => 'Car Covers', 'id' => 'Sarung Mobil'],
                                ],
                            ],
                            [
                                'en' => 'Interior & Electronics',
                                'id' => 'Interior & Elektronik Mobil',
                                'children' => [
                                    ['en' => 'Head Units', 'id' => 'Head Unit'],
                                    ['en' => 'Car Speakers', 'id' => 'Speaker Mobil'],
                                    ['en' => 'Car Subwoofers', 'id' => 'Subwoofer Mobil'],
                                    ['en' => 'Car Amplifiers', 'id' => 'Power Amplifier Mobil'],
                                    ['en' => 'Dash Cams', 'id' => 'Dashcam'],
                                    ['en' => 'Backup Cameras', 'id' => 'Kamera Mundur'],
                                    ['en' => 'Parking Sensors', 'id' => 'Sensor Parkir'],
                                    ['en' => 'GPS Navigators', 'id' => 'Navigasi GPS'],
                                    ['en' => 'Floor Mats', 'id' => 'Karpet Mobil'],
                                    ['en' => 'Seat Covers', 'id' => 'Sarung Jok Mobil'],
                                    ['en' => 'Cabin Air Filters', 'id' => 'Filter AC Kabin'],
                                    ['en' => 'AC Compressors', 'id' => 'Kompresor AC'],
                                ],
                            ],
                            [
                                'en' => 'Fluids & Car Care',
                                'id' => 'Cairan & Perawatan Mobil',
                                'children' => [
                                    ['en' => 'Engine Oils', 'id' => 'Oli Mesin Mobil'],
                                    ['en' => 'Transmission Fluids', 'id' => 'Oli Transmisi'],
                                    ['en' => 'Brake Fluids', 'id' => 'Minyak Rem'],
                                    ['en' => 'Engine Coolants', 'id' => 'Air Radiator / Coolant'],
                                    ['en' => 'Car Wash Shampoos', 'id' => 'Sampo Cuci Mobil'],
                                    ['en' => 'Car Waxes', 'id' => 'Wax Mobil'],
                                    ['en' => 'Car Polishes', 'id' => 'Obat Poles Mobil'],
                                    ['en' => 'Ceramic Coatings', 'id' => 'Ceramic Coating'],
                                    ['en' => 'Interior Cleaners', 'id' => 'Pembersih Interior'],
                                    ['en' => 'Tire Shine', 'id' => 'Semir Ban'],
                                    ['en' => 'OBD2 Scanners', 'id' => 'Scanner OBD2'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 2. MOBIL ELEKTRIK (ELECTRIC VEHICLES / EV)
                    // =========================================================================
                    [
                        'en' => 'Electric Vehicles (EV)',
                        'id' => 'Mobil Elektrik',
                        'children' => [
                            [
                                'en' => 'Charging Equipment',
                                'id' => 'Perangkat Pengisian Daya',
                                'children' => [
                                    ['en' => 'Home Wallbox Chargers', 'id' => 'Wallbox Charger Rumah'],
                                    ['en' => 'Portable EV Chargers', 'id' => 'Portable EV Charger'],
                                    ['en' => 'EV Charging Cables', 'id' => 'Kabel Charging EV'],
                                    ['en' => 'EV Charging Adapters', 'id' => 'Adaptor Konektor EV'],
                                    ['en' => 'V2L Discharge Adapters', 'id' => 'Adaptor V2L (Vehicle-to-Load)'],
                                    ['en' => 'Charger Cable Holders', 'id' => 'Bracket & Gantungan Kabel Charger'],
                                ],
                            ],
                            [
                                'en' => 'HV Battery & Electric Powertrain',
                                'id' => 'Baterai Tegangan Tinggi & Penggerak Elektrik',
                                'children' => [
                                    ['en' => 'HV Battery Packs', 'id' => 'Pack Baterai Utama EV'],
                                    ['en' => 'Battery Modules', 'id' => 'Modul Baterai EV'],
                                    ['en' => 'Battery Management Systems (BMS)', 'id' => 'Sistem Manajemen Baterai (BMS)'],
                                    ['en' => 'Traction Motors', 'id' => 'Motor Penggerak Listrik'],
                                    ['en' => 'Traction Inverters', 'id' => 'Inverter Traksi'],
                                    ['en' => 'On-Board Chargers (OBC)', 'id' => 'On-Board Charger (OBC)'],
                                    ['en' => 'DC-DC Converters', 'id' => 'Konverter DC-DC'],
                                    ['en' => 'EV Reduction Gearboxes', 'id' => 'Gearbox Reduksi EV'],
                                    ['en' => '12V Auxiliary Batteries', 'id' => 'Aki Tambahan 12V EV'],
                                ],
                            ],
                            [
                                'en' => 'Thermal Management & HVAC',
                                'id' => 'Manajemen Termal & AC EV',
                                'children' => [
                                    ['en' => 'Heat Pump Assemblies', 'id' => 'Heat Pump EV'],
                                    ['en' => 'Electric AC Compressors', 'id' => 'Kompresor AC Elektrik'],
                                    ['en' => 'Battery Chillers', 'id' => 'Pendingin Baterai (Chiller)'],
                                    ['en' => 'PTC Cabin Heaters', 'id' => 'Pemanas Kabin PTC'],
                                    ['en' => 'Electric Coolant Pumps', 'id' => 'Pompa Coolant Elektrik'],
                                    ['en' => 'HEPA Cabin Air Filters', 'id' => 'Filter Kabin HEPA EV'],
                                ],
                            ],
                            [
                                'en' => 'EV Tires, Brakes & Suspension',
                                'id' => 'Ban, Rem & Suspensi Khusus EV',
                                'children' => [
                                    ['en' => 'EV Specific Tires', 'id' => 'Ban Khusus Mobil Listrik'],
                                    ['en' => 'Aero Wheel Covers', 'id' => 'Dop Velg Aerodinamis EV'],
                                    ['en' => 'Low-Dust EV Brake Pads', 'id' => 'Kampas Rem Khusus EV'],
                                    ['en' => 'Anti-Corrosion Brake Rotors', 'id' => 'Cakram Rem Anti Karat EV'],
                                    ['en' => 'Heavy-Duty EV Shock Absorbers', 'id' => 'Shockbreaker Khusus EV'],
                                    ['en' => 'Air Suspension Struts', 'id' => 'Suspensi Udara (Air Suspension)'],
                                ],
                            ],
                            [
                                'en' => 'EV Body, Interior & Fluids',
                                'id' => 'Bodi, Interior & Cairan EV',
                                'children' => [
                                    ['en' => 'Battery Skid Plates', 'id' => 'Pelindung Bawah Baterai'],
                                    ['en' => 'Frunk Organizers', 'id' => 'Organizer Bagasi Depan (Frunk)'],
                                    ['en' => 'Panoramic Sunroof Sunshades', 'id' => 'Tirai Sunroof Panoramic'],
                                    ['en' => 'EV Custom Floor Mats', 'id' => 'Karpet Khusus EV'],
                                    ['en' => 'Low-Conductivity Battery Coolants', 'id' => 'Coolant Khusus Baterai EV'],
                                    ['en' => 'EV Gear Reduction Oils', 'id' => 'Oli Gearbox Reduksi EV'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 3. SEPEDA MOTOR (MOTORCYCLES)
                    // =========================================================================
                    [
                        'en' => 'Motorcycles',
                        'id' => 'Sepeda Motor',
                        'children' => [
                            [
                                'en' => 'Engine, Fuel & Exhaust',
                                'id' => 'Mesin, Bahan Bakar & Knalpot Motor',
                                'children' => [
                                    ['en' => 'Cylinder Block Kits', 'id' => 'Blok Seher / Bore Up Kit'],
                                    ['en' => 'Pistons', 'id' => 'Piston / Seher'],
                                    ['en' => 'Camshafts', 'id' => 'Noken As / Camshaft'],
                                    ['en' => 'Motorcycle Oil Filters', 'id' => 'Filter Oli Motor'],
                                    ['en' => 'Motorcycle Air Filters', 'id' => 'Filter Udara Motor'],
                                    ['en' => 'Motorcycle Spark Plugs', 'id' => 'Busi Motor'],
                                    ['en' => 'Carburetors', 'id' => 'Karburator'],
                                    ['en' => 'Motorcycle Throttle Bodies', 'id' => 'Throttle Body Motor'],
                                    ['en' => 'Motorcycle Fuel Pumps', 'id' => 'Fuel Pump Motor'],
                                    ['en' => 'Motorcycle Radiators', 'id' => 'Radiator Motor'],
                                    ['en' => 'Exhaust Full Systems', 'id' => 'Knalpot Full System'],
                                    ['en' => 'Exhaust Mufflers', 'id' => 'Silencer Knalpot'],
                                ],
                            ],
                            [
                                'en' => 'CVT & Drivetrain',
                                'id' => 'CVT & Penggerak Roda Motor',
                                'children' => [
                                    ['en' => 'CVT V-Belts', 'id' => 'V-Belt CVT'],
                                    ['en' => 'CVT Rollers', 'id' => 'Roller CVT'],
                                    ['en' => 'CVT Variators', 'id' => 'Rumah Roller / Pulley Depan'],
                                    ['en' => 'CVT Clutch Bells', 'id' => 'Mangkok Kopling Ganda'],
                                    ['en' => 'CVT Springs', 'id' => 'Per CVT'],
                                    ['en' => 'Clutch Plates', 'id' => 'Kampas Kopling Motor'],
                                    ['en' => 'Drive Chains', 'id' => 'Rantai Motor'],
                                    ['en' => 'Front Sprockets', 'id' => 'Gir Depan'],
                                    ['en' => 'Rear Sprockets', 'id' => 'Gir Belakang'],
                                ],
                            ],
                            [
                                'en' => 'Suspension, Brakes & Controls',
                                'id' => 'Suspensi, Rem & Kemudi Motor',
                                'children' => [
                                    ['en' => 'Front Forks', 'id' => 'Shockbreaker Depan / USD'],
                                    ['en' => 'Rear Monoshocks', 'id' => 'Monoshock Belakang'],
                                    ['en' => 'Dual Rear Shocks', 'id' => 'Shockbreaker Belakang Ganda'],
                                    ['en' => 'Steering Stem Bearings', 'id' => 'Komstir Motor'],
                                    ['en' => 'Motorcycle Brake Pads', 'id' => 'Kampas Rem Cakram Motor'],
                                    ['en' => 'Brake Shoes', 'id' => 'Kampas Rem Tromol'],
                                    ['en' => 'Motorcycle Brake Discs', 'id' => 'Piringan Cakram Motor'],
                                    ['en' => 'Motorcycle Brake Calipers', 'id' => 'Kaliper Rem Motor'],
                                    ['en' => 'Braided Brake Lines', 'id' => 'Selang Rem Braided'],
                                    ['en' => 'Handlebars', 'id' => 'Stang Motor'],
                                    ['en' => 'Handgrips', 'id' => 'Handgrip Motor'],
                                    ['en' => 'Brake & Clutch Levers', 'id' => 'Handle Rem & Kopling'],
                                ],
                            ],
                            [
                                'en' => 'Motorcycle Tires & Wheels',
                                'id' => 'Ban & Velg Motor',
                                'children' => [
                                    ['en' => 'Motorcycle Tubeless Tires', 'id' => 'Ban Tubeless Motor'],
                                    ['en' => 'Motorcycle Tube-Type Tires', 'id' => 'Ban Non-Tubeless Motor'],
                                    ['en' => 'Off-Road & Trail Tires', 'id' => 'Ban Trail / Off-Road'],
                                    ['en' => 'Inner Tubes', 'id' => 'Ban Dalam Motor'],
                                    ['en' => 'Cast Wheels', 'id' => 'Velg Racing Motor'],
                                    ['en' => 'Spoke Wheels', 'id' => 'Velg Jari-Jari'],
                                ],
                            ],
                            [
                                'en' => 'Electrical & Lighting',
                                'id' => 'Kelistrikan & Lampu Motor',
                                'children' => [
                                    ['en' => 'Motorcycle Batteries', 'id' => 'Aki Motor'],
                                    ['en' => 'ECUs & CDIs', 'id' => 'ECU / CDI Motor'],
                                    ['en' => 'Regulator Rectifiers', 'id' => 'Kiprok Motor'],
                                    ['en' => 'Stator Coils', 'id' => 'Spul Motor'],
                                    ['en' => 'Motorcycle LED Headlights', 'id' => 'Lampu Utama LED / Biled'],
                                    ['en' => 'Turn Signal Lights', 'id' => 'Lampu Sein Motor'],
                                    ['en' => 'Digital Speedometers', 'id' => 'Speedometer Digital'],
                                ],
                            ],
                            [
                                'en' => 'Bodywork & Accessories',
                                'id' => 'Bodi & Aksesori Motor',
                                'children' => [
                                    ['en' => 'Windshields & Visors', 'id' => 'Visor / Windshield Motor'],
                                    ['en' => 'Crash Bars', 'id' => 'Crash Bar / Pelindung Bodi'],
                                    ['en' => 'Top Boxes', 'id' => 'Box Belakang Motor'],
                                    ['en' => 'Side Panniers', 'id' => 'Side Box Motor'],
                                    ['en' => 'Rear Racks', 'id' => 'Bracket Box Motor'],
                                    ['en' => 'Phone Holders', 'id' => 'Holder HP Motor'],
                                    ['en' => 'Motorcycle Covers', 'id' => 'Sarung Motor'],
                                ],
                            ],
                            [
                                'en' => 'Motorcycle Fluids & Maintenance',
                                'id' => 'Oli & Perawatan Motor',
                                'children' => [
                                    ['en' => '4T Motorcycle Oils', 'id' => 'Oli Mesin Motor 4T'],
                                    ['en' => '2T Motorcycle Oils', 'id' => 'Oli Samping Motor 2T'],
                                    ['en' => 'Scooter Gear Oils', 'id' => 'Oli Gardan Matic'],
                                    ['en' => 'Chain Lubricants', 'id' => 'Pelumas Rantai / Chain Lube'],
                                    ['en' => 'Chain Cleaners', 'id' => 'Pembersih Rantai'],
                                    ['en' => 'Fork Oils', 'id' => 'Oli Shockbreaker'],
                                ],
                            ],
                            [
                                'en' => 'Riding Gear & Helmets',
                                'id' => 'Perlengkapan Berkendara & Helm',
                                'children' => [
                                    ['en' => 'Full-Face Helmets', 'id' => 'Helm Full Face'],
                                    ['en' => 'Half-Face Helmets', 'id' => 'Helm Half Face'],
                                    ['en' => 'Modular Helmets', 'id' => 'Helm Modular'],
                                    ['en' => 'Motocross Helmets', 'id' => 'Helm Trail / Cross'],
                                    ['en' => 'Helmet Visors', 'id' => 'Kaca Helm / Visor'],
                                    ['en' => 'Helmet Intercoms', 'id' => 'Interkom Helm'],
                                    ['en' => 'Riding Jackets', 'id' => 'Jaket Touring / Riding'],
                                    ['en' => 'Riding Gloves', 'id' => 'Sarung Tangan Motor'],
                                    ['en' => 'Riding Boots', 'id' => 'Sepatu Riding'],
                                    ['en' => 'Motorcycle Raincoats', 'id' => 'Jas Hujan Motor'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            // =========================================================================
            // 14. PET SUPPLIES
            // =========================================================================
            [
                'en' => 'Pet Supplies',
                'id' => 'Perlengkapan Hewan Peliharaan',
                'children' => [
                    // =========================================================================
                    // 1. ANJING (DOGS)
                    // =========================================================================
                    [
                        'en' => 'Dogs',
                        'id' => 'Anjing',
                        'children' => [
                            [
                                'en' => 'Dog Food & Treats',
                                'id' => 'Makanan & Camilan Anjing',
                                'children' => [
                                    ['en' => 'Dry Dog Food', 'id' => 'Makanan Kering Anjing (Dry Food)'],
                                    ['en' => 'Wet Dog Food', 'id' => 'Makanan Basah Anjing (Wet Food)'],
                                    ['en' => 'Freeze-Dried Dog Food', 'id' => 'Makanan Anjing Freeze-Dried'],
                                    ['en' => 'Puppy Milk Replacers', 'id' => 'Susu Anak Anjing'],
                                    ['en' => 'Dental Chews', 'id' => 'Camilan Pembersih Gigi Anjing'],
                                    ['en' => 'Training Treats', 'id' => 'Camilan Latih Anjing'],
                                    ['en' => 'Dog Biscuits', 'id' => 'Biskuit Anjing'],
                                    ['en' => 'Dog Supplements', 'id' => 'Suplemen & Vitamin Anjing'],
                                ],
                            ],
                            [
                                'en' => 'Dog Toys',
                                'id' => 'Mainan Anjing',
                                'children' => [
                                    ['en' => 'Chew Toys', 'id' => 'Mainan Gigit Anjing'],
                                    ['en' => 'Plush Dog Toys', 'id' => 'Boneka Anjing'],
                                    ['en' => 'Rope Toys', 'id' => 'Mainan Tali Anjing'],
                                    ['en' => 'Interactive Puzzle Toys', 'id' => 'Mainan Edukasi Anjing'],
                                    ['en' => 'Fetch Balls', 'id' => 'Bola Lempar Anjing'],
                                ],
                            ],
                            [
                                'en' => 'Collars, Harnesses & Leashes',
                                'id' => 'Kalung, Harness & Tali Tuntun Anjing',
                                'children' => [
                                    ['en' => 'Dog Collars', 'id' => 'Kalung Anjing'],
                                    ['en' => 'Dog Harnesses', 'id' => 'Harness Anjing'],
                                    ['en' => 'Dog Leashes', 'id' => 'Tali Tuntun Anjing'],
                                    ['en' => 'Retractable Leashes', 'id' => 'Tali Tuntun Tarik (Retractable)'],
                                    ['en' => 'Dog Muzzles', 'id' => 'Brongsong Mulut Anjing'],
                                ],
                            ],
                            [
                                'en' => 'Dog Beds, Crates & Carriers',
                                'id' => 'Kasur, Kandang & Tas Anjing',
                                'children' => [
                                    ['en' => 'Dog Beds', 'id' => 'Kasur Anjing'],
                                    ['en' => 'Dog Crates', 'id' => 'Kandang Besi Anjing'],
                                    ['en' => 'Dog Carriers', 'id' => 'Tas / Pet Cargo Anjing'],
                                    ['en' => 'Dog Strollers', 'id' => 'Stroller Anjing'],
                                    ['en' => 'Pet Playpens', 'id' => 'Pagar Bermain Anjing'],
                                ],
                            ],
                            [
                                'en' => 'Dog Feeding & Watering',
                                'id' => 'Tempat Makan & Minum Anjing',
                                'children' => [
                                    ['en' => 'Dog Bowls', 'id' => 'Mangkuk Makan Anjing'],
                                    ['en' => 'Slow Feeder Bowls', 'id' => 'Mangkuk Anti-Tersedak (Slow Feeder)'],
                                    ['en' => 'Automatic Dog Feeders', 'id' => 'Dispenser Makan Otomatis Anjing'],
                                    ['en' => 'Dog Water Fountains', 'id' => 'Dispenser Minum Air Mengalir Anjing'],
                                ],
                            ],
                            [
                                'en' => 'Dog Grooming & Health',
                                'id' => 'Perawatan & Kesehatan Anjing',
                                'children' => [
                                    ['en' => 'Dog Shampoos', 'id' => 'Sampo Anjing'],
                                    ['en' => 'Dog Conditioners', 'id' => 'Kondisioner Anjing'],
                                    ['en' => 'Dog Brushes', 'id' => 'Sisir Anjing'],
                                    ['en' => 'Dog Nail Clippers', 'id' => 'Gunting Kuku Anjing'],
                                    ['en' => 'Pet Hair Clippers', 'id' => 'Alat Cukur Bulu Anjing'],
                                    ['en' => 'Flea & Tick Treatments', 'id' => 'Obat Kutu Anjing'],
                                    ['en' => 'Pee Pads', 'id' => 'Underpad / Alas Pipis Anjing'],
                                    ['en' => 'Poop Bags', 'id' => 'Kantong Kotoran Anjing'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 2. KUCING (CATS)
                    // =========================================================================
                    [
                        'en' => 'Cats',
                        'id' => 'Kucing',
                        'children' => [
                            [
                                'en' => 'Cat Food & Treats',
                                'id' => 'Makanan & Camilan Kucing',
                                'children' => [
                                    ['en' => 'Dry Cat Food', 'id' => 'Makanan Kering Kucing (Dry Food)'],
                                    ['en' => 'Wet Cat Food', 'id' => 'Makanan Basah Kucing (Wet Food)'],
                                    ['en' => 'Kitten Milk Replacers', 'id' => 'Susu Anak Kucing'],
                                    ['en' => 'Creamy Cat Treats', 'id' => 'Snack Kucing Cair (Creamy)'],
                                    ['en' => 'Freeze-Dried Cat Treats', 'id' => 'Snack Kucing Freeze-Dried'],
                                    ['en' => 'Catnip', 'id' => 'Catnip'],
                                    ['en' => 'Cat Supplements', 'id' => 'Suplemen & Vitamin Kucing'],
                                ],
                            ],
                            [
                                'en' => 'Litter & Litter Boxes',
                                'id' => 'Pasir & Kotak Pasir Kucing',
                                'children' => [
                                    ['en' => 'Bentonite Cat Litter', 'id' => 'Pasir Kucing Bentonite'],
                                    ['en' => 'Tofu Cat Litter', 'id' => 'Pasir Kucing Tofu'],
                                    ['en' => 'Silica Cat Litter', 'id' => 'Pasir Kucing Silika'],
                                    ['en' => 'Wood Pellet Litter', 'id' => 'Pasir Kucing Kayu (Wood Pellet)'],
                                    ['en' => 'Open Litter Boxes', 'id' => 'Kotak Pasir Terbuka'],
                                    ['en' => 'Hooded Litter Boxes', 'id' => 'Kotak Pasir Tertutup'],
                                    ['en' => 'Automatic Litter Boxes', 'id' => 'Kotak Pasir Otomatis (Smart Litter Box)'],
                                    ['en' => 'Litter Scoops', 'id' => 'Serokan Pasir Kucing'],
                                    ['en' => 'Litter Mats', 'id' => 'Alas Kotak Pasir'],
                                ],
                            ],
                            [
                                'en' => 'Cat Furniture & Scratchers',
                                'id' => 'Furnitur & Garukan Kucing',
                                'children' => [
                                    ['en' => 'Cat Trees', 'id' => 'Cat Tree / Menara Kucing'],
                                    ['en' => 'Scratching Posts', 'id' => 'Tiang Garukan Kucing'],
                                    ['en' => 'Cardboard Scratchers', 'id' => 'Garukan Kucing Kardus'],
                                    ['en' => 'Cat Window Perches', 'id' => 'Hammock Jendela Kucing'],
                                    ['en' => 'Cat Beds', 'id' => 'Kasur Kucing'],
                                ],
                            ],
                            [
                                'en' => 'Cat Toys',
                                'id' => 'Mainan Kucing',
                                'children' => [
                                    ['en' => 'Feather Wands', 'id' => 'Mainan Pancingan Bulu'],
                                    ['en' => 'Laser Pointers', 'id' => 'Mainan Laser Kucing'],
                                    ['en' => 'Cat Tunnels', 'id' => 'Terowongan Kucing'],
                                    ['en' => 'Interactive Cat Toys', 'id' => 'Mainan Elektrik / Interaktif Kucing'],
                                    ['en' => 'Plush Cat Toys', 'id' => 'Boneka Kucing'],
                                ],
                            ],
                            [
                                'en' => 'Cat Feeding, Carriers & Grooming',
                                'id' => 'Makan, Kandang & Perawatan Kucing',
                                'children' => [
                                    ['en' => 'Cat Bowls', 'id' => 'Mangkuk Makan Kucing'],
                                    ['en' => 'Automatic Cat Feeders', 'id' => 'Dispenser Makan Otomatis Kucing'],
                                    ['en' => 'Cat Water Fountains', 'id' => 'Dispenser Minum Kucing'],
                                    ['en' => 'Cat Carriers', 'id' => 'Tas / Astronot / Pet Cargo Kucing'],
                                    ['en' => 'Cat Collars', 'id' => 'Kalung Kucing'],
                                    ['en' => 'Cat Harnesses', 'id' => 'Harness Kucing'],
                                    ['en' => 'Cat Shampoos', 'id' => 'Sampo Kucing'],
                                    ['en' => 'Cat Brushes', 'id' => 'Sisir Bulu Kucing'],
                                    ['en' => 'Cat Nail Clippers', 'id' => 'Gunting Kuku Kucing'],
                                    ['en' => 'Flea & Tick Treatments', 'id' => 'Obat Kutu Kucing'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 3. IKAN & AKUATIK (FISH & AQUATICS)
                    // =========================================================================
                    [
                        'en' => 'Fish & Aquatics',
                        'id' => 'Ikan & Akuarium',
                        'children' => [
                            [
                                'en' => 'Aquariums & Tanks',
                                'id' => 'Akuarium & Tangki',
                                'children' => [
                                    ['en' => 'Glass Aquariums', 'id' => 'Akuarium Kaca'],
                                    ['en' => 'Acrylic Aquariums', 'id' => 'Akuarium Akrilik'],
                                    ['en' => 'Aquarium Stands', 'id' => 'Rak / Meja Akuarium'],
                                    ['en' => 'Aquarium Lids', 'id' => 'Tutup Akuarium'],
                                ],
                            ],
                            [
                                'en' => 'Filtration, Pumps & Lighting',
                                'id' => 'Filter, Pompa & Lampu Akuarium',
                                'children' => [
                                    ['en' => 'Hang-On-Back Filters', 'id' => 'Filter Gantung (HOB)'],
                                    ['en' => 'Canister Filters', 'id' => 'Filter Canister'],
                                    ['en' => 'Internal Filters', 'id' => 'Filter Internal'],
                                    ['en' => 'Air Pumps', 'id' => 'Aerator / Pompa Udara'],
                                    ['en' => 'Water Pumps', 'id' => 'Pompa Celup Akuarium'],
                                    ['en' => 'Aquarium Heaters', 'id' => 'Heater Akuarium'],
                                    ['en' => 'Aquarium Chillers', 'id' => 'Chiller Akuarium'],
                                    ['en' => 'Aquarium LED Lights', 'id' => 'Lampu LED Akuarium'],
                                    ['en' => 'UV Sterilizers', 'id' => 'Lampu UV Sterilizer'],
                                ],
                            ],
                            [
                                'en' => 'Fish Food & Water Care',
                                'id' => 'Pakan Ikan & Perawatan Air',
                                'children' => [
                                    ['en' => 'Fish Pellets', 'id' => 'Pelet Ikan'],
                                    ['en' => 'Fish Flakes', 'id' => 'Pakan Ikan Serpih (Flakes)'],
                                    ['en' => 'Freeze-Dried Fish Food', 'id' => 'Pakan Ikan Freeze-Dried'],
                                    ['en' => 'Automatic Fish Feeders', 'id' => 'Alat Pakan Ikan Otomatis'],
                                    ['en' => 'Water Conditioners', 'id' => 'Kondisioner Air / Anti Klorin'],
                                    ['en' => 'Water Test Kits', 'id' => 'Alat Tes pH & Kualitas Air'],
                                    ['en' => 'Filter Media', 'id' => 'Media Filter Akuarium'],
                                ],
                            ],
                            [
                                'en' => 'Aquascaping & Maintenance',
                                'id' => 'Aquascape & Perawatan Akuarium',
                                'children' => [
                                    ['en' => 'Aquarium Substrates', 'id' => 'Pasir & Soil Aquascape'],
                                    ['en' => 'CO2 Systems', 'id' => 'Tabung & Sistem CO2 Aquascape'],
                                    ['en' => 'Aquarium Driftwood', 'id' => 'Kayu Aquascape'],
                                    ['en' => 'Aquarium Gravel Vacuums', 'id' => 'Sifon / Penyedot Kotoran Akuarium'],
                                    ['en' => 'Algae Scrapers', 'id' => 'Pembersih Kaca Akuarium'],
                                    ['en' => 'Fish Nets', 'id' => 'Serokan Ikan'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 4. BURUNG (BIRDS)
                    // =========================================================================
                    [
                        'en' => 'Birds',
                        'id' => 'Burung',
                        'children' => [
                            [
                                'en' => 'Bird Food & Supplements',
                                'id' => 'Pakan & Vitamin Burung',
                                'children' => [
                                    ['en' => 'Bird Seed Mixes', 'id' => 'Pakan Biji-bijian Burung'],
                                    ['en' => 'Bird Pellets', 'id' => 'Voer / Pelet Burung'],
                                    ['en' => 'Bird Treats', 'id' => 'Camilan Burung'],
                                    ['en' => 'Bird Supplements', 'id' => 'Vitamin & Suplemen Burung'],
                                ],
                            ],
                            [
                                'en' => 'Bird Cages & Accessories',
                                'id' => 'Sangkar & Aksesori Burung',
                                'children' => [
                                    ['en' => 'Bird Cages', 'id' => 'Sangkar Burung'],
                                    ['en' => 'Bird Cage Covers', 'id' => 'Krodong Sangkar Burung'],
                                    ['en' => 'Bird Perches', 'id' => 'Tangkringan Burung'],
                                    ['en' => 'Bird Feeders', 'id' => 'Tempat Makan Burung (Cepuk)'],
                                    ['en' => 'Bird Baths', 'id' => 'Bak Mandi Burung'],
                                    ['en' => 'Bird Toys', 'id' => 'Mainan Burung'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 5. HEWAN KECIL (SMALL ANIMALS - HAMSTER, KELINCI, MARMUT, DLL.)
                    // =========================================================================
                    [
                        'en' => 'Small Animals',
                        'id' => 'Hewan Kecil',
                        'children' => [
                            [
                                'en' => 'Small Animal Food & Hay',
                                'id' => 'Pakan & Jerami Hewan Kecil',
                                'children' => [
                                    ['en' => 'Rabbit Pellets', 'id' => 'Pelet Kelinci'],
                                    ['en' => 'Hamster Food', 'id' => 'Pakan Hamster'],
                                    ['en' => 'Guinea Pig Food', 'id' => 'Pakan Marmut'],
                                    ['en' => 'Timothy Hay', 'id' => 'Rumput Hay (Timothy Hay)'],
                                    ['en' => 'Small Animal Treats', 'id' => 'Camilan Hewan Kecil'],
                                ],
                            ],
                            [
                                'en' => 'Habitats, Bedding & Toys',
                                'id' => 'Kandang, Alas & Mainan Hewan Kecil',
                                'children' => [
                                    ['en' => 'Small Animal Cages', 'id' => 'Kandang Hamster / Kelinci'],
                                    ['en' => 'Paper Bedding', 'id' => 'Alas Kandang Kertas'],
                                    ['en' => 'Wood Shavings Bedding', 'id' => 'Serbuk Kayu Alas Kandang'],
                                    ['en' => 'Hamster Wheels', 'id' => 'Roda Lari Hamster'],
                                    ['en' => 'Small Animal Hideouts', 'id' => 'Rumah-rumahan Hamster / Kelinci'],
                                    ['en' => 'Water Bottles', 'id' => 'Botol Minum Gantung'],
                                ],
                            ],
                        ],
                    ],

                    // =========================================================================
                    // 6. REPTIL & AMFIBI (REPTILES & AMPHIBIANS)
                    // =========================================================================
                    [
                        'en' => 'Reptiles & Amphibians',
                        'id' => 'Reptil & Amfibi',
                        'children' => [
                            [
                                'en' => 'Terrariums & Environment',
                                'id' => 'Kandang Terrarium & Lingkungan',
                                'children' => [
                                    ['en' => 'Reptile Terrariums', 'id' => 'Terrarium / Kandang Reptil'],
                                    ['en' => 'Reptile Substrates', 'id' => 'Alas Kandang / Substrat Reptil'],
                                    ['en' => 'UVB Heat Bulbs', 'id' => 'Lampu UVB & Pemanas Reptil'],
                                    ['en' => 'Reptile Heat Mats', 'id' => 'Alas Pemanas (Heat Mat)'],
                                    ['en' => 'Hygrometers & Thermometers', 'id' => 'Alat Ukur Suhu & Kelembapan'],
                                    ['en' => 'Reptile Hide Caves', 'id' => 'Gua Sembunyi Reptil'],
                                ],
                            ],
                            [
                                'en' => 'Reptile Food & Care',
                                'id' => 'Pakan & Perawatan Reptil',
                                'children' => [
                                    ['en' => 'Turtle Pellets', 'id' => 'Pelet Kura-Kura'],
                                    ['en' => 'Reptile Powder Food', 'id' => 'Pakan Bubuk Reptil (Gecko/Iguana)'],
                                    ['en' => 'Calcium Supplements', 'id' => 'Suplemen Kalsium Reptil'],
                                    ['en' => 'Feeding Tongs', 'id' => 'Pinset Pakan Reptil'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($taxonomy as $rootOrder => $rootData) {
            $root = $this->saveCategory($rootData, null, $rootOrder + 1);

            foreach ($rootData['children'] as $childOrder => $childData) {
                $child = $this->saveCategory($childData, $root->id, $childOrder + 1);

                foreach (($childData['children'] ?? []) as $leafOrder => $leafData) {
                    $this->saveCategory($leafData, $child->id, $leafOrder + 1);
                }
            }
        }
    }

    private function saveCategory(array $data, ?int $parentId, int $sortOrder): Category
    {
        $name = [
            'en' => $data['en'],
            'id' => $data['id'],
        ];

        $slug = Str::slug($data['en']);

        return Category::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'parent_id' => $parentId,
                'sort_order' => $sortOrder,
                'is_active' => true,
            ]
        );
    }
}
