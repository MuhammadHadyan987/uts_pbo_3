<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::firstOrCreate(['name' => 'Komputer'], ['description' => 'Perangkat komputasi lab']);
        Category::firstOrCreate(['name' => 'Jaringan'], ['description' => 'Perangkat router dan switch']);
        Category::firstOrCreate(['name' => 'Elektronik'], ['description' => 'Perangkat pendukung kelistrikan']);
    }
}
