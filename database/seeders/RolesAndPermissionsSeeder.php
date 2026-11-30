<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // 1. Reset cached roles and permissions Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Daftar semua permission lengkap sesuai menu CRUD Sidebar
        $permissions = [
            // Dashboard
            'view dashboard',

            // Attributes & Groups Category Attributes
            'view attributes',
            'create attributes',
            'edit attributes',
            'delete attributes',
            'view attribute groups',
            'create attribute groups',
            'edit attribute groups',
            'delete attribute groups',
            'view category attributes',
            'create category attributes',
            'edit category attributes',
            'delete category attributes',

            // Categories
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',

            // Labels & Groups Category Labels
            'view labels',
            'create labels',
            'edit labels',
            'delete labels',
            'view label groups',
            'create label groups',
            'edit label groups',
            'delete label groups',
            'view category labels',
            'create category labels',
            'edit category labels',
            'delete category labels',

            // Brands
            'view brands',
            'create brands',
            'edit brands',
            'delete brands',

            // Companies
            'view companies',
            'create companies',
            'edit companies',
            'delete companies',

            // Products
            'view products',
            'create products',
            'edit products',
            'delete products',

            // Ingredients
            'view ingredients',
            'create ingredients',
            'edit ingredients',
            'delete ingredients',

            // Articles & Children
            'view articles',
            'create articles',
            'edit articles',
            'delete articles',
            'view category articles',
            'create category articles',
            'edit category articles',
            'delete category articles',

            // Pages / Faqs
            'view faqs',
            'create faqs',
            'edit faqs',
            'delete faqs',

            // Users & Roles (Sesuai permission lama Anda + tambahan)
            'view users',
            'add user',
            'edit user',
            'delete user',
            'manage user roles',
            'view roles',
            'add role',
            'edit role',
            'delete role',
            'view permissions',
            'add permission',
            'edit permission',
            'delete permission',

            // Plan
            'view plans',
            'create plans',
            'edit plans',
            'delete plans',

            // Order
            'view orders',
            'create orders',
            'edit orders',
            'delete orders',

            // Subscription
            'view subscriptions',
            'create subscriptions',
            'edit subscriptions',
            'delete subscriptions',

            // Settings
            'view settings',
            'edit settings',

            // Report & Contact
            'view reports',
            'export reports',
            'view contacts',
            'delete contacts',

            // Advertising
            'view ad packages',
            'create ad packages',
            'edit ad packages',
            'delete ad packages',

            'view ad placements',
            'create ad placements',
            'edit ad placements',
            'delete ad placements',

            'view ad placement rates',
            'create ad placement rates',
            'edit ad placement rates',
            'delete ad placement rates',

            'view advertiser wallets',
            'view advertiser transactions',
            'view ad campaigns',
            'view ad creatives',
            'view ad campaign placements',
            'view ad impression stats',
            'view ad click stats',
            'view ad impression events',

        ];

        // 3. Masukkan ke database secara aman (tidak duplikat)
        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
        }

        // 4. Buat Role Superadmin & Admin jika belum ada
        $superAdminRole = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // 5. Berikan SEMUA permission ke role 'superadmin'
        $superAdminRole->givePermissionTo(Permission::all());

        // 6. Sinkronkan permission untuk role 'admin'
        // Anda bisa sesuaikan daftar permission di bawah ini sesuai hak akses admin Anda
        $adminRole->syncPermissions([
            // Dashboard
            'view dashboard',

            'view attributes',
            'create attributes',
            'edit attributes',
            'view attribute groups',
            'create attribute groups',
            'edit attribute groups',
            'view category attributes',
            'create category attributes',
            'edit category attributes',

            'view categories',
            'create categories',
            'edit categories',

            'view labels',
            'create labels',
            'edit labels',
            'view label groups',
            'create label groups',
            'edit label groups',
            'view category labels',
            'create category labels',
            'edit category labels',

            'view brands',
            'create brands',
            'edit brands',

            'view companies',
            'create companies',
            'edit companies',

            'view products',
            'create products',
            'edit products',

            'view ingredients',
            'create ingredients',
            'edit ingredients',

            'view articles',
            'create articles',
            'edit articles',
            'view category articles',
            'create category articles',
            'edit category articles',

            'view faqs',
            'create faqs',
            'edit faqs',

            'view users',
            'add user',
            'view roles',
            'view permissions',

            'view plans',
            'create plans',
            'edit plans',

            'view orders',
            'create orders',

            'view subscriptions',

            'view settings',

            'view reports',
            'export reports',
            'view contacts',

            'view ad packages',
            'create ad packages',
            'edit ad packages',

            'view ad placements',
            'create ad placements',
            'edit ad placements',

            'view ad placement rates',
            'create ad placement rates',
            'edit ad placement rates',

            'view advertiser wallets',
            'view advertiser transactions',
            'view ad campaigns',
            'view ad creatives',
            'view ad campaign placements',
            'view ad impression stats',
            'view ad click stats',
            'view ad impression events',
        ]);

        $this->command->info('Roles and Permissions successfully updated!');
    }
}
