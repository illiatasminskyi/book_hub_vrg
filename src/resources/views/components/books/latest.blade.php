<div class="list-group">
    @foreach($books as $book)
        <a href="{{ route('books.show', $book) }}" class="list-group-item list-group-item-action">
            <div class="d-flex w-100 justify-content-between">
                <h6 class="mb-1">{{ $book->title }}</h6>
                <small>{{ $book->published_at->format('Y') }}</small>
            </div>
        </a>
    @endforeach
</div>
