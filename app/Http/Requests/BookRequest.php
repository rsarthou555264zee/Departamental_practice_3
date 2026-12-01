<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(Book::CATEGORIES)],
            'unit_price' => ['bail', 'required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'description' => ['required', 'string'],
            'availability_status' => ['required', Rule::in(Book::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The book title is required.',
            'author.required' => 'The author is required.',
            'category.required' => 'Please choose a category.',
            'category.in' => 'The category must be Fiction, Nonfiction, Academic, or Children\'s Books.',
            'unit_price.required' => 'The unit price is required.',
            'unit_price.numeric' => 'The unit price must be a number.',
            'unit_price.min' => 'The unit price cannot be negative.',
            'unit_price.decimal' => 'The unit price can have at most two decimal places.',
            'description.required' => 'The description is required.',
            'availability_status.required' => 'Please choose an availability status.',
            'availability_status.in' => 'The availability status must be Available or Unavailable.',
        ];
    }
}
