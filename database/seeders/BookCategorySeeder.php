<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BookCategory;

class BookCategorySeeder extends Seeder
{
    public function run(): void
    {
        $prefixes = [
            'Fiction', 'Non-Fiction', 'Science', 
            'History', 'Fantasy', 'Biography', 
            'Romance', 'Technology', 'Self-Help', 
            'Horror', 'Adventure', 'Drama', 
            'Mystery', 'Poetry', 'Art', 
            'Music', 'Travel', 'Cooking', 
            'Philosophy', 'Business'
        ];

        $data = [];

        for ($i = 1; $i <= 3000; $i++) {
            $name = $prefixes[array_rand($prefixes)] . ' ' . $i;
            $data[] = [
                'category_name' => $name,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        BookCategory::insert($data);
    }
}
