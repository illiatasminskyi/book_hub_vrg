<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $query = Author::with('books')->withCount('books');

        if ($request->has('id')) {
            $query->where('id', $request->get('id'));
        }

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('last_name', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%");
            });
        }

        if ($request->has('sort')) {
            $sort = $request->get('sort', 'last_name');
            $direction = $request->get('direction', 'asc');
            $query->orderBy($sort, $direction);
        } else {
            $query->orderBy('last_name');
        }

        $authors = $query->paginate(15);

        if ($request->ajax()) {
            return view('authors.table', compact('authors'));
        }

        return view('authors.index', compact('authors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'last_name' => 'required|string|min:3|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
        ]);

        $author = Author::create($validated);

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

    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'last_name' => 'required|string|min:3|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
        ]);

        $author->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('authors.index');
    }

    public function destroy(Author $author)
    {
        try {
            $author->delete();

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
