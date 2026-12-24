<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeGroup;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NewAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $selectOptions = [
            // Smartphones
            'build_material' => [
                ['value' => 'glass', 'label' => ['en' => 'Glass', 'id' => 'Kaca']],
                ['value' => 'aluminum', 'label' => ['en' => 'Aluminum', 'id' => 'Aluminium']],
                ['value' => 'stainless_steel', 'label' => ['en' => 'Stainless steel', 'id' => 'Baja tahan karat']],
                ['value' => 'titanium', 'label' => ['en' => 'Titanium', 'id' => 'Titanium']],
                ['value' => 'plastic', 'label' => ['en' => 'Plastic', 'id' => 'Plastik']],
                ['value' => 'leather', 'label' => ['en' => 'Leather', 'id' => 'Kulit']],
            ],
            'water_resistance' => [
                ['value' => 'none', 'label' => ['en' => 'None', 'id' => 'Tidak ada']],
                ['value' => 'ip54', 'label' => ['en' => 'IP54', 'id' => 'IP54']],
                ['value' => 'ip65', 'label' => ['en' => 'IP65', 'id' => 'IP65']],
                ['value' => 'ip67', 'label' => ['en' => 'IP67', 'id' => 'IP67']],
                ['value' => 'ip68', 'label' => ['en' => 'IP68', 'id' => 'IP68']],
                ['value' => 'ip69', 'label' => ['en' => 'IP69', 'id' => 'IP69']],
            ],
            'display_type' => [
                ['value' => 'ips_lcd', 'label' => ['en' => 'IPS LCD', 'id' => 'IPS LCD']],
                ['value' => 'tft_lcd', 'label' => ['en' => 'TFT LCD', 'id' => 'TFT LCD']],
                ['value' => 'oled', 'label' => ['en' => 'OLED', 'id' => 'OLED']],
                ['value' => 'amoled', 'label' => ['en' => 'AMOLED', 'id' => 'AMOLED']],
                ['value' => 'super_amoled', 'label' => ['en' => 'Super AMOLED', 'id' => 'Super AMOLED']],
                ['value' => 'dynamic_amoled', 'label' => ['en' => 'Dynamic AMOLED', 'id' => 'Dynamic AMOLED']],
                ['value' => 'ltpo_amoled', 'label' => ['en' => 'LTPO AMOLED', 'id' => 'LTPO AMOLED']],
            ],

            // Laptops / Computers
            'laptop_material' => [
                ['value' => 'plastic', 'label' => ['en' => 'Plastic', 'id' => 'Plastik']],
                ['value' => 'aluminum', 'label' => ['en' => 'Aluminum', 'id' => 'Aluminium']],
                ['value' => 'magnesium_alloy', 'label' => ['en' => 'Magnesium alloy', 'id' => 'Paduan magnesium']],
                ['value' => 'carbon_fiber', 'label' => ['en' => 'Carbon fiber', 'id' => 'Serat karbon']],
                ['value' => 'stainless_steel', 'label' => ['en' => 'Stainless steel', 'id' => 'Baja tahan karat']],
            ],
            'laptop_panel_type' => [
                ['value' => 'ips', 'label' => ['en' => 'IPS', 'id' => 'IPS']],
                ['value' => 'tn', 'label' => ['en' => 'TN', 'id' => 'TN']],
                ['value' => 'va', 'label' => ['en' => 'VA', 'id' => 'VA']],
                ['value' => 'oled', 'label' => ['en' => 'OLED', 'id' => 'OLED']],
                ['value' => 'amoled', 'label' => ['en' => 'AMOLED', 'id' => 'AMOLED']],
                ['value' => 'mini_led', 'label' => ['en' => 'Mini LED', 'id' => 'Mini LED']],
            ],
            'graphics_type' => [
                ['value' => 'integrated', 'label' => ['en' => 'Integrated graphics', 'id' => 'Grafis terintegrasi']],
                ['value' => 'dedicated', 'label' => ['en' => 'Dedicated graphics', 'id' => 'Grafis diskrit']],
                ['value' => 'hybrid', 'label' => ['en' => 'Hybrid graphics', 'id' => 'Grafis hybrid']],
            ],
            'storage_type' => [
                ['value' => 'hdd', 'label' => ['en' => 'HDD', 'id' => 'HDD']],
                ['value' => 'sata_ssd', 'label' => ['en' => 'SATA SSD', 'id' => 'SATA SSD']],
                ['value' => 'nvme_ssd', 'label' => ['en' => 'NVMe SSD', 'id' => 'NVMe SSD']],
                ['value' => 'emmc', 'label' => ['en' => 'eMMC', 'id' => 'eMMC']],
            ],
            'ram_type' => [
                ['value' => 'ddr4', 'label' => ['en' => 'DDR4', 'id' => 'DDR4']],
                ['value' => 'ddr5', 'label' => ['en' => 'DDR5', 'id' => 'DDR5']],
                ['value' => 'lpddr4x', 'label' => ['en' => 'LPDDR4X', 'id' => 'LPDDR4X']],
                ['value' => 'lpddr5', 'label' => ['en' => 'LPDDR5', 'id' => 'LPDDR5']],
                ['value' => 'lpddr5x', 'label' => ['en' => 'LPDDR5X', 'id' => 'LPDDR5X']],
            ],

            // Headphones & Earbuds
            'headphone_type' => [
                ['value' => 'over_ear', 'label' => ['en' => 'Over-ear', 'id' => 'Over-ear']],
                ['value' => 'on_ear', 'label' => ['en' => 'On-ear', 'id' => 'On-ear']],
                ['value' => 'in_ear', 'label' => ['en' => 'In-ear', 'id' => 'In-ear']],
                ['value' => 'earbuds', 'label' => ['en' => 'Earbuds', 'id' => 'Earbuds']],
                ['value' => 'open_ear', 'label' => ['en' => 'Open-ear', 'id' => 'Open-ear']],
                ['value' => 'bone_conduction', 'label' => ['en' => 'Bone conduction', 'id' => 'Konduksi tulang']],
            ],

            // Televisions & Monitors
            'tv_panel_type' => [
                ['value' => 'led', 'label' => ['en' => 'LED', 'id' => 'LED']],
                ['value' => 'qled', 'label' => ['en' => 'QLED', 'id' => 'QLED']],
                ['value' => 'neo_qled', 'label' => ['en' => 'Neo QLED', 'id' => 'Neo QLED']],
                ['value' => 'oled', 'label' => ['en' => 'OLED', 'id' => 'OLED']],
                ['value' => 'qd_oled', 'label' => ['en' => 'QD-OLED', 'id' => 'QD-OLED']],
                ['value' => 'mini_led', 'label' => ['en' => 'Mini LED', 'id' => 'Mini LED']],
            ],

            // Digital Cameras
            'camera_sensor_type' => [
                ['value' => 'full_frame', 'label' => ['en' => 'Full-frame', 'id' => 'Full-frame']],
                ['value' => 'aps_c', 'label' => ['en' => 'APS-C', 'id' => 'APS-C']],
                ['value' => 'micro_four_thirds', 'label' => ['en' => 'Micro Four Thirds', 'id' => 'Micro Four Thirds']],
                ['value' => 'one_inch', 'label' => ['en' => '1-inch', 'id' => '1 inci']],
                ['value' => 'medium_format', 'label' => ['en' => 'Medium format', 'id' => 'Medium format']],
            ],

            // Smartwatches & Fitness Trackers
            'watch_display_type' => [
                ['value' => 'amoled', 'label' => ['en' => 'AMOLED', 'id' => 'AMOLED']],
                ['value' => 'oled', 'label' => ['en' => 'OLED', 'id' => 'OLED']],
                ['value' => 'lcd', 'label' => ['en' => 'LCD', 'id' => 'LCD']],
                ['value' => 'transflective', 'label' => ['en' => 'Transflective', 'id' => 'Transflective']],
                ['value' => 'memory_lcd', 'label' => ['en' => 'Memory LCD', 'id' => 'Memory LCD']],
                ['value' => 'e_ink', 'label' => ['en' => 'E-Ink', 'id' => 'E-Ink']],
            ],

            // Refrigerators & Freezers
            'fridge_door_type' => [
                ['value' => 'single_door', 'label' => ['en' => 'Single door', 'id' => 'Satu pintu']],
                ['value' => 'double_door', 'label' => ['en' => 'Double door', 'id' => 'Dua pintu']],
                ['value' => 'side_by_side', 'label' => ['en' => 'Side-by-side', 'id' => 'Side-by-side']],
                ['value' => 'french_door', 'label' => ['en' => 'French door', 'id' => 'French door']],
                ['value' => 'multi_door', 'label' => ['en' => 'Multi-door', 'id' => 'Multi-pintu']],
                ['value' => 'chest_freezer', 'label' => ['en' => 'Chest freezer', 'id' => 'Freezer box']],
                ['value' => 'upright_freezer', 'label' => ['en' => 'Upright freezer', 'id' => 'Freezer tegak']],
            ],
            'fridge_cooling_system' => [
                ['value' => 'direct_cool', 'label' => ['en' => 'Direct cooling', 'id' => 'Pendinginan langsung']],
                ['value' => 'no_frost', 'label' => ['en' => 'No Frost', 'id' => 'Tanpa bunga es']],
                ['value' => 'multi_air_flow', 'label' => ['en' => 'Multi Air Flow', 'id' => 'Multi Air Flow']],
                ['value' => 'dual_cooling', 'label' => ['en' => 'Dual Cooling', 'id' => 'Pendinginan ganda']],
            ],

            // Washing Machines
            'washer_type' => [
                ['value' => 'front_load', 'label' => ['en' => 'Front load', 'id' => 'Bukaan depan']],
                ['value' => 'top_load', 'label' => ['en' => 'Top load', 'id' => 'Bukaan atas']],
                ['value' => 'twin_tub', 'label' => ['en' => 'Twin tub', 'id' => 'Dua tabung']],
                ['value' => 'washer_dryer', 'label' => ['en' => 'Washer dryer', 'id' => 'Mesin cuci dan pengering']],
            ],

            // Automotive Care
            'car_care_form' => [
                ['value' => 'liquid', 'label' => ['en' => 'Liquid', 'id' => 'Cair']],
                ['value' => 'paste', 'label' => ['en' => 'Paste', 'id' => 'Pasta']],
                ['value' => 'spray', 'label' => ['en' => 'Spray', 'id' => 'Semprot']],
                ['value' => 'foam', 'label' => ['en' => 'Foam / Snow', 'id' => 'Busa / Salju']],
            ],
            'brake_material' => [
                ['value' => 'ceramic', 'label' => ['en' => 'Ceramic', 'id' => 'Keramik']],
                ['value' => 'semi_metallic', 'label' => ['en' => 'Semi-metallic', 'id' => 'Semi-metalik']],
                ['value' => 'organic_nao', 'label' => ['en' => 'Organic (NAO)', 'id' => 'Organik (NAO)']],
                ['value' => 'cast_iron', 'label' => ['en' => 'Cast iron', 'id' => 'Besi cor']],
                ['value' => 'carbon_ceramic', 'label' => ['en' => 'Carbon ceramic', 'id' => 'Karbon keramik']],
            ],
        ];

        $smartphoneAttrs = [
            'Design' => [
                ['weight', 'weight', 'berat', 'Weight', 'Berat', 'g', 'number', true, true],
                ['height', 'height', 'tinggi', 'Height', 'Tinggi', 'mm', 'number', true, true],
                ['width', 'width', 'lebar', 'Width', 'Lebar', 'mm', 'number', true, true],
                ['thickness', 'thickness', 'ketebalan', 'Thickness', 'Ketebalan', 'mm', 'number', true, true],
                ['build_material', 'build material', 'material bodi', 'Build material', 'Material bodi', null, 'select', true, true],
                ['water_resistance', 'water resistance', 'ketahanan air', 'Water resistance', 'Ketahanan air', null, 'select', true, true],
            ],
            'Display' => [
                ['screen_size', 'screen size', 'ukuran layar', 'Screen size', 'Ukuran layar', 'inch', 'number', true, true],
                ['display_type', 'display type', 'jenis layar', 'Display type', 'Jenis layar', null, 'select', true, true],
                ['resolution', 'resolution', 'resolusi', 'Resolution', 'Resolusi', null, 'text', true, true],
                ['refresh_rate', 'refresh rate', 'refresh rate', 'Refresh rate', 'Refresh rate', 'Hz', 'number', true, true],
                ['peak_brightness', 'peak brightness', 'kecerahan puncak', 'Peak brightness', 'Kecerahan puncak', 'nits', 'number', true, true],
                ['screen_protection', 'screen protection', 'perlindungan layar', 'Screen protection', 'Perlindungan layar', null, 'text', false, true],
            ],
            'Performance' => [
                ['processor', 'processor', 'prosesor', 'Processor', 'Prosesor', null, 'text', true, true],
                ['cpu_cores', 'cpu cores', 'inti CPU', 'CPU cores', 'Inti CPU', null, 'number', true, true],
                ['cpu_frequency', 'cpu frequency', 'frekuensi CPU', 'CPU frequency', 'Frekuensi CPU', 'GHz', 'number', true, true],
                ['gpu', 'gpu', 'GPU', 'GPU', 'GPU', null, 'text', true, true],
            ],
            'Memory' => [
                ['ram', 'ram', 'RAM', 'RAM', 'RAM', 'GB', 'number', true, true],
                ['internal_storage', 'internal storage', 'penyimpanan internal', 'Internal storage', 'Penyimpanan internal', 'GB', 'number', true, true],
                ['expandable_storage', 'expandable storage', 'penyimpanan tambahan', 'Expandable storage', 'Penyimpanan tambahan', null, 'boolean', true, true],
            ],
            'Cameras' => [
                ['main_camera_resolution', 'main camera resolution', 'resolusi kamera utama', 'Main camera resolution', 'Resolusi kamera utama', 'MP', 'number', true, true],
                ['ultrawide_camera', 'ultrawide camera', 'kamera ultrawide', 'Ultrawide camera', 'Kamera ultrawide', null, 'boolean', true, true],
                ['telephoto_camera', 'telephoto camera', 'kamera telefoto', 'Telephoto camera', 'Kamera telefoto', null, 'boolean', true, true],
                ['optical_zoom', 'optical zoom', 'zoom optik', 'Optical zoom', 'Zoom optik', 'x', 'number', true, true],
                ['front_camera_resolution', 'front camera resolution', 'resolusi kamera depan', 'Front camera resolution', 'Resolusi kamera depan', 'MP', 'number', true, true],
                ['max_video_resolution', 'max video resolution', 'resolusi video maksimum', 'Max video resolution', 'Resolusi video maksimum', null, 'text', true, true],
            ],
            'Battery' => [
                ['battery_capacity', 'battery capacity', 'kapasitas baterai', 'Battery capacity', 'Kapasitas baterai', 'mAh', 'number', true, true],
                ['wired_charging', 'wired charging', 'pengisian kabel', 'Wired charging', 'Pengisian kabel', 'W', 'number', true, true],
                ['wireless_charging', 'wireless charging', 'pengisian nirkabel', 'Wireless charging', 'Pengisian nirkabel', null, 'boolean', true, true],
                ['battery_removable', 'removable battery', 'baterai dapat dilepas', 'Removable battery', 'Baterai dapat dilepas', null, 'boolean', false, true],
            ],
            'Audio' => [
                ['stereo_speakers', 'stereo speakers', 'speaker stereo', 'Stereo speakers', 'Speaker stereo', null, 'boolean', true, true],
                ['headphone_jack', 'headphone jack', 'jack headphone', 'Headphone jack', 'Jack headphone', null, 'boolean', true, true],
            ],
            'Connectivity & Features' => [
                ['network_5g', '5G support', 'dukungan 5G', '5G support', 'Dukungan 5G', null, 'boolean', true, true],
                ['wifi_version', 'wifi version', 'versi Wi-Fi', 'Wi-Fi version', 'Versi Wi-Fi', null, 'text', true, true],
                ['bluetooth_version', 'bluetooth version', 'versi Bluetooth', 'Bluetooth version', 'Versi Bluetooth', null, 'text', true, true],
                ['nfc', 'NFC', 'NFC', 'NFC', 'NFC', null, 'boolean', true, true],
                ['usb_type', 'usb type', 'jenis USB', 'USB type', 'Jenis USB', null, 'text', true, true],
                ['fingerprint_sensor', 'fingerprint sensor', 'sensor sidik jari', 'Fingerprint sensor', 'Sensor sidik jari', null, 'boolean', true, true],
            ],
            'Software' => [
                ['operating_system', 'operating system', 'sistem operasi', 'Operating system', 'Sistem operasi', null, 'text', true, true],
                ['os_update_support', 'os update support', 'dukungan pembaruan OS', 'OS update support', 'Dukungan pembaruan OS', 'years', 'number', true, true],
            ],
        ];

        $laptopAttrs = [
            'Design & Mobility' => [
                ['laptop_weight', 'weight', 'berat', 'Weight', 'Berat', 'kg', 'number', true, true],
                ['laptop_thickness', 'thickness', 'ketebalan', 'Thickness', 'Ketebalan', 'mm', 'number', true, true],
                ['laptop_material', 'body material', 'material bodi', 'Body material', 'Material bodi', null, 'select', true, true],
            ],
            'Display' => [
                ['laptop_screen_size', 'screen size', 'ukuran layar', 'Screen size', 'Ukuran layar', 'inch', 'number', true, true],
                ['laptop_resolution', 'resolution', 'resolusi', 'Resolution', 'Resolusi', null, 'text', true, true],
                ['laptop_panel_type', 'panel type', 'jenis panel', 'Panel type', 'Jenis panel', null, 'select', true, true],
                ['laptop_refresh_rate', 'refresh rate', 'refresh rate', 'Refresh rate', 'Refresh rate', 'Hz', 'number', true, true],
                ['touchscreen', 'touchscreen', 'layar sentuh', 'Touchscreen', 'Layar sentuh', null, 'boolean', true, true],
            ],
            'Processor' => [
                ['laptop_processor', 'processor', 'prosesor', 'Processor', 'Prosesor', null, 'text', true, true],
                ['laptop_cpu_cores', 'cpu cores', 'inti CPU', 'CPU cores', 'Inti CPU', null, 'number', true, true],
                ['laptop_cpu_frequency', 'cpu frequency', 'frekuensi CPU', 'CPU frequency', 'Frekuensi CPU', 'GHz', 'number', true, true],
            ],
            'Graphics' => [
                ['graphics_type', 'graphics type', 'jenis grafis', 'Graphics type', 'Jenis grafis', null, 'select', true, true],
                ['graphics_processor', 'graphics processor', 'prosesor grafis', 'Graphics processor', 'Prosesor grafis', null, 'text', true, true],
                ['graphics_memory', 'graphics memory', 'memori grafis', 'Graphics memory', 'Memori grafis', 'GB', 'number', true, true],
            ],
            'Memory & Storage' => [
                ['laptop_ram', 'ram', 'RAM', 'RAM', 'RAM', 'GB', 'number', true, true],
                ['ram_type', 'ram type', 'jenis RAM', 'RAM type', 'Jenis RAM', null, 'select', true, true],
                ['laptop_storage', 'storage capacity', 'kapasitas penyimpanan', 'Storage capacity', 'Kapasitas penyimpanan', 'GB', 'number', true, true],
                ['storage_type', 'storage type', 'jenis penyimpanan', 'Storage type', 'Jenis penyimpanan', null, 'select', true, true],
            ],
            'Battery' => [
                ['laptop_battery_capacity', 'battery capacity', 'kapasitas baterai', 'Battery capacity', 'Kapasitas baterai', 'Wh', 'number', true, true],
                ['claimed_battery_life', 'claimed battery life', 'daya tahan baterai klaim', 'Claimed battery life', 'Daya tahan baterai klaim', 'hours', 'number', true, true],
            ],
            'Connectivity & Ports' => [
                ['laptop_wifi', 'wifi standard', 'standar Wi-Fi', 'Wi-Fi standard', 'Standar Wi-Fi', null, 'text', true, true],
                ['laptop_bluetooth', 'bluetooth version', 'versi Bluetooth', 'Bluetooth version', 'Versi Bluetooth', null, 'text', true, true],
                ['usb_c_ports', 'usb-c ports', 'port USB-C', 'USB-C ports', 'Port USB-C', null, 'number', true, true],
                ['hdmi_port', 'hdmi port', 'port HDMI', 'HDMI port', 'Port HDMI', null, 'boolean', true, true],
            ],
            'Features' => [
                ['backlit_keyboard', 'backlit keyboard', 'keyboard backlit', 'Backlit keyboard', 'Keyboard backlit', null, 'boolean', true, true],
                ['fingerprint_reader', 'fingerprint reader', 'pemindai sidik jari', 'Fingerprint reader', 'Pemindai sidik jari', null, 'boolean', true, true],
            ],
        ];

        $desktopSystemAttrs = [
            'Processor' => [
                ['pc_processor', 'processor', 'prosesor', 'Processor', 'Prosesor', null, 'text', true, true],
                ['pc_cpu_cores', 'cpu cores', 'inti CPU', 'CPU cores', 'Inti CPU', null, 'number', true, true],
            ],
            'Graphics' => [
                ['graphics_type', 'graphics type', 'jenis grafis', 'Graphics type', 'Jenis grafis', null, 'select', true, true],
                ['graphics_processor', 'graphics processor', 'prosesor grafis', 'Graphics processor', 'Prosesor grafis', null, 'text', true, true],
                ['graphics_memory', 'graphics memory', 'memori grafis', 'Graphics memory', 'Memori grafis', 'GB', 'number', true, true],
            ],
            'Memory & Storage' => [
                ['pc_ram', 'ram', 'RAM', 'RAM', 'RAM', 'GB', 'number', true, true],
                ['ram_type', 'ram type', 'jenis RAM', 'RAM type', 'Jenis RAM', null, 'select', true, true],
                ['pc_storage', 'storage capacity', 'kapasitas penyimpanan', 'Storage capacity', 'Kapasitas penyimpanan', 'GB', 'number', true, true],
                ['storage_type', 'storage type', 'jenis penyimpanan', 'Storage type', 'Jenis penyimpanan', null, 'select', true, true],
            ],
            'Connectivity' => [
                ['pc_wifi', 'wifi support', 'dukungan Wi-Fi', 'Wi-Fi support', 'Dukungan Wi-Fi', null, 'boolean', true, true],
                ['pc_ethernet', 'ethernet port', 'port ethernet', 'Ethernet port', 'Port ethernet', null, 'boolean', true, true],
            ],
            'Power & Cooling' => [
                ['psu_wattage', 'power supply wattage', 'daya PSU', 'Power supply wattage', 'Daya PSU', 'W', 'number', true, true],
                ['cooling_type', 'cooling type', 'jenis pendinginan', 'Cooling type', 'Jenis pendinginan', null, 'text', false, true],
            ],
            'Dimensions & Design' => [
                ['pc_volume', 'case volume', 'volume casing', 'Case volume', 'Volume casing', 'L', 'number', false, true],
                ['pc_weight', 'weight', 'berat', 'Weight', 'Berat', 'kg', 'number', true, true],
            ],
        ];

        $componentAttrs = [
            'Core Specifications' => [
                ['comp_model', 'model', 'model', 'Model', 'Model', null, 'text', true, true],
                ['comp_socket_or_slot', 'socket / slot', 'soket / slot', 'Socket / Slot', 'Soket / Slot', null, 'text', true, true],
                ['comp_architecture', 'architecture', 'arsitektur', 'Architecture', 'Arsitektur', null, 'text', false, true],
            ],
            'Performance' => [
                ['comp_clock_speed', 'clock speed', 'kecepatan clock', 'Clock speed', 'Kecepatan clock', 'MHz', 'number', true, true],
                ['comp_capacity', 'capacity / cores', 'kapasitas / inti', 'Capacity / Cores', 'Kapasitas / Inti', null, 'number', true, true],
            ],
            'Power & Thermals' => [
                ['comp_tdp', 'TDP', 'TDP', 'TDP', 'TDP', 'W', 'number', true, true],
            ],
            'Connectivity & Compatibility' => [
                ['comp_interface', 'interface', 'antarmuka', 'Interface', 'Antarmuka', null, 'text', true, true],
                ['comp_memory_support', 'memory support', 'dukungan memori', 'Memory support', 'Dukungan memori', null, 'text', false, true],
            ],
        ];

        $headphoneAttrs = [
            'Design & Comfort' => [
                ['headphone_type', 'headphone type', 'jenis headphone', 'Headphone type', 'Jenis headphone', null, 'select', true, true],
                ['headphone_weight', 'weight', 'berat', 'Weight', 'Berat', 'g', 'number', true, true],
                ['foldable', 'foldable design', 'desain lipat', 'Foldable design', 'Desain lipat', null, 'boolean', true, true],
                ['headphone_water_resistance', 'water resistance', 'ketahanan air', 'Water resistance', 'Ketahanan air', null, 'text', true, true],
            ],
            'Sound Quality' => [
                ['driver_size', 'driver size', 'ukuran driver', 'Driver size', 'Ukuran driver', 'mm', 'number', true, true],
                ['frequency_response', 'frequency response', 'respons frekuensi', 'Frequency response', 'Respons frekuensi', 'Hz', 'text', false, true],
                ['impedance', 'impedance', 'impedansi', 'Impedance', 'Impedance', 'ohm', 'number', false, true],
            ],
            'Noise Cancellation' => [
                ['active_noise_cancellation', 'active noise cancellation', 'peredam bising aktif', 'Active noise cancellation', 'Peredam bising aktif', null, 'boolean', true, true],
                ['transparency_mode', 'transparency mode', 'mode transparansi', 'Transparency mode', 'Mode transparansi', null, 'boolean', true, true],
            ],
            'Battery' => [
                ['headphone_battery_life', 'battery life', 'daya tahan baterai', 'Battery life', 'Daya tahan baterai', 'hours', 'number', true, true],
                ['charging_case_battery', 'charging case battery', 'baterai casing pengisi daya', 'Charging case battery', 'Baterai casing pengisi daya', 'hours', 'number', true, true],
                ['headphone_charging_time', 'charging time', 'waktu pengisian', 'Charging time', 'Waktu pengisian', 'minutes', 'number', false, true],
            ],
            'Connectivity' => [
                ['headphone_bluetooth', 'bluetooth version', 'versi Bluetooth', 'Bluetooth version', 'Versi Bluetooth', null, 'text', true, true],
                ['multipoint_connection', 'multipoint connection', 'koneksi multipoint', 'Multipoint connection', 'Koneksi multipoint', null, 'boolean', true, true],
                ['headphone_codec', 'supported audio codecs', 'codec audio yang didukung', 'Supported audio codecs', 'Codec audio yang didukung', null, 'text', false, true],
            ],
            'Microphone & Controls' => [
                ['built_in_mic', 'built-in microphone', 'mikrofon bawaan', 'Built-in microphone', 'Mikrofon bawaan', null, 'boolean', true, true],
                ['touch_controls', 'touch controls', 'kontrol sentuh', 'Touch controls', 'Kontrol sentuh', null, 'boolean', true, true],
            ],
            'Features' => [
                ['app_support', 'companion app', 'aplikasi pendamping', 'Companion app', 'Aplikasi pendamping', null, 'boolean', false, true],
            ],
        ];

        $tvAttrs = [
            'Display' => [
                ['tv_screen_size', 'screen size', 'ukuran layar', 'Screen size', 'Ukuran layar', 'inch', 'number', true, true],
                ['tv_resolution', 'resolution', 'resolusi', 'Resolution', 'Resolusi', null, 'text', true, true],
                ['tv_panel_type', 'panel type', 'jenis panel', 'Panel type', 'Jenis panel', null, 'select', true, true],
                ['tv_refresh_rate', 'refresh rate', 'refresh rate', 'Refresh rate', 'Refresh rate', 'Hz', 'number', true, true],
                ['tv_hdr', 'hdr support', 'dukungan HDR', 'HDR support', 'Dukungan HDR', null, 'text', true, true],
            ],
            'Picture Quality' => [
                ['tv_peak_brightness', 'peak brightness', 'kecerahan puncak', 'Peak brightness', 'Kecerahan puncak', 'nits', 'number', true, true],
                ['local_dimming', 'local dimming', 'local dimming', 'Local dimming', 'Local dimming', null, 'boolean', true, true],
                ['tv_color_technology', 'color technology', 'teknologi warna', 'Color technology', 'Teknologi warna', null, 'text', false, true],
            ],
            'Audio' => [
                ['tv_audio_power', 'audio output power', 'daya keluaran audio', 'Audio output power', 'Daya keluaran audio', 'W', 'number', true, true],
                ['tv_dolby_atmos', 'dolby atmos', 'Dolby Atmos', 'Dolby Atmos', 'Dolby Atmos', null, 'boolean', true, true],
            ],
            'Smart Features' => [
                ['tv_operating_system', 'operating system', 'sistem operasi', 'Operating system', 'Sistem operasi', null, 'text', true, true],
                ['voice_control', 'voice control', 'kontrol suara', 'Voice control', 'Kontrol suara', null, 'boolean', true, true],
            ],
            'Connectivity' => [
                ['tv_hdmi_ports', 'hdmi ports', 'port HDMI', 'HDMI ports', 'Port HDMI', null, 'number', true, true],
                ['tv_usb_ports', 'usb ports', 'port USB', 'USB ports', 'Port USB', null, 'number', true, true],
                ['tv_wifi', 'wifi support', 'dukungan Wi-Fi', 'Wi-Fi support', 'Dukungan Wi-Fi', null, 'boolean', true, true],
            ],
            'Power & Dimensions' => [
                ['tv_power_consumption', 'power consumption', 'konsumsi daya', 'Power consumption', 'Konsumsi daya', 'W', 'number', false, true],
                ['tv_weight_with_stand', 'weight with stand', 'berat dengan stand', 'Weight with stand', 'Berat dengan stand', 'kg', 'number', false, true],
            ],
        ];

        $cameraAttrs = [
            'Image Quality' => [
                ['camera_resolution', 'effective resolution', 'resolusi efektif', 'Effective resolution', 'Resolusi efektif', 'MP', 'number', true, true],
                ['camera_sensor_type', 'sensor type', 'jenis sensor', 'Sensor type', 'Jenis sensor', null, 'select', true, true],
                ['camera_iso_range', 'iso range', 'rentang ISO', 'ISO range', 'Rentang ISO', null, 'text', false, true],
            ],
            'Sensor & Optics' => [
                ['camera_sensor_size', 'sensor size', 'ukuran sensor', 'Sensor size', 'Ukuran sensor', null, 'text', true, true],
                ['camera_mount', 'lens mount', 'mount lensa', 'Lens mount', 'Mount lensa', null, 'text', true, true],
                ['image_stabilization', 'image stabilization', 'stabilisasi gambar', 'Image stabilization', 'Stabilisasi gambar', null, 'boolean', true, true],
            ],
            'Photography Features' => [
                ['raw_support', 'RAW support', 'dukungan RAW', 'RAW support', 'Dukungan RAW', null, 'boolean', true, true],
            ],
            'Video' => [
                ['camera_max_video', 'maximum video resolution', 'resolusi video maksimum', 'Maximum video resolution', 'Resolusi video maksimum', null, 'text', true, true],
                ['camera_video_fps', 'maximum video frame rate', 'frame rate video maksimum', 'Maximum video frame rate', 'Frame rate video maksimum', 'fps', 'number', true, true],
            ],
            'Autofocus & Speed' => [
                ['camera_af_points', 'autofocus points', 'titik autofocus', 'Autofocus points', 'Titik autofocus', null, 'number', false, true],
                ['camera_burst_rate', 'continuous shooting speed', 'kecepatan pemotretan beruntun', 'Continuous shooting speed', 'Kecepatan pemotretan beruntun', 'fps', 'number', true, true],
            ],
            'Connectivity' => [
                ['camera_wifi', 'wifi support', 'dukungan Wi-Fi', 'Wi-Fi support', 'Dukungan Wi-Fi', null, 'boolean', true, true],
                ['camera_bluetooth', 'bluetooth support', 'dukungan Bluetooth', 'Bluetooth support', 'Dukungan Bluetooth', null, 'boolean', true, true],
            ],
            'Design & Battery' => [
                ['camera_weight', 'weight', 'berat', 'Weight', 'Berat', 'g', 'number', true, true],
                ['camera_battery_shots', 'battery life (shots)', 'daya tahan baterai (foto)', 'Battery life (shots)', 'Daya tahan baterai (foto)', 'shots', 'number', false, true],
            ],
        ];

        $actionCamAttrs = [
            'Video & Image Quality' => [
                ['actioncam_resolution', 'max video resolution', 'resolusi video maksimum', 'Max video resolution', 'Resolusi video maksimum', null, 'text', true, true],
                ['actioncam_photo_mp', 'photo resolution', 'resolusi foto', 'Photo resolution', 'Resolusi foto', 'MP', 'number', true, true],
            ],
            'Stabilization' => [
                ['actioncam_stabilization', 'electronic stabilization', 'stabilisasi elektronik', 'Electronic stabilization', 'Stabilisasi elektronik', null, 'boolean', true, true],
            ],
            'Durability' => [
                ['actioncam_waterproof_depth', 'waterproof depth', 'kedalaman tahan air', 'Waterproof depth', 'Kedalaman tahan air', 'm', 'number', true, true],
            ],
            'Battery & Storage' => [
                ['actioncam_battery_life', 'battery life', 'daya tahan baterai', 'Battery life', 'Daya tahan baterai', 'minutes', 'number', true, true],
                ['actioncam_max_storage', 'max microSD capacity', 'kapasitas microSD maks', 'Max microSD capacity', 'Kapasitas microSD maks', 'GB', 'number', true, true],
            ],
            'Connectivity & Features' => [
                ['actioncam_wifi', 'wifi support', 'dukungan Wi-Fi', 'Wi-Fi support', 'Dukungan Wi-Fi', null, 'boolean', true, true],
                ['actioncam_voice_control', 'voice control', 'kontrol suara', 'Voice control', 'Kontrol suara', null, 'boolean', false, true],
            ],
        ];

        $watchAttrs = [
            'Design & Display' => [
                ['watch_weight', 'weight', 'berat', 'Weight', 'Berat', 'g', 'number', true, true],
                ['watch_screen_size', 'screen size', 'ukuran layar', 'Screen size', 'Ukuran layar', 'inch', 'number', true, true],
                ['watch_display_type', 'display type', 'jenis layar', 'Display type', 'Jenis layar', null, 'select', true, true],
                ['watch_water_resistance', 'water resistance', 'ketahanan air', 'Water resistance', 'Ketahanan air', null, 'text', true, true],
            ],
            'Health & Fitness' => [
                ['heart_rate_monitor', 'heart rate monitor', 'pemantau detak jantung', 'Heart rate monitor', 'Pemantau detak jantung', null, 'boolean', true, true],
                ['blood_oxygen_monitor', 'blood oxygen monitoring', 'pemantauan oksigen darah', 'Blood oxygen monitoring', 'Pemantauan oksigen darah', null, 'boolean', true, true],
                ['built_in_gps', 'built-in gps', 'GPS bawaan', 'Built-in GPS', 'GPS bawaan', null, 'boolean', true, true],
                ['ecg_support', 'ecg support', 'dukungan ECG', 'ECG support', 'Dukungan ECG', null, 'boolean', true, true],
            ],
            'Battery' => [
                ['watch_battery_life', 'battery life', 'daya tahan baterai', 'Battery life', 'Daya tahan baterai', 'days', 'number', true, true],
                ['watch_charging_time', 'charging time', 'waktu pengisian', 'Charging time', 'Waktu pengisian', 'minutes', 'number', false, true],
            ],
            'Connectivity' => [
                ['watch_bluetooth', 'bluetooth version', 'versi Bluetooth', 'Bluetooth version', 'Versi Bluetooth', null, 'text', true, true],
                ['watch_cellular', 'cellular connectivity', 'konektivitas seluler', 'Cellular connectivity', 'Konektivitas seluler', null, 'boolean', true, true],
                ['watch_nfc', 'nfc support', 'dukungan NFC', 'NFC support', 'Dukungan NFC', null, 'boolean', true, true],
            ],
            'Software & Compatibility' => [
                ['watch_os_compatibility', 'OS compatibility', 'kompatibilitas OS', 'OS compatibility', 'Kompatibilitas OS', null, 'text', true, true],
            ],
            'Sensors & Features' => [
                ['watch_altimeter', 'barometric altimeter', 'altimeter barometrik', 'Barometric altimeter', 'Altimeter barometrik', null, 'boolean', false, true],
            ],
        ];

        $smallApplianceAttrs = [
            'Capacity & Design' => [
                ['appliance_capacity', 'capacity', 'kapasitas', 'Capacity', 'Kapasitas', 'L', 'number', true, true],
                ['appliance_weight', 'weight', 'berat', 'Weight', 'Berat', 'kg', 'number', true, true],
            ],
            'Performance' => [
                ['appliance_max_temp', 'max temperature / speed', 'suhu / kecepatan maks', 'Max temperature / Speed', 'Suhu / Kecepatan maks', null, 'number', false, true],
            ],
            'Programs & Features' => [
                ['appliance_presets', 'preset programs', 'program bawaan', 'Preset programs', 'Program bawaan', null, 'number', false, true],
                ['appliance_digital_display', 'digital display', 'layar digital', 'Digital display', 'Layar digital', null, 'boolean', true, true],
            ],
            'Power & Efficiency' => [
                ['appliance_power', 'power consumption', 'daya listrik', 'Power consumption', 'Daya listrik', 'W', 'number', true, true],
            ],
        ];

        $fridgeAttrs = [
            'Capacity & Dimensions' => [
                ['fridge_capacity', 'total capacity', 'kapasitas total', 'Total capacity', 'Kapasitas total', 'L', 'number', true, true],
                ['fridge_height', 'height', 'tinggi', 'Height', 'Tinggi', 'mm', 'number', true, true],
                ['fridge_width', 'width', 'lebar', 'Width', 'Lebar', 'mm', 'number', true, true],
                ['fridge_depth', 'depth', 'kedalaman', 'Depth', 'Kedalaman', 'mm', 'number', true, true],
                ['fridge_door_type', 'door type', 'jenis pintu', 'Door type', 'Jenis pintu', null, 'select', true, true],
            ],
            'Cooling Performance' => [
                ['fridge_cooling_system', 'cooling system', 'sistem pendinginan', 'Cooling system', 'Sistem pendinginan', null, 'select', true, true],
                ['fridge_no_frost', 'no frost', 'tanpa bunga es', 'No frost', 'Tanpa bunga es', null, 'boolean', true, true],
                ['fridge_noise', 'noise level', 'tingkat kebisingan', 'Noise level', 'Tingkat kebisingan', 'dB', 'number', false, true],
            ],
            'Energy Efficiency' => [
                ['fridge_energy_consumption', 'annual energy consumption', 'konsumsi energi tahunan', 'Annual energy consumption', 'Konsumsi energi tahunan', 'kWh/year', 'number', true, true],
                ['fridge_energy_rating', 'energy rating', 'peringkat energi', 'Energy rating', 'Peringkat energi', null, 'text', true, true],
            ],
            'Storage & Features' => [
                ['fridge_inverter', 'inverter compressor', 'kompresor inverter', 'Inverter compressor', 'Kompresor inverter', null, 'boolean', true, true],
                ['fridge_water_dispenser', 'water dispenser', 'dispenser air', 'Water dispenser', 'Dispenser air', null, 'boolean', false, true],
            ],
        ];

        $washerAttrs = [
            'Capacity & Dimensions' => [
                ['washer_capacity', 'washing capacity', 'kapasitas cucian', 'Washing capacity', 'Kapasitas cucian', 'kg', 'number', true, true],
                ['washer_type', 'washer type', 'jenis mesin cuci', 'Washer type', 'Jenis mesin cuci', null, 'select', true, true],
                ['washer_spin_speed', 'maximum spin speed', 'kecepatan putaran maksimum', 'Maximum spin speed', 'Kecepatan putaran maksimum', 'rpm', 'number', true, true],
            ],
            'Washing Performance' => [
                ['washer_programs', 'number of programs', 'jumlah program', 'Number of programs', 'Jumlah program', null, 'number', false, true],
                ['washer_noise', 'noise level', 'tingkat kebisingan', 'Noise level', 'Tingkat kebisingan', 'dB', 'number', false, true],
                ['washer_steam', 'steam function', 'fungsi uap', 'Steam function', 'Fungsi uap', null, 'boolean', true, true],
            ],
            'Water & Energy Efficiency' => [
                ['washer_water_consumption', 'water consumption per cycle', 'konsumsi air per siklus', 'Water consumption per cycle', 'Konsumsi air per siklus', 'L', 'number', true, true],
                ['washer_energy_consumption', 'energy consumption per cycle', 'konsumsi energi per siklus', 'Energy consumption per cycle', 'Konsumsi energi per siklus', 'kWh', 'number', true, true],
            ],
            'Programs & Features' => [
                ['washer_inverter_motor', 'inverter motor', 'motor inverter', 'Inverter motor', 'Motor inverter', null, 'boolean', true, true],
                ['washer_delay_start', 'delay start', 'tunda mulai', 'Delay start', 'Tunda mulai', null, 'boolean', false, true],
            ],
        ];

        $carCareAttrs = [
            'Product Details' => [
                ['car_care_volume', 'volume', 'volume', 'Volume', 'Volume', 'ml', 'number', true, true],
                ['car_care_form', 'form', 'bentuk produk', 'Form', 'Bentuk produk', null, 'select', true, true],
            ],
            'Cleaning Performance' => [
                ['car_care_ph_neutral', 'pH neutral', 'pH netral', 'pH neutral', 'pH netral', null, 'boolean', true, true],
            ],
            'Compatibility & Usage' => [
                ['car_care_surface', 'safe for clear coat', 'aman untuk clear coat', 'Safe for clear coat', 'Aman untuk clear coat', null, 'boolean', false, true],
            ],
        ];

        $brakeAttrs = [
            'Compatibility' => [
                ['brake_position', 'axle position', 'posisi as roda', 'Axle position', 'Posisi as roda', null, 'text', true, true],
            ],
            'Performance & Materials' => [
                ['brake_material', 'material', 'material', 'Material', 'Material', null, 'select', true, true],
            ],
            'Dimensions' => [
                ['brake_thickness_or_diameter', 'thickness / diameter', 'ketebalan / diameter', 'Thickness / Diameter', 'Ketebalan / Diameter', 'mm', 'number', true, true],
            ],
        ];

        $carAudioAttrs = [
            'Audio Performance' => [
                ['car_audio_power', 'output power', 'daya keluaran', 'Output power', 'Daya keluaran', 'W', 'number', true, true],
                ['car_audio_channels', 'number of channels', 'jumlah kanal', 'Number of channels', 'Jumlah kanal', null, 'number', true, true],
                ['car_audio_frequency', 'frequency response', 'respons frekuensi', 'Frequency response', 'Respons frekuensi', 'Hz', 'text', false, true],
            ],
            'Connectivity & Compatibility' => [
                ['car_audio_bluetooth', 'bluetooth support', 'dukungan Bluetooth', 'Bluetooth support', 'Dukungan Bluetooth', null, 'boolean', true, true],
                ['car_audio_usb', 'usb support', 'dukungan USB', 'USB support', 'Dukungan USB', null, 'boolean', true, true],
            ],
            'Display & Controls' => [
                ['car_audio_screen_size', 'screen size', 'ukuran layar', 'Screen size', 'Ukuran layar', 'inch', 'number', true, true],
            ],
            'Features' => [
                ['car_audio_carplay', 'Apple CarPlay / Android Auto', 'Apple CarPlay / Android Auto', 'Apple CarPlay / Android Auto', 'Apple CarPlay / Android Auto', null, 'boolean', true, true],
            ],
        ];

        $dashcamAttrs = [
            'Recording & Navigation' => [
                ['dashcam_resolution', 'recording resolution', 'resolusi rekaman', 'Recording resolution', 'Resolusi rekaman', null, 'text', true, true],
                ['dashcam_frame_rate', 'frame rate', 'frame rate', 'Frame rate', 'Frame rate', 'fps', 'number', true, true],
                ['dashcam_viewing_angle', 'viewing angle', 'sudut pandang', 'Viewing angle', 'Sudut pandang', 'degrees', 'number', true, true],
                ['dashcam_gps', 'gps support', 'dukungan GPS', 'GPS support', 'Dukungan GPS', null, 'boolean', true, true],
            ],
            'Display & Sensors' => [
                ['dashcam_screen_size', 'screen size', 'ukuran layar', 'Screen size', 'Ukuran layar', 'inch', 'number', true, true],
                ['dashcam_night_vision', 'night vision', 'penglihatan malam', 'Night vision', 'Penglihatan malam', null, 'boolean', true, true],
            ],
            'Storage & Connectivity' => [
                ['dashcam_max_storage', 'maximum storage capacity', 'kapasitas penyimpanan maksimum', 'Maximum storage capacity', 'Kapasitas penyimpanan maksimum', 'GB', 'number', true, true],
                ['dashcam_wifi', 'wifi support', 'dukungan Wi-Fi', 'Wi-Fi support', 'Dukungan Wi-Fi', null, 'boolean', true, true],
            ],
            'Safety & Features' => [
                ['dashcam_g_sensor', 'G-sensor / parking mode', 'G-sensor / mode parkir', 'G-sensor / Parking mode', 'G-sensor / Mode parkir', null, 'boolean', true, true],
            ],
        ];

        $definitions = [
            // Electronics & Computers
            'smartphones' => $smartphoneAttrs,
            'ultrabooks' => $laptopAttrs,
            'gaming-laptops' => $laptopAttrs,
            'chromebooks' => $laptopAttrs,
            'desktop-towers' => $desktopSystemAttrs,
            'all-in-ones-pcs' => $desktopSystemAttrs,
            'tablets' => $desktopSystemAttrs,
            'mini-pcs' => $desktopSystemAttrs,
            'processors-cpus' => $componentAttrs,
            'graphics-cards-gpu' => $componentAttrs,
            'motherboards' => $componentAttrs,
            'ram-modules' => $componentAttrs,
            'monitors' => [
                'Display' => $tvAttrs['Display'],
                'Performance' => [
                    ['monitor_response_time', 'response time', 'waktu respons', 'Response time', 'Waktu respons', 'ms', 'number', true, true],
                    ['monitor_adaptive_sync', 'adaptive sync', 'adaptive sync', 'Adaptive sync', 'Adaptive sync', null, 'boolean', true, true],
                ],
                'Connectivity' => $tvAttrs['Connectivity'],
                'Ergonomics & Design' => [
                    ['monitor_height_adjust', 'height adjustment', 'pengaturan tinggi', 'Height adjustment', 'Pengaturan tinggi', null, 'boolean', false, true],
                    ['monitor_vesa', 'VESA mount', 'mount VESA', 'VESA mount', 'Mount VESA', null, 'boolean', false, true],
                ],
                'Power & Features' => [
                    ['monitor_usb_hub', 'USB hub', 'hub USB', 'USB hub', 'Hub USB', null, 'boolean', false, true],
                ],
            ],
            'over-ear-headphones' => $headphoneAttrs,
            'in-ear-headphones' => $headphoneAttrs,
            'on-ear-headphones' => $headphoneAttrs,
            'true-wireless-earbuds-tws' => $headphoneAttrs,
            'bluetooth-speakers' => [
                'Sound Quality' => $headphoneAttrs['Sound Quality'],
                'Power & Volume' => [
                    ['speaker_power', 'output power', 'daya keluaran', 'Output power', 'Daya keluaran', 'W', 'number', true, true],
                ],
                'Battery' => [
                    ['speaker_battery_life', 'battery life', 'daya tahan baterai', 'Battery life', 'Daya tahan baterai', 'hours', 'number', true, true],
                ],
                'Connectivity' => [
                    ['speaker_bluetooth', 'bluetooth version', 'versi Bluetooth', 'Bluetooth version', 'Versi Bluetooth', null, 'text', true, true],
                ],
                'Durability & Design' => [
                    ['speaker_water_resistance', 'water resistance', 'ketahanan air', 'Water resistance', 'Ketahanan air', null, 'text', true, true],
                ],
            ],
            'oled-tvs' => $tvAttrs,
            'qled-tvs' => $tvAttrs,
            'led-tvs' => $tvAttrs,
            'mirrorless-cameras' => $cameraAttrs,
            'dslr-cameras' => $cameraAttrs,
            'compact-cameras' => $cameraAttrs,
            'action-cameras' => $actionCamAttrs,
            'camcorders' => $actionCamAttrs,
            'smartwatches' => $watchAttrs,
            'fitness-trackers' => $watchAttrs,

            // Home & Kitchen / Major Appliances
            'air-fryers' => $smallApplianceAttrs,
            'blenders' => $smallApplianceAttrs,
            'coffee-makers' => $smallApplianceAttrs,
            'microwaves' => $smallApplianceAttrs,
            'single-door-refrigerators' => $fridgeAttrs,
            'two-door-refrigerators' => $fridgeAttrs,
            'side-by-side-refrigerators' => $fridgeAttrs,
            'french-door-refrigerators' => $fridgeAttrs,
            'chest-freezers' => $fridgeAttrs,
            'upright-freezers' => $fridgeAttrs,
            'front-load-washing-machines' => $washerAttrs,
            'top-load-washing-machines' => $washerAttrs,

            // Automotive
            'car-wash-shampoos' => $carCareAttrs,
            'car-waxes' => $carCareAttrs,
            'car-polishes' => $carCareAttrs,
            'brake-pads' => $brakeAttrs,
            'brake-rotors' => $brakeAttrs,
            'head-units' => $carAudioAttrs,
            'car-speakers' => $carAudioAttrs,
            'dash-cams' => $dashcamAttrs,
            'gps-navigators' => $dashcamAttrs,
        ];

        DB::transaction(function () use ($definitions, $selectOptions) {
            foreach ($definitions as $categorySlug => $groups) {
                $category = Category::where('slug', $categorySlug)->first();

                if (! $category) {
                    $this->command?->warn("Category tidak ditemukan: {$categorySlug}");
                    continue;
                }

                $categoryGroups = AttributeGroup::where('category_id', $category->id)->get();

                foreach ($groups as $groupName => $attributes) {
                    $group = $categoryGroups->first(function (AttributeGroup $item) use ($groupName) {
                        $enName = $item->getTranslations('name')['en'] ?? '';

                        return Str::lower(trim($enName)) === Str::lower(trim($groupName));
                    });

                    if (! $group) {
                        $this->command?->warn(
                            "AttributeGroup '{$groupName}' tidak ditemukan pada kategori '{$categorySlug}'."
                        );
                        continue;
                    }

                    foreach ($attributes as $index => $definition) {
                        [
                            $baseSlug,
                            $nameEn,
                            $nameId,
                            $labelEn,
                            $labelId,
                            $unit,
                            $type,
                            $isFilterable,
                            $isComparable,
                        ] = $definition;

                        // Hindari tabrakan slug antar kategori jika kolom slug bersifat unique global.
                        $slug = Str::startsWith($baseSlug, str_replace('-', '_', $categorySlug) . '_')
                            ? $baseSlug
                            : $baseSlug;

                        $attribute = Attribute::firstOrNew(['slug' => $slug]);

                        $attribute->group_id = $group->id;
                        $attribute->name = [
                            'en' => $nameEn,
                            'id' => $nameId,
                        ];
                        $attribute->label = [
                            'en' => $labelEn,
                            'id' => $labelId,
                        ];
                        $attribute->icon_svg = null;
                        $attribute->description = null;
                        $attribute->unit = $unit;
                        $attribute->type = $type;
                        $attribute->options = in_array($type, ['select', 'multiselect'], true)
                            ? ($selectOptions[$baseSlug] ?? $selectOptions[$slug] ?? [])
                            : null;
                        $attribute->is_filterable = $isFilterable;
                        $attribute->is_comparable = $isComparable;
                        $attribute->sort_order = $index + 1;
                        $attribute->is_active = true;

                        $attribute->save();
                    }
                }
            }
        });

        $this->command?->info('AttributeSeeder berhasil dijalankan.');
    }
}
