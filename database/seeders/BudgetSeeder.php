<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BudgetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $poProductId = Category::where('slug', 'po-produk')->first()->id;
        Budget::create([
            'category_id' => $poProductId,
            'amount' => 100000000,
            'fiscal_year' => now()->year
        ]);

        $nonPoProductId = Category::where('slug', 'non-po-produk')->first()->id;
        Budget::create([
            'category_id' => $nonPoProductId,
            'amount' => 100000000,
            'fiscal_year' => now()->year
        ]);
    }
}
