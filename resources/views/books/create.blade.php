<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Book</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @if ($errors->has('isbn'))
        <div class="alert-overlay">
            <div class="alert-message">
                <span class="alert-icon">!</span>
                <h3>Duplicate ISBN!</h3>
                <p>{{ $errors->first('isbn') }}</p>
                <button type="button"
                    onclick="this.parentElement.parentElement.remove()">
                    OK
                </button>
            </div>
        </div>
    @endif

    @include('partials.sidebar')

    <main class="main-content">

    <h1>LIBRARY BOOK BORROWING LOG</h1>
    <h2>NEW BOOK</h2>

    <a href="{{ route('books.index') }}" class="back-link">
    ← Back to Book List
    </a>

    @if($errors->any())
        <ul>
            @foreach($errors->getMessages() as $field => $messages)
                @if($field !== 'isbn')
                    @foreach($messages as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                @endif
            @endforeach
        </ul>
    @endif

    <form action="{{ route('books.store') }}" method="POST" class="book-form">
        @csrf

        <label for="title">Book Title:</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" required>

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
    </main>

    <script src="{{ asset('js/sidebar.js') }}"></script>
    
</body>
</html>