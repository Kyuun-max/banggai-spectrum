<?php

namespace Database\Seeders;

use App\Models\Feature;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat permission
        $permissions = [
            'product-create',
            'product-edit',
            'product-delete',
            'order-view',
            'order-edit',
            'feature-toggle',
            'admin-dashboard'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Buat role admin
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->syncPermissions($permissions);

        // Buat role user
        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo(['order-view']);

        // Buat user admin
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@banggaispectrum.com',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Buat user biasa
        $user = User::create([
            'name' => 'Customer Example',
            'email' => 'customer@example.com',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
        ]);
        $user->assignRole('user');

        // Seed fitur-fitur
        $features = [
            ['name' => 'Penjualan Online', 'slug' => 'online-sales', 'is_active' => true],
            ['name' => 'Promosi', 'slug' => 'promotions', 'is_active' => true],
            ['name' => 'Flash Sale', 'slug' => 'flash-sale', 'is_active' => false],
            ['name' => 'Kupon Diskon', 'slug' => 'discount-coupons', 'is_active' => true],
        ];

        foreach ($features as $feature) {
            Feature::create($feature);
        }

        // Seed produk contoh
        $products = [
            [
                'name' => 'Cat Tembok Premium',
                'description' => 'Cat tembok berkualitas tinggi dengan daya tutup sempurna',
                'price' => 250000,
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Cat Kayu Eksterior',
                'description' => 'Cat khusus kayu untuk eksterior tahan cuaca',
                'price' => 180000,
                'stock' => 50,
                'is_active' => true
            ],
            [
                'name' => 'Cat Besi Anti Karat',
                'description' => 'Cat besi dengan formula anti karat yang kuat',
                'price' => 300000,
                'stock' => 75,
                'is_active' => true
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}