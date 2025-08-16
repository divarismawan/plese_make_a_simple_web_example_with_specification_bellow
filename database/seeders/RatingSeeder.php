<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rating;
use Faker\Factory as Faker;

class RatingSeeder extends Seeder
{
    public function run(): void{
        $faker = Faker::create();

        $books = range(1, 100000);
        $batchSize = 5000;
        $data = [];

        foreach (range(1, 1000) as $bookId) {
            for ($r = 1; $r <= 10; $r++) {
                $data[] = [
                    'book_id' => $bookId,
                    'rate' => $faker->numberBetween(1, 10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if (count($data) % $batchSize === 0) {
                    Rating::insert($data);
                    $data = [];
                }
            }
        }

        // Generate random rate
        for ($i = count($data) + 1; $i <= 500000; $i++) {
            $data[] = [
                'book_id' => $faker->randomElement($books),
                'rate' => $faker->numberBetween(1, 10),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($i % $batchSize === 0) {
                Rating::insert($data);
                $data = [];
            }
        }

        if (!empty($data)) {
            Rating::insert($data);
        }
    }
}
