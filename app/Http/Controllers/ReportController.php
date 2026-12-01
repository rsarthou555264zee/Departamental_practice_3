<?php

namespace App\Http\Controllers;

use App\Exports\BooksExport;
use App\Models\Book;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    
    public function index(Request $request)
    {
        [$category, $availability] = $this->filters($request);

        return view('reports.index', [
            'books' => $this->query($category, $availability)->get(),
            'category' => $category,
            'availability' => $availability,
            'title' => $this->title($category, $availability),
            'categories' => Book::CATEGORIES,
            'statuses' => Book::STATUSES,
        ]);
    }


    public function exportPdf(Request $request)
    {
        [$category, $availability] = $this->filters($request);

        $pdf = Pdf::loadView('reports.pdf', [
            'books' => $this->query($category, $availability)->get(),
            'title' => $this->title($category, $availability),
            'category' => $category,
            'availability' => $availability,
        ]);

        return $pdf->download($this->fileName($category, $availability).'.pdf');
    }

    
    public function exportExcel(Request $request)
    {
        [$category, $availability] = $this->filters($request);

        return Excel::download(
            new BooksExport($this->query($category, $availability)->get()),
            $this->fileName($category, $availability).'.xlsx'
        );
    }

    
    private function filters(Request $request): array
    {
        $category = $request->query('category');
        $availability = $request->query('availability');

        return [
            in_array($category, Book::CATEGORIES, true) ? $category : null,
            in_array($availability, Book::STATUSES, true) ? $availability : null,
        ];
    }

    
    private function query(?string $category, ?string $availability)
    {
        return Book::query()
            ->filter($category, $availability) 
            ->orderBy('category')
            ->orderBy('title');
    }

    
    private function title(?string $category, ?string $availability): string
    {
        return match (true) {
            $category && $availability => "{$availability} Books — Category: {$category}",
            (bool) $category => "Books by Category: {$category}",
            (bool) $availability => "{$availability} Books",
            default => 'Book Price List',
        };
    }

    private function fileName(?string $category, ?string $availability): string
    {
        $parts = array_filter(['book-report', $category, $availability, now()->format('Y-m-d')]);

        return \Illuminate\Support\Str::slug(implode(' ', $parts));
    }
}
