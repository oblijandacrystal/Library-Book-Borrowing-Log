<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrowing Logs</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @include('partials.sidebar')
    
    <main class="main-content">

    <h1>LIBRARY BOOK BORROWING LOG</h1>
    <h2>BORROWING LOGS</h2>
    


    <form action="{{ route('borrowings.index') }}" method="GET">
        <label for="status">SHOW STATUS:</label>

        <select name="status" id="status">
            <option value="">ALL</option>
            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : ''}}>Borrowed</option>
            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : ''}}>Overdue</option>
            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
        </select>

        <button type="submit">STATUS</button>
    </form>



    <table class="borrowing-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>BOOK TITLE</th>
                <th>BORROWER NAME</th>
                <th>ID NUMBER</th>
                <th>DATE BORROWED</th>
                <th>DUE DATE</th>
                <th>DATE RETURNED</th>
                <th>STATUS</th>
            </tr>
        </thead>

        <tbody>
            @forelse($borrowings as $borrowing)
                <tr>
                    <td>{{ $borrowing->id }}</td>
                    <td>{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->borrower_name }}</td>
                    <td>{{ $borrowing->borrower_id_number }}</td>

                    <td>{{ \Carbon\Carbon::parse($borrowing->borrowed_at)->format('F j, Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($borrowing->due_date)->format('F j, Y') }}</td>

                    <td>
                        {{ $borrowing->returned_at
                            ? \Carbon\Carbon::parse($borrowing->returned_at)->format('F j, Y')
                            : 'Not returned' }}
                    </td>

                    <td>
                        @if($borrowing->returned_at !== null)
                            <span class="status status-returned">Returned</span>
                        @elseif(\Carbon\Carbon::parse($borrowing->due_date)->lt(today()))
                            <span class="status status-overdue">Overdue</span>
                        @else
                            <span class="status status-borrowed">Borrowed</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No borrowing records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </main>

    <script src="{{ asset('js/sidebar.js') }}"></script>
</body>
</html>