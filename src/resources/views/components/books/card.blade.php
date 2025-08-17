<div class="card book-card shadow-sm">
    <img src="{{ $book->image }}" class="card-img-top" alt="{{ $book->title }}">
    <div class="card-body">
        <h5 class="card-title">{{ $book->title }}</h5>
        <p class="card-text">{{ Str::limit($book->description, 100) }}</p>
        @if($book->authors->isNotEmpty())
            <p class="card-text">
                <small class="text-muted">
                    By: {{ $book->authors->pluck('last_name')->join(', ') }}
                </small>
            </p>
        @endif
    </div>
    <div class="card-footer bg-transparent border-top-0">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                {{ $book->published_at->format('M d, Y') }}
            </small>
            <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary">Details</a>
        </div>
    </div>
</div>
