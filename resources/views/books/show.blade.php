<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details</title>
</head>

<body>
    <h1>LIBRARY BOOK BORROWING LOG</h1>
    <h2>BOOK DETAILS</h2>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <p><strong>Book ID:</strong> <span>{{ $book->id }}</span></p>
    <p><strong>Title:</strong> <span>{{ $book-> title }}</span></p>
    <p><strong>Author:</strong> <span>{{ $book-> author }}</span></p>
    <p><strong>ISBN:</strong> <span>{{ $book-> isbn }}</span></p>
    <p><strong>Category:</strong> <span>{{ $book-> category }}</span></p>
    <p><strong>Available Copies:</strong><span>{{ $book-> copies_available }}</span></p>

    <a href= "{{ route('borrowings.create', $book->id) }}">Borrow This Book</a> 

    <h2>BORROWING HISTORY</h2>

    @if($book->borrowings->isEmpty())
        <p>No borrowing records found for this book.</p>
    @else
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Borrower Name</th>
                    <th>Borrower ID</th>
                    <th>Borrower Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Details</th>
                </tr>
            </thead>

            <tbody>
                @foreach($book->borrowings as $borrowing)
                    <tr>
                        <td>{{ $borrowing->borrower_name }}</td>
                        <td>{{ $borrowing->borrower_id_number }}</td>
                        <td>{{ \Carbon\Carbon::parse($borrowing->borrowed_at)->format('F j, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($borrowing->due_date)->format('F j, Y') }}</td>
                        <td>{{ $borrowing->returned_at 
                                ? \Carbon\Carbon::parse($borrowing->returned_at)->format('F j, Y') 
                                : 'Not returned' }}</td>

                        <td>
                            @if($borrowing->returned_at == null)
                                <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    
                                    <button type="submit">RETURN BOOK</button>
                                </form>
                            
                            @else
                                Returned
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif


    <a href="{{ route('books.index') }}">Back to BOOK LIST</a>

</body>
</html>