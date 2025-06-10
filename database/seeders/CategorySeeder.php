<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = ['レシピ', '実況', 'IT', 'その他'];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}
