<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Wood & Lumber',
            'Cement & Masonry',
            'Electrical',
            'Paints & Coatings',
            'Fasteners & Tools',
        ] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}