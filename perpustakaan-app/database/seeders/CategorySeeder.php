<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi', 'description' => 'Novel, cerpen, dan karya fiksi.'],
            ['name' => 'Non-Fiksi', 'description' => 'Buku pengembangan diri, esai, dan non-fiksi.'],
            ['name' => 'Sains', 'description' => 'Buku sains, fisika, biologi, astronomi.'],
            ['name' => 'Sejarah', 'description' => 'Buku sejarah Indonesia dan dunia.'],
            ['name' => 'Teknologi', 'description' => 'Pemrograman, IT, dan teknologi.'],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                $data
            );
        }
    }
}