<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder {
    public function run(): void {

        $books = Book::orderBy('id')->get();

        foreach($books->skip(4)->take(4) as $book) {
            Borrowing::factory() 
                ->returned()
                ->create([
                    'book_id' => $book->id,
                ]);
        }

        foreach($books->skip(4)->take(3) as $book) {
            Borrowing::factory() 
                ->borrowed()
                ->create([
                    'book_id' => $book->id,
                ]);

            $book->decrement('copies_available');
        }

        foreach($books->skip(7)->take(3) as $book) {
            Borrowing::factory() 
                ->overdue()
                ->create([
                    'book_id' => $book->id,
                ]);

            $book->decrement('copies_available');
        }
        
    }
}

