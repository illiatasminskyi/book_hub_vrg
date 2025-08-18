<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookService
{
    public function getFilteredBooks($request)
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

            if (in_array($sort, ['first_name', 'last_name'])) {
                $query->join('author_book', 'books.id', '=', 'author_book.book_id')
                      ->join('authors', 'authors.id', '=', 'author_book.author_id')
                      ->orderBy("authors.{$sort}", $direction)
                      ->select('books.*')
                      ->distinct();
            } else {
                $query->orderBy($sort, $direction);
            }
        } else {
            $query->latest('published_at');
        }

        return $query->paginate(15);
    }

    public function createBook($data)
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = $this->handleImageUpload($data['image']);
        }

        $book = Book::create($data);
        $book->authors()->sync($data['authors']);

        return $book;
    }

    public function updateBook(Book $book, $data)
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $this->deleteBookImage($book);
            $data['image'] = $this->handleImageUpload($data['image']);
        }

        $book->update($data);
        $book->authors()->sync($data['authors']);

        return $book;
    }

    public function deleteBook(Book $book)
    {
        $this->deleteBookImage($book);
        return $book->delete();
    }

    private function handleImageUpload(UploadedFile $file): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('books', $filename, 'public');
        return $filename;
    }

    private function deleteBookImage(Book $book): void
    {
        if ($book->image) {
            Storage::disk('public')->delete('books/' . $book->image);
        }
    }
}
