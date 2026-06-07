<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Outgoing Transfer', 'icon' => '⬆', 'type' => Category::TYPE_EXPENSE, 'color' => '#636E72'],
            ['name' => 'Incoming Transfer', 'icon' => '⬇', 'type' => Category::TYPE_INCOME, 'color' => '#00B894'],
            ['name' => 'Food & Drinks', 'icon' => '🍔', 'type' => Category::TYPE_EXPENSE, 'color' => '#FD79A8'],
            ['name' => 'Transportation', 'icon' => '🚗', 'type' => Category::TYPE_EXPENSE, 'color' => '#74B9FF'],
            ['name' => 'Groceries', 'icon' => '🛒', 'type' => Category::TYPE_EXPENSE, 'color' => '#55EFC4'],
            ['name' => 'Salary', 'icon' => '💰', 'type' => Category::TYPE_INCOME, 'color' => '#FDCB6E'],
            ['name' => 'Bonus', 'icon' => '🎁', 'type' => Category::TYPE_INCOME, 'color' => '#A29BFE'],
            ['name' => 'Entertainment', 'icon' => '🎬', 'type' => Category::TYPE_EXPENSE, 'color' => '#E17055'],
            ['name' => 'Bills', 'icon' => '📄', 'type' => Category::TYPE_EXPENSE, 'color' => '#D63031'],
            ['name' => 'Investment', 'icon' => '📈', 'type' => Category::TYPE_INCOME, 'color' => '#0984E3'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name'], 'type' => $category['type']],
                $category
            );
        }
    }
}
