<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'The Alchemist',
                'author' => 'Paulo Coelho',
                'isbn' => '9780062315007',
                'category' => 'Fiction',
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'isbn' => '9780735211292',
                'category' => 'Science',
            ],
            [
                'title' => "Harry Potter and the Philosopher's Stone",
                'author' => 'J.K. Rowling',
                'isbn' => '9780590353427',
                'category' => 'Fiction',
            ],
            [
                'title' => 'The Little Prince',
                'author' => 'Antoine de Saint-Exupery',
                'isbn' => '9780156012195',
                'category' => 'Fiction',
            ],
            [
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'isbn' => '9780547928227',
                'category' => 'Fiction',
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '9780451524935',
                'category' => 'History',
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'category' => 'IT',
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas and Andrew Hunt',
                'isbn' => '9780135957059',
                'category' => 'IT',
            ],
            [
                'title' => 'Python Crash Course',
                'author' => 'Eric Matthes',
                'isbn' => '9781718502703',
                'category' => 'IT',
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '9780061120084',
                'category' => 'Fiction',
            ],
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '9780743273565',
                'category' => 'Fiction',
            ],
            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'isbn' => '9780062316097',
                'category' => 'History',
            ],
            [
                'title' => 'Rich Dad Poor Dad',
                'author' => 'Robert T. Kiyosaki',
                'isbn' => '9781612680194',
                'category' => 'Science',
            ],
            [
                'title' => 'The Psychology of Money',
                'author' => 'Morgan Housel',
                'isbn' => '9780857197689',
                'category' => 'Science',
            ],
            [
                'title' => 'The Subtle Art of Not Giving a F*ck',
                'author' => 'Mark Manson',
                'isbn' => '9780062457714',
                'category' => 'Science',
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['isbn' => $book['isbn']],
                array_merge($book, [
                    'copies_available' => fake()->numberBetween(1, 5),
                ])
            );
        }
    }
}
