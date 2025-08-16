<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use Faker\Factory as Faker;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $authors = range(1, 1000);
        $categories = range(1, 3000);

        $batchSize = 5000;
        $data = [];

        for ($i = 1; $i <= 100000; $i++) {
            $data[] = [
                'book_title' => $faker->sentence(rand(2, 5)),
                'book_release' => $faker->date(),
                'book_author' => $faker->randomElement($authors),
                'book_category' => $faker->randomElement($categories),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($i % $batchSize === 0) {
                Book::insert($data);
                $data = [];
            }
        }

        if (!empty($data)) {
            Book::insert($data);
        }
    }
}
