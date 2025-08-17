<div class="list-group">
    @foreach($authors as $author)
        <a href="{{ route('authors.show', $author) }}" class="list-group-item list-group-item-action">
            <div class="d-flex w-100 justify-content-between">
                <h6 class="mb-1">{{ $author->first_name }} {{ $author->last_name }}</h6>
                <small>{{ $author->books_count }} books</small>
            </div>
        </a>
    @endforeach
</div>
