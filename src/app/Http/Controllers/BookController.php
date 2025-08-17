<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(): View
    {
        $books = Book::with('authors')
            ->latest('published_at')
            ->paginate(12);

        return view('books.index', compact('books'));
    }

    public function show(Book $book): View
    {
        $book->load('authors');
        
        return view('books.show', compact('book'));
    }
}
