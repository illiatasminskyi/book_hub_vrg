<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sourceImages = glob(database_path('seeders/images/*.{jpg,jpeg,png}'), GLOB_BRACE);
        
        if (!empty($sourceImages)) {
            $randomImage = fake()->randomElement($sourceImages);
            $extension = pathinfo($randomImage, PATHINFO_EXTENSION);
            $newFilename = \Illuminate\Support\Str::uuid() . '.' . $extension;
            
            // Copy image to storage
            if (!file_exists(storage_path('app/public/books'))) {
                mkdir(storage_path('app/public/books'), 0777, true);
            }
            
            copy($randomImage, storage_path('app/public/books/' . $newFilename));
        } else {
            $newFilename = null;
        }

        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraphs(3, true),
            'image' => $newFilename,
            'published_at' => fake()->dateTimeBetween('-30 years', 'now'),
        ];
    }
}
