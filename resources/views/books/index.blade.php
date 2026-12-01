<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Library</title>
</head>
<body>
    <h1>LIBRARY BOOK BORROWING LOG</h1>
    <h2>BOOK LIST</h2>

    @if(session('success')) 
        <p>{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @if($books->isEmpty())
        <p>No books is available</p>
    @else
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th>Available Copies</th>
                    <th>Manage</th>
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
                            <a href="{{ route('books.edit', $book->id) }}">Edit</a>

                            <form action="{{ route('books.destroy', $book->id) }}" 
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this book?')"
                                style="display: inline-block;">

                                @csrf
                                @method('DELETE')

                                <button type="submit">Delete</button>
                            </form>
                        </td> 

                            <td>
                                <a href="{{ route('books.show', $book->id) }}">View</a>
                            </td>  
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>