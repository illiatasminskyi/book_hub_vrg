<div class="card author-card shadow-sm">
    <div class="card-body">
        <h5 class="card-title">
            {{ $author->first_name }} {{ $author->last_name }}
            @if($author->middle_name)
                <br><small class="text-muted">{{ $author->middle_name }}</small>
            @endif
        </h5>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="btn-group">
                <a href="{{ route('authors.show', $author) }}" 
                   class="btn btn-sm btn-outline-primary">View Profile</a>
                <a href="{{ route('books.index', ['author' => $author->id]) }}" 
                   class="btn btn-sm btn-primary">View Books</a>
            </div>
            <small class="text-muted">
                {{ $author->books_count }} {{ Str::plural('book', $author->books_count) }}
            </small>
        </div>
    </div>
</div>
