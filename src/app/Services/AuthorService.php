<?php

namespace App\Services;

use App\Models\Author;

class AuthorService
{
    public function getFilteredAuthors($request)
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

        return $query->paginate(15);
    }

    public function createAuthor($data)
    {
        return Author::create($data);
    }

    public function updateAuthor(Author $author, $data)
    {
        return $author->update($data);
    }

    public function deleteAuthor(Author $author)
    {
        return $author->delete();
    }
}
