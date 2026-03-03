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
        Category::insert([
            ['name' => 'Mouse'],
            ['name' => 'Keyboard'],
            ['name' => 'Kabel Jaringan'],
            ['name' => 'Monitor'],
            ['name' => 'Proyektor'],
        ]);
    }
}
