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
            'view-dashboard',

            // Quizzes & Children
            'view-quizzes',
            'create-quizzes',
            'edit-quizzes',
            'delete-quizzes',
            'view-questions',
            'create-questions',
            'edit-questions',
            'delete-questions',
            'view-categories',
            'create-categories',
            'edit-categories',
            'delete-categories',
            'view-types',
            'create-types',
            'edit-types',
            'delete-types',

            // Articles & Children
            'view-articles',
            'create-articles',
            'edit-articles',
            'delete-articles',
            'view-category-articles',
            'create-category-articles',
            'edit-category-articles',
            'delete-category-articles',

            // Pages / Faqs
            'view-faqs',
            'create-faqs',
            'edit-faqs',
            'delete-faqs',

            // Users & Roles (Sesuai permission lama Anda + tambahan)
            'view users',
            'view user',
            'add user',
            'edit user',
            'delete user',
            'manage user roles',
            'view roles',
            'view role',
            'add role',
            'edit role',
            'delete role',
            'view permissions',
            'view permission',
            'add permission',
            'edit permission',
            'delete permission',

            // Plan
            'view-plans',
            'create-plans',
            'edit-plans',
            'delete-plans',

            // Order
            'view-orders',
            'edit-orders',
            'delete-orders',

            // Subscription
            'view-subscriptions',
            'create-subscriptions',
            'edit-subscriptions',
            'delete-subscriptions',

            // Advertising
            'view-advertisings',
            'create-advertisings',
            'edit-advertisings',
            'delete-advertisings',

            // Settings
            'view-settings',
            'edit-settings',

            // Report & Contact
            'view-reports',
            'export-reports',
            'view-contacts',
            'delete-contacts',




            // Dashboard & General
            'view dashboard',
            'view reports',
            'view contacts',

            // Attributes
            'view categories',
            'view attribute groups',
            'view attributes',
            'view category attributes',

            // Labels
            'view labels',
            'view label groups',
            'view category labels',

            // Products
            'view products',
            'view brands',
            'view companies',
            'view ingredients',

            // Articles
            'view articles',
            'view article categories',

            // Advertising
            'view ad packages',
            'view ad placements',
            'view ad placement rates',
            'view advertiser wallets',
            'view advertiser transactions',
            'view ad campaigns',
            'view ad creatives',
            'view ad campaign placements',
            'view ad impression stats',
            'view ad click stats',
            'view ad impression events',

            // Pages
            'view faqs',
            'view settings',

            // Users, Roles & Permissions
            'view users',
            'create users',
            'view roles',
            'view permissions',

            // Billing / Plans / Orders / Subscriptions
            'view plans',
            'view orders',
            'view subscriptions',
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
            'view-dashboard',
            'view-quizzes',
            'create-quizzes',
            'edit-quizzes',
            'view-articles',
            'create-articles',
            'edit-articles',
            'view-orders',
            'view-subscriptions',
            'create-subscriptions',
            'edit-subscriptions',
            'view-plans',
            'view users',
            'view user',
            'add user',
            'edit user',


            'view dashboard',
            'view reports',
            'view contacts',
            'view categories',
            'view attribute groups',
            'view attributes',
            'view category attributes',
            'view labels',
            'view label groups',
            'view category labels',
            'view products',
            'view brands',
            'view companies',
            'view ingredients',
            'view articles',
            'view article categories',
            'view ad packages',
            'view ad placements',
            'view ad placement rates',
            'view advertiser wallets',
            'view advertiser transactions',
            'view ad campaigns',
            'view ad creatives',
            'view ad campaign placements',
            'view ad impression stats',
            'view ad click stats',
            'view ad impression events',
            'view faqs',
            'view users',
            'view plans',
            'view orders',
            'view subscriptions',
        ]);

        $this->command->info('Roles and Permissions successfully updated!');
    }
}
