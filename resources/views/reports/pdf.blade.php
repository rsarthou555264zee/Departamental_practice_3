<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
</head>
<body>
    <h2>Bookstore Inventory Report</h2>
    <h3>{{ $title }}</h3>
    <p>
        Category: {{ $category ?? 'All' }} &nbsp;|&nbsp;
        Availability: {{ $availability ?? 'All' }} &nbsp;|&nbsp;
        Records: {{ $books->count() }} &nbsp;|&nbsp;
        Generated: {{ now()->format('M d, Y h:i A') }}
    </p>

    @if ($books->isEmpty())
        <p><strong>No books match the selected filters.</strong></p>
    @else
        {{-- "PHP" is used instead of the peso sign because the default PDF font has no peso glyph. --}}
        <table border="1" cellpadding="5" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Unit Price (PHP)</th>
                    <th>Availability Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $book)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category }}</td>
                        <td align="right">{{ number_format($book->unit_price, 2) }}</td>
                        <td>{{ $book->availability_status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
