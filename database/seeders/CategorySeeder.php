<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Fiction', 'Classic Literature', 'Fantasy', 'Mystery & Suspense',
            'Science Fiction', 'Adventure', 'Historical Fiction',
            'Children & Young Adult', 'Biography & Memoir', 'Science & Nature',
            'History & Society', 'Reference', 'Filipiniana',
        ] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
