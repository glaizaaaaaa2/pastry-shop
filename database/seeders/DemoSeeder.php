<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        DB::table('users')->insert([
            [
                'id' => 'USR-0001',
                'name' => 'Admin',
                'email' => 'admin@pastry.test',
                'role' => 'admin',
                'password' => Hash::make('Password!234'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 'USR-0002',
                'name' => 'Customer',
                'email' => 'customer@pastry.test',
                'role' => 'customer',
                'password' => Hash::make('Password!234'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Categories
        DB::table('categories')->insert([
            ['id' => 'CAT-0001', 'name' => 'Cakes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'CAT-0002', 'name' => 'Cookies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'CAT-0003', 'name' => 'Bread', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Products (image_url uses free Unsplash photos)
        DB::table('products')->insert([
            [
                'id' => 'PRD-0001','category_id'=>'CAT-0001','name'=>'Strawberry Shortcake','price'=>699,'stock_qty'=>25,
                'description'=>'Soft sponge, whipped cream, strawberry kisses.','image_url'=>'https://images.unsplash.com/photo-1542826438-8b2c1b7a38b3?auto=format&fit=crop&w=1200&q=80','is_active'=>1,
                'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'id' => 'PRD-0002','category_id'=>'CAT-0001','name'=>'Chocolate Fudge Slice','price'=>149,'stock_qty'=>60,
                'description'=>'Rich cocoa, silky ganache, zero regrets.','image_url'=>'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1200&q=80','is_active'=>1,
                'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'id' => 'PRD-0003','category_id'=>'CAT-0002','name'=>'Brown Butter Cookies','price'=>79,'stock_qty'=>120,
                'description'=>'Crispy edges, chewy center, cozy aroma.','image_url'=>'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=1200&q=80','is_active'=>1,
                'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'id' => 'PRD-0004','category_id'=>'CAT-0002','name'=>'Macaron Trio','price'=>199,'stock_qty'=>80,
                'description'=>'Pastel crunch with dreamy fillings.','image_url'=>'https://images.unsplash.com/photo-1548946526-f69e2424cf45?auto=format&fit=crop&w=1200&q=80','is_active'=>1,
                'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'id' => 'PRD-0005','category_id'=>'CAT-0003','name'=>'Milk Bread Loaf','price'=>129,'stock_qty'=>35,
                'description'=>'Fluffy, pillowy, perfect for mornings.','image_url'=>'https://images.unsplash.com/photo-1546549039-49c8bde9f0c1?auto=format&fit=crop&w=1200&q=80','is_active'=>1,
                'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'id' => 'PRD-0006','category_id'=>'CAT-0003','name'=>'Cinnamon Rolls','price'=>159,'stock_qty'=>45,
                'description'=>'Swirls of cinnamon sugar + glaze.','image_url'=>'https://images.unsplash.com/photo-1509365465985-25d11c17e812?auto=format&fit=crop&w=1200&q=80','is_active'=>1,
                'created_at'=>now(),'updated_at'=>now()
            ],
        ]);
    }
}
