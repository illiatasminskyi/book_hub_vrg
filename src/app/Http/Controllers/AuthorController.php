<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthorRequest;
use App\Models\Author;
use App\Services\AuthorService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthorController extends Controller
{
    protected $authorService;

    public function __construct(AuthorService $authorService)
    {
        $this->authorService = $authorService;
    }
    public function index(Request $request)
    {
        $authors = $this->authorService->getFilteredAuthors($request);

        if ($request->ajax()) {
            return view('authors.table', compact('authors'));
        }

        return view('authors.index', compact('authors'));
    }

    public function store(AuthorRequest $request)
    {
        $this->authorService->createAuthor($request->validated());

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('authors.index');
    }

    public function show(Author $author): View
    {
        $author->load(['books' => function ($query) {
            $query->latest('published_at');
        }]);
        
        return view('authors.show', compact('author'));
    }

    public function update(AuthorRequest $request, Author $author)
    {
        $this->authorService->updateAuthor($author, $request->validated());

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('authors.index');
    }

    public function destroy(Author $author)
    {
        try {
            $this->authorService->deleteAuthor($author);

            if (request()->ajax()) {
                return response()->json(['success' => true]);
            }

            return redirect()->route('authors.index')->with('success', 'Author deleted successfully');
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete author with associated books'
                ], 422);
            }

            return redirect()->route('authors.index')
                ->with('error', 'Cannot delete author with associated books');
        }
    }
}
