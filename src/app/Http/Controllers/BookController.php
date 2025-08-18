<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    protected $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

    public function index(Request $request)
    {
        $books = $this->bookService->getFilteredBooks($request);
        $authors = Author::orderBy('last_name')->get();

        if ($request->ajax()) {
            return view('books.table', compact('books', 'authors'));
        }

        return view('books.index', compact('books', 'authors'));
    }

    public function store(BookRequest $request)
    {
        $this->bookService->createBook($request->validated());

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('books.index');
    }

    public function show(Book $book): View
    {
        $book->load('authors');

        return view('books.show', compact('book'));
    }

    public function update(BookRequest $request, Book $book)
    {
        $this->bookService->updateBook($book, $request->validated());

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('books.index');
    }

    public function destroy(Book $book)
    {
        try {
            $this->bookService->deleteBook($book);

            if (request()->ajax()) {
                return response()->json(['success' => true]);
            }

            return redirect()->route('books.index')->with('success', 'Book deleted successfully');
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting book'
                ], 500);
            }

            return redirect()->route('books.index')->with('error', 'Error deleting book');
        }
    }
}
