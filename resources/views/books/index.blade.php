<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Library</title>
</head>
<body>
    <h1>Library Book Borrowing Log</h1>
    <h2>Book List</h2>

    @if(session('success')) 
        <p>{{ session('success') }}</p>
    @endif

    @if($books->isEmpty())
        <p>No books is available</p>
    @else
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>TITLE</th>
                    <th>AUTHOR</th>
                    <th>ISBN</th>
                    <th>CATEGORY</th>
                    <th>AVAILABLE COPIES</th>
                    <th>ACTION</th>
                </tr>
            </thead>

            <tbody>
                @foreach($books as $book) 
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->isbn }}</td>
                        <td>{{ $book->category }}</td>
                        <td>{{ $book->copies_available }}</td>
                        <td><a href="{{ route('books.edit', $book->id) }}">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>