@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
    <h2>Add Book</h2>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        @include('books._form')

        <button type="submit">Save Book</button>
        <a href="{{ route('books.index') }}">Cancel</a>
    </form>
@endsection