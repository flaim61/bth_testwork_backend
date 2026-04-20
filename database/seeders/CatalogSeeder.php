<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Gadgets and devices'],
            ['name' => 'Books', 'description' => 'Paper and digital books'],
            ['name' => 'Home', 'description' => 'Household goods'],
        ];

        foreach ($categories as $data) {
            $category = Category::query()->firstOrCreate(
                ['name' => $data['name']],
                ['description' => $data['description']]
            );

            Product::factory()
                ->count(8)
                ->create(['category_id' => $category->id]);
        }
    }
}
