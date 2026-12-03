<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function create(Book $book) {
        return view('borrowings.create', compact('book'));
    }

    public funCtion store(Request $request, Book $book) {
        if($book->copies_available < 1) {
            return back()->with('error', 'No available copies of this book!');
        } 

        $validated = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:50',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $book->borrowings()->create([
            'borrower_name' => $validated['borrower_name'],
            'borrower_id_number' => $validated['borrower_id_number'],
            'borrowed_at' => now()->toDateString(),
            'due_date' => $validated['due_date'],
        ]);

        $book->decrement('copies_available');

        return redirect()->route('books.show', $book->id)
            ->with('success', 'Book borrowed successfully!');
    }
}
