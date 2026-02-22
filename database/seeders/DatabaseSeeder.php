<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\CustomizationOption;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $admin = Role::create(['name' => 'admin']);
        $customer = Role::create(['name' => 'customer']);

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role_id' => $admin->id,
            'phone' => '9876543210',
            'address' => '123 Admin Street, City',
        ]);

        // Create a demo customer
        User::create([
            'name' => 'John Customer',
            'email' => 'customer@example.com',
            'password' => bcrypt('password'),
            'role_id' => $customer->id,
            'phone' => '9876543211',
            'address' => '456 Customer Lane, Town',
        ]);

        // Create sample customization options
        $sizeOption = CustomizationOption::create([
            'name' => 'Size',
            'type' => 'size',
            'values' => ['Small', 'Medium', 'Large', 'XL'],
            'price_modifier' => 0,
        ]);

        $colorOption = CustomizationOption::create([
            'name' => 'Color',
            'type' => 'color',
            'values' => ['Red', 'Blue', 'Green', 'Black', 'White'],
            'price_modifier' => 0,
        ]);

        $materialOption = CustomizationOption::create([
            'name' => 'Material',
            'type' => 'material',
            'values' => ['Cotton', 'Polyester', 'Silk', 'Linen'],
            'price_modifier' => 50,
        ]);

        $premiumColor = CustomizationOption::create([
            'name' => 'Premium Color',
            'type' => 'color',
            'values' => ['Gold', 'Silver', 'Rose Gold'],
            'price_modifier' => 100,
        ]);

        // Create sample products
        $products = [
            [
                'name' => 'Custom T-Shirt',
                'description' => 'A premium quality t-shirt that can be customized with your choice of size, color, and material. Perfect for casual wear or custom team uniforms.',
                'base_price' => 499.00,
                'category' => 'Clothing',
                'status' => 'active',
            ],
            [
                'name' => 'Personalized Mug',
                'description' => 'A ceramic mug available in various colors. Great for gifts or personal use. Durable and dishwasher safe.',
                'base_price' => 299.00,
                'category' => 'Accessories',
                'status' => 'active',
            ],
            [
                'name' => 'Custom Phone Case',
                'description' => 'Protect your phone with style. Available in multiple materials and colors. Compatible with popular phone models.',
                'base_price' => 399.00,
                'category' => 'Accessories',
                'status' => 'active',
            ],
            [
                'name' => 'Designer Hoodie',
                'description' => 'Warm and stylish hoodie available in various sizes and colors. Made from premium fabric for maximum comfort.',
                'base_price' => 999.00,
                'category' => 'Clothing',
                'status' => 'active',
            ],
            [
                'name' => 'Custom Canvas Bag',
                'description' => 'Eco-friendly canvas bag customizable with color and material options. Perfect for shopping or daily use.',
                'base_price' => 349.00,
                'category' => 'Bags',
                'status' => 'active',
            ],
            [
                'name' => 'Engraved Pen Set',
                'description' => 'Elegant pen set with engraving options. Available in premium metallic colors. A perfect corporate gift.',
                'base_price' => 599.00,
                'category' => 'Stationery',
                'status' => 'active',
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create($productData);

            // Add default product image
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'products/default.png',
                'is_primary' => true,
            ]);

            // Attach customization options
            if (in_array($product->category, ['Clothing'])) {
                $product->customizationOptions()->attach([$sizeOption->id, $colorOption->id, $materialOption->id]);
            }
            elseif ($product->category === 'Accessories') {
                $product->customizationOptions()->attach([$colorOption->id, $premiumColor->id]);
            }
            else {
                $product->customizationOptions()->attach([$colorOption->id]);
            }
        }
    }
}
