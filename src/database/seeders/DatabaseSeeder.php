<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Створюємо 10 авторів
        $authors = \App\Models\Author::factory(10)->create();

        // Створюємо 20 книг
        $books = \App\Models\Book::factory(20)->create();

        // Прив'язуємо авторів до книг (many-to-many)
        foreach ($books as $book) {
            $book->authors()->attach(
                $authors->random(rand(1, 3))->pluck('id')->toArray()
            );
        }
    }
}
