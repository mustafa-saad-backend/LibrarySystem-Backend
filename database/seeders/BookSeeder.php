<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;

use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            ['category' => 'Novels', 'title' => 'Season of Migration to the North', 'author' => 'Tayeb Salih', 'price' => 45, 'quantity' => 5],
            ['category' => 'Novels', 'title' => 'Children of Gebelawi', 'author' => 'Naguib Mahfouz', 'price' => 50, 'quantity' => 3],
            ['category' => 'Novels', 'title' => 'Les Misérables', 'author' => 'Victor Hugo', 'price' => 60, 'quantity' => 2],
            ['category' => 'Science', 'title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'price' => 70, 'quantity' => 4],
            ['category' => 'Science', 'title' => 'The Elegant Universe', 'author' => 'Brian Greene', 'price' => 65, 'quantity' => 3],
            ['category' => 'Programming', 'title' => 'Clean Code', 'author' => 'Robert C. Martin', 'price' => 120, 'quantity' => 6],
            ['category' => 'Programming', 'title' => 'Laravel Up & Running', 'author' => 'Matt Stauffer', 'price' => 110, 'quantity' => 4],
            ['category' => 'Programming', 'title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt', 'price' => 100, 'quantity' => 2],
            ['category' => 'History', 'title' => 'The Muqaddimah', 'author' => 'Ibn Khaldun', 'price' => 55, 'quantity' => 5],
            ['category' => 'History', 'title' => 'Sapiens: A Brief History of Humankind', 'author' => 'Yuval Noah Harari', 'price' => 75, 'quantity' => 3],
            ['category' => 'Children', 'title' => 'The Adventures of Tom Sawyer', 'author' => 'Mark Twain', 'price' => 30, 'quantity' => 8],
            ['category' => 'Self-Development', 'title' => 'Atomic Habits', 'author' => 'James Clear', 'price' => 65, 'quantity' => 7],
        ];

        foreach ($books as $data) {
            $category = Category::firstOrCreate(
                ['name_en' => $data['category']],
                [
                    'name_en' => $data['category'],
                    'name_ar' => $data['category'],
                ]
            );

            Book::updateOrCreate(
                ['title' => $data['title']],
                [
                    'category_id' => $category->id,
                    'title'       => $data['title'],
                    'author'      => $data['author'],
                    'description' => 'Sample description for book: ' . $data['title'],
                    'price'       => $data['price'],
                    'quantity'    => $data['quantity'],
                ]
            );
        }
    }
}
