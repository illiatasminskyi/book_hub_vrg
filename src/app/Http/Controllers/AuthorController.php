<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(): View
    {
        $authors = Author::withCount('books')
            ->orderBy('last_name')
            ->paginate(12);

        return view('authors.index', compact('authors'));
    }

    public function show(Author $author): View
    {
        $author->load(['books' => function ($query) {
            $query->latest('published_at');
        }]);
        
        return view('authors.show', compact('author'));
    }
}
