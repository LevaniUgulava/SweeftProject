<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Enums\BookStatus;
use Faker\Factory as Faker;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('ka_GE');
        $authors = Author::all();

        for ($i = 0; $i < 20; $i++) {
            $book = Book::create([
                'name' => $faker->words(3, true),
                'released_year' => $faker->year(),
                'status' => $faker->randomElement([BookStatus::Available->value, BookStatus::notAvailable->value]),
            ]);

            $bookAuthors = $authors->random(rand(1, 3))->pluck('id')->toArray();
            $book->authors()->sync($bookAuthors);
        }
    }
}
