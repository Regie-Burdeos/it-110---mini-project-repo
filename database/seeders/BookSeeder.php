<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ["Harry Potter and the Sorcerer's Stone", 'J.K. Rowling', '9780590353427', 'Fiction'],
            ['The Hobbit', 'J.R.R. Tolkien', '9780547928227', 'Fiction'],
            ['To Kill a Mockingbird', 'Harper Lee', '9780061120084', 'Fiction'],
            ['1984', 'George Orwell', '9780451524935', 'Fiction'],
            ['The Great Gatsby', 'F. Scott Fitzgerald', '9780743273565', 'Fiction'],
            ['Pride and Prejudice', 'Jane Austen', '9780141439518', 'Fiction'],
            ['The Alchemist', 'Paulo Coelho', '9780062315007', 'Fiction'],
            ['The Little Prince', 'Antoine de Saint-Exupery', '9780156012195', 'Fiction'],
            ['Noli Me Tangere', 'Jose Rizal', '9780140390971', 'Fiction'],
            ['The Diary of a Young Girl', 'Anne Frank', '9780553296983', 'History'],
            ['Sapiens', 'Yuval Noah Harari', '9780062316097', 'History'],
            ['A Brief History of Time', 'Stephen Hawking', '9780553380163', 'Science'],
            ['Cosmos', 'Carl Sagan', '9780345539434', 'Science'],
            ['Clean Code', 'Robert C. Martin', '9780132350884', 'IT'],
            ['The Pragmatic Programmer', 'Andrew Hunt', '9780135957059', 'IT'],
        ];

        foreach ($books as [$title, $author, $isbn, $category]) {
            Book::create([
                'title' => $title,
                'author' => $author,
                'isbn' => $isbn,
                'category' => $category,
                'copies_available' => 3,
            ]);
        }
    }
}