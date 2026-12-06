<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @include('partials.sidebar')
    <main class="main-content">

    <h1>LIBRARY BOOK BORROWING LOG</h1>
    <h2>EDIT BOOK</h2>

    <a href="{{ route('books.index') }}" class="back-link">
    ← Back to Book List
    </a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('books.update', $book->id) }}" method="POST" class="book-form">
        @csrf
        @method('PUT')

        <label for="title">Book Title:</label>
        <input type="text" name="title" id="title"
            value="{{ old('title', $book->title) }}" required>
        <br><br>

        <label for="author">Author:</label>
        <input type="text" name="author" id="author"
            value="{{ old('author', $book->author) }}" required>
        <br><br>

        <label for="isbn">ISBN:</label>
        <input type="text" name="isbn" id="isbn"
            value="{{ old('isbn', $book->isbn) }}" required>
        <br><br>

        <label for="category">Category:</label>
        <input type="text" name="category" id="category"
            value="{{ old('category', $book->category) }}" required>
        <br><br>

        <label for="copies_available">Available Copies:</label>
        <input type="number" name="copies_available" id="copies_available"
            min="0" value="{{ old('copies_available', $book->copies_available) }}" required>
        <br><br>

        <button type="submit">Update Book</button>
    </form>

    <br>
</main>

    <script src="{{ asset('js/sidebar.js') }}"><script>
</body>
</html>