<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('authors');

        if ($request->has('id')) {
            $query->where('id', $request->get('id'));
        }

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('authors', function ($q) use ($search) {
                        $q->where('last_name', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->has('sort')) {
            $sort = $request->get('sort', 'title');
            $direction = $request->get('direction', 'asc');
            $query->orderBy($sort, $direction);
        } else {
            $query->latest('published_at');
        }

        $books = $query->paginate(15);

        $authors = Author::orderBy('last_name')->get();

        if ($request->ajax()) {
            return view('books.table', compact('books', 'authors'));
        }

        return view('books.index', compact('books', 'authors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Max 2MB
            'published_at' => 'required|date',
            'authors' => 'required|array|min:1',
            'authors.*' => 'exists:authors,id'
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('books', $filename, 'public');
            $validated['image'] = $filename;
        }

        $book = Book::create($validated);
        $book->authors()->sync($validated['authors']);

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

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Max 2MB
            'published_at' => 'required|date',
            'authors' => 'required|array|min:1',
            'authors.*' => 'exists:authors,id'
        ]);

        if ($request->hasFile('image')) {
            if ($book->image) {
                Storage::disk('public')->delete('books/' . $book->image);
            }

            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('books', $filename, 'public');
            $validated['image'] = $filename;
        }

        $book->update($validated);
        $book->authors()->sync($validated['authors']);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('books.index');
    }

    public function destroy(Book $book)
    {
        try {
            // Delete image if exists
            if ($book->image) {
                Storage::disk('public')->delete('books/' . $book->image);
            }

            $book->delete();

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
