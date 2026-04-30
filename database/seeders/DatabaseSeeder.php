<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\GownDetail;
use App\Models\SupplierDetail;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@gownrental.test'],
            [
                'full_name' => 'System Admin',
                'contact_number' => '09170000001',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@gownrental.test'],
            [
                'full_name' => 'Operations Admin',
                'contact_number' => '09170000003',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'maria@example.com'],
            [
                'full_name' => 'Maria Santos',
                'contact_number' => '09170000002',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        $wedding = Category::updateOrCreate(
            ['category_name' => 'Wedding Gown'],
            ['user_id' => $admin->user_id]
        );
        $evening = Category::updateOrCreate(
            ['category_name' => 'Evening Gown'],
            ['user_id' => $admin->user_id]
        );
        $prom = Category::updateOrCreate(
            ['category_name' => 'Prom Dress'],
            ['user_id' => $admin->user_id]
        );
        $cocktail = Category::updateOrCreate(
            ['category_name' => 'Cocktail Dress'],
            ['user_id' => $admin->user_id]
        );

        $supplier = SupplierDetail::updateOrCreate(
            ['name' => 'Elegance Atelier'],
            [
                'contact_email' => 'supplier@elegance.test',
                'phone' => '09171231234',
                'address' => 'Manila, Philippines',
                'user_id' => $admin->user_id,
            ]
        );

        $gowns = [
            [
                'name' => 'Classic White Ball Gown',
                'description' => 'Timeless white ball gown with intricate lace details and flowing train',
                'size' => 'M',
                'color' => 'White',
                'rental_price' => 2500,
                'stock' => 3,
                'category_id' => $wedding->category_id,
                'image_url' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Champagne Mermaid Gown',
                'description' => 'Stunning champagne-colored mermaid gown with beaded bodice',
                'size' => 'S',
                'color' => 'Champagne',
                'rental_price' => 3000,
                'stock' => 2,
                'category_id' => $wedding->category_id,
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Royal Blue Evening Gown',
                'description' => 'Elegant royal blue evening gown with off-shoulder design',
                'size' => 'M',
                'color' => 'Royal Blue',
                'rental_price' => 1800,
                'stock' => 4,
                'category_id' => $evening->category_id,
                'image_url' => 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Blush Pink Prom Dress',
                'description' => 'Romantic blush pink prom dress with tulle skirt',
                'size' => 'S',
                'color' => 'Blush Pink',
                'rental_price' => 1500,
                'stock' => 5,
                'category_id' => $prom->category_id,
                'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Red Cocktail Dress',
                'description' => 'Bold red cocktail dress perfect for parties',
                'size' => 'M',
                'color' => 'Red',
                'rental_price' => 1200,
                'stock' => 6,
                'category_id' => $cocktail->category_id,
                'image_url' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Emerald Green Evening Gown',
                'description' => 'Luxurious emerald green gown with sequin embellishments',
                'size' => 'L',
                'color' => 'Emerald Green',
                'rental_price' => 2000,
                'stock' => 3,
                'category_id' => $evening->category_id,
                'image_url' => 'https://images.unsplash.com/photo-1487222477894-8943e31ef7b2?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        foreach ($gowns as $data) {
            GownDetail::updateOrCreate(
                ['name' => $data['name']],
                $data + [
                    'supplier_id' => $supplier->supplier_id,
                    'availability_status' => true,
                ]
            );
        }
    }
}
