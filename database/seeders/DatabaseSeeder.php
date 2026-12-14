<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $categories = ['Fiction', 'Science', 'History', 'Technology'];

        foreach ($categories as $name) {
            $category = \App\Models\Category::create([
                'name' => $name,    
                'description' => "$name books",
            ]);

            foreach (['Book One', 'Book Two', 'Book Three'] as $i => $title) {
                \App\Models\Book::create([
                    'title' => "$title " . ($i + 1),
                    'author' => 'Sample Author',
                    'price' => 100 + ($i * 25),
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}
