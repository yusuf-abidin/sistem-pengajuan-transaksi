<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $directorId = Role::where('slug', 'direktur')->first()->id;

        $categories = [
            [
                'name' => 'PO Produk',
                'slug' => 'po-produk',
                'bypass_role_id' => $directorId
            ],
            [
                'name' => 'Non PO Produk',
                'slug' => 'non-po-produk',
                'bypass_role_id' => null
            ]
        ];

        foreach ($categories as $category)
        {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
