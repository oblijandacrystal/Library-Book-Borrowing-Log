<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book List</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('partials.sidebar')
    <main class="main-content">

    <h1>LIBRARY BOOK BORROWING LOG</h1>
    <h2>BOOK LIST</h2>

   @if(session('success'))
        <div class="alert-overlay">
            <div class="alert-message success-message">
                <span class="success-icon">✓</span>

                <h3>Success!</h3>

                <p>{{ session('success') }}</p>

                <button type="button"
                    onclick="this.parentElement.parentElement.remove()">
                    OK
                </button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-overlay">
            <div class="alert-message">
                <span class="alert-icon">!</span>
                <h3>Unable to Delete Book</h3>
                <p>{{ session('error') }}</p>
                <button type="button" onclick="this.parentElement.parentElement.remove()">
                    OK
                </button>
            </div>
        </div>
    @endif

    @if($books->isEmpty())
        <p class="empty-books-message">
            No books is available
        </p>
    @else
    
        <table class="book-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th>Available Copies</th>
                    <th>Details</th>
                </tr>
            </thead>

            <tbody>
                @foreach($books as $book) 
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->isbn }}</td>
                        <td>{{ $book->category }}</td>
                        <td>{{ $book->copies_available }}</td>

                        <td>
                            <div class="action-buttons">

                            <a href="{{ route('books.edit', $book->id) }}" class="action-edit">Edit</a>

                            <form action="{{ route('books.destroy', $book->id) }}" 
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this book?')"
                                style="display: inline-block;">

                                @csrf
                                @method('DELETE')

                                <button type="submit">Delete</button>
                            </form>


                                <a href="{{ route('books.show', $book->id) }}" class="action-view">View</a>
                            </div>
                        </td> 
                    </tr>
                      
                @endforeach
            </tbody>
        </table>
    @endif
    </main>

    <script src="{{ asset('js/sidebar.js') }}"></script>

</body>
</html>