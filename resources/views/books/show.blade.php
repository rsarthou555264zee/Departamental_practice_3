@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <h2>Book Details</h2>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th align="left">Title</th><td>{{ $book->title }}</td></tr>
        <tr><th align="left">Author</th><td>{{ $book->author }}</td></tr>
        <tr><th align="left">Category</th><td>{{ $book->category }}</td></tr>
        <tr><th align="left">Unit Price</th><td>&#8369;{{ number_format($book->unit_price, 2) }}</td></tr>
        <tr><th align="left">Availability Status</th><td>{{ $book->availability_status }}</td></tr>
        <tr><th align="left">Description</th><td>{!! nl2br(e($book->description)) !!}</td></tr>
        <tr><th align="left">Added By</th><td>{{ $book->user?->name ?? 'N/A' }}</td></tr>
        <tr><th align="left">Created</th><td>{{ $book->created_at->format('M d, Y h:i A') }}</td></tr>
        <tr><th align="left">Last Updated</th><td>{{ $book->updated_at->format('M d, Y h:i A') }}</td></tr>
    </table>

    <div>
        <a href="{{ route('books.edit', $book) }}">Edit</a>
        @include('books._delete')
        <a href="{{ route('books.index') }}">Back to Book List</a>
    </div>
@endsection
