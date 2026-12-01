@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
    <h2>Edit Book: {{ $book->title }}</h2>

    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')
        @include('books._form')

        <button type="submit">Update Book</button>
        <a href="{{ route('books.show', $book) }}">Cancel</a>
    </form>
@endsection