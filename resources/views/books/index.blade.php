@extends('layouts.app')

@section('title', 'Book List')

@section('content')
    <h2>Book List</h2>

    <p><a href="{{ route('books.create') }}">+ Add Book</a></p>

    @if ($books->isEmpty())
        <p>No books have been added yet.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Unit Price</th>
                    <th>Availability</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $book)
                    <tr>
                        <td>{{ $books->firstItem() + $loop->index }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category }}</td>
                        <td align="right">&#8369;{{ number_format($book->unit_price, 2) }}</td>
                        <td>{{ $book->availability_status }}</td>
                        <td>
                            <a href="{{ route('books.show', $book) }}">View</a> |
                            <a href="{{ route('books.edit', $book) }}">Edit</a>
                            @include('books._delete')
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p>Showing {{ $books->firstItem() }}&ndash;{{ $books->lastItem() }} of {{ $books->total() }} books.</p>

        {{-- Simple text pagination (no CSS) --}}
        <p>
            @if ($books->onFirstPage()) &laquo; Previous @else <a href="{{ $books->previousPageUrl() }}">&laquo; Previous</a> @endif
            | Page {{ $books->currentPage() }} of {{ $books->lastPage() }} |
            @if ($books->hasMorePages()) <a href="{{ $books->nextPageUrl() }}">Next &raquo;</a> @else Next &raquo; @endif
        </p>
    @endif
@endsection
