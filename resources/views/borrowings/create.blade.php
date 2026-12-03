<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Book</title>
</head>

<body>
    <h1>LIBRARY BOOK BORROWING LOG</h1>
    <h2>BORROW BOOK</h2>

    <h3>Book Information</h3>

    <p>Title: {{ $book->title }}</p>
    <p>Author: {{ $book->author }}</p>
    <p>Available Copies: {{ $book->copies_available }}</p>

    @if($errors->any()) 
        <ul>
            @foreach($errors->all() as $error) 
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if(session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @if($book->copies_available > 0)
        <h3>Borrower Information</h3>

        <form action="{{ route('borrowings.store', $book->id) }}" method="POST">
            @csrf

            <label for="borrower_name">Borrower Name:</label>
            <input
                type="text"
                name="borrower_name"
                id="borrower_name"
                value="{{ old('borrower_name') }}"
                required

            >

            
            <br><br>

            <label for="borrower_id_number">Borrower ID Number:</label>
            <input
                type="text"
                name="borrower_id_number"
                id="borrower_id_number"
                value="{{ old('borrower_id_number') }}"
                required
            >

            <br><br>

            <label for="due_date">Due Date:</label>
            <input
                type="date"
                name="due_date"
                id="due_date"
                value="{{ old('due_date') }}"
                min="{{ now()->addDay()->format('Y-m-d') }}"
                required
            >

            <br><br>

            <button type="submit">BORROW BOOK</button>
        </form>

    @else
        <p>No available copies of this book.</p>
    @endif

    <br>
    
    <a href="{{ route('books.show', $book->id) }}">Back to BOOK LIST</a>


</body>
</html>
    