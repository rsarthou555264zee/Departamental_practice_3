<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BooksExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    private int $row = 0;

    public function __construct(private Collection $books)
    {
    }

    public function collection(): Collection
    {
        return $this->books;
    }

    public function headings(): array
    {
        return ['#', 'Title', 'Author', 'Category', 'Unit Price (PHP)', 'Availability Status'];
    }

    public function map($book): array
    {
        return [
            ++$this->row,
            $book->title,
            $book->author,
            $book->category,
            (float) $book->unit_price,
            $book->availability_status,
        ];
    }
}
