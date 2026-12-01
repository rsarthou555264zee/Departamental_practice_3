@extends('layouts.app')

@section('title', 'Inventory Reports')

@section('content')
    <h2>Book Inventory Reports</h2>

    <p>
        Quick reports:
        <a href="{{ route('reports.index', ['availability' => 'Available']) }}">Available Books</a> |
        <a href="{{ route('reports.index', ['availability' => 'Unavailable']) }}">Unavailable Books</a> |
        <a href="{{ route('reports.index') }}">Book Price List (all books)</a> |
        Books by Category: choose a category below.
    </p>

    {{-- Filters are sent with GET so the URL can be reused by the export links. --}}
    <form action="{{ route('reports.index') }}" method="GET">
        <fieldset>
            <legend>Filters</legend>

            <label for="category">Category:</label>
            <select id="category" name="category">
                <option value="">All Categories</option>
                @foreach ($categories as $option)
                    <option value="{{ $option }}" @selected($category === $option)>{{ $option }}</option>
                @endforeach
            </select>

            <label for="availability">Availability:</label>
            <select id="availability" name="availability">
                <option value="">All Statuses</option>
                @foreach ($statuses as $option)
                    <option value="{{ $option }}" @selected($availability === $option)>{{ $option }}</option>
                @endforeach
            </select>

            <button type="submit">Apply Filters</button>
            <a href="{{ route('reports.index') }}">Reset Filters</a>
        </fieldset>
    </form>

    <h3>{{ $title }}</h3>
    <p>
        Category: <strong>{{ $category ?? 'All' }}</strong> &nbsp;
        Availability: <strong>{{ $availability ?? 'All' }}</strong> &nbsp;
        Records found: <strong>{{ $books->count() }}</strong>
    </p>

    @if ($books->isEmpty())
        <p><strong>No books match the selected filters.</strong></p>
    @else
        {{-- Export links carry the same filters, so exports match this table. --}}
        @php($filters = array_filter(['category' => $category, 'availability' => $availability]))
        <p>
            Export:
            <a href="{{ route('reports.export.pdf', $filters) }}">Download PDF</a> |
            <a href="{{ route('reports.export.excel', $filters) }}">Download Excel (.xlsx)</a>
        </p>

        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Unit Price</th>
                    <th>Availability Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $book)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category }}</td>
                        <td align="right">&#8369;{{ number_format($book->unit_price, 2) }}</td>
                        <td>{{ $book->availability_status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
