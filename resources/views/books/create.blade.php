<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book</title>
</head>
<body>
    <h1>LIBRARY BOOK BORROWING LOG</h1>
    <h2>ADD NEW BOOK</h2>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        <ul>
    @endif

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <label for="title">Book Title:</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" require>

        <br><br>

        <label for="author">Author:</label>
        <input type="text" name="author" id="author" value="{{ old('author') }}" required>
        
        <br><br>

        <label for="isbn">ISBN:</label>
        <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}" required>

        <br><br>

        <label for="category">Category:</label>
        <input type="text" name="category" id="category" value="{{ old('category') }}" required>

        <br><br>

        <label for="copies_available">Available Copies:</label>
        <input type="number" name="copies_available" id="copies_available" min="0" value="{{ old('copies_available', 1) }}" required>

        <br><br>

        <button type="submit">SAVE BOOKS</button>
    </form>

    <br>

    <a href="{{ route('books.index') }}">Back to BOOK LIST</a>

    
</body>
</html>