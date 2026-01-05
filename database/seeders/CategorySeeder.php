<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = new Category();
        $category->name = 'Major Game';
        $category->Winner = '100000';
        $category->Loser = '50000';
        $category->save();

        $category = new Category();
        $category->name = 'Minor Game';
        $category->Winner = '100000';
        $category->Loser = '50000';
        $category->save();

        $category = new Category();
        $category->name = 'Beach Game';
        $category->Winner = '100000';
        $category->Loser = '50000';
        $category->save();

         $category = new Category();
        $category->name = 'Mind Game';
        $category->Winner = '100000';
        $category->Loser = '50000';
        $category->save();
    }
}
