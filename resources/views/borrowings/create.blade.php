<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Book</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    @include('partials.sidebar')

    <main class="main-content">

        <h1>LIBRARY BOOK BORROWING LOG</h1>

    <div class="borrow-page-header">

        <h2>BORROW BOOK</h2>

        <a class="back-link" href="{{ route('books.show', $book->id) }}">
            ← Back to Book Details
        </a>
    </div>

    <div class="borrow-book-container">  

    <section class="borrow-book-info">
        <h3>Book Information</h3>

        <div class="book-info-table">

            <div class="book-info-row">
                <strong>Title:</strong>
                <span>{{ $book->title }}</span>
            </div>

            <div class="book-info-row">
                <strong>Author:</strong>
                <span>{{ $book->author }}</span>
            </div>

            <div class="book-info-row">
                <strong>Available Copies:</strong>
                <span>{{ $book->copies_available }}</span>
            </div>
        </div>
    </section>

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

    <section class="borrow-book-container">

        <h3>Borrower Information</h3>

        <form action="{{ route('borrowings.store', $book->id) }}" method="POST"
            class="borrow-form">

            @csrf

            <div class="form-group">
                <label for="borrower_name">Borrower Name:</label>
                    <input
                        type="text"
                        name="borrower_name"
                        id="borrower_name"
                        value="{{ old('borrower_name') }}"
                        required>
            </div>

            <div class="form-group">
                <label for="borrower_id_number">Borrower ID Number:</label>
                    <input
                        type="text"
                        name="borrower_id_number"
                        id="borrower_id_number"
                        value="{{ old('borrower_id_number') }}"
                        required>
            </div>

            <div class="form-group">
                <label for="due_date">Due Date:</label>
                    <input
                        type="date"
                        name="due_date"
                        id="due_date"
                        value="{{ old('due_date') }}"
                        min="{{ now()->addDay()->format('Y-m-d') }}"
                        required>
            </div>

                <button type="submit">BORROW BOOK</button>
        </form>
    </section>

        @else
            <p class="error">No available copies of this book.</p>
        @endif

    </div>
</main>

    <script src="{{ asset('js/sidebar.js') }}"></script>

</body>
</html>
    