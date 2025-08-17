<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestBooks = Book::latest('published_at')->take(5)->get();
        $featuredAuthors = Author::withCount('books')
            ->orderByDesc('books_count')
            ->take(5)
            ->get();

        return view('home', compact('latestBooks', 'featuredAuthors'));
    }
}
