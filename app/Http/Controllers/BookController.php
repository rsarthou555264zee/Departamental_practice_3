<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;

class BookController extends Controller
{
    
    public function index()
    {
        $books = Book::orderBy('title')->paginate(15);

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create', [
            'categories' => Book::CATEGORIES,
            'statuses' => Book::STATUSES,
        ]);
    }

    public function store(BookRequest $request)
    {
        $book = $request->user()->books()->create($request->validated());

        return redirect()->route('books.show', $book)->with('success', 'Book added successfully.');
    }

    public function show(Book $book)
    {
        $book->load('user');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', [
            'book' => $book,
            'categories' => Book::CATEGORIES,
            'statuses' => Book::STATUSES,
        ]);
    }

    public function update(BookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return redirect()->route('books.show', $book)->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $title = $book->title;
        $book->delete();

        return redirect()->route('books.index')->with('success', "\"{$title}\" was deleted.");
    }
}
