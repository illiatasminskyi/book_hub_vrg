<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Image</th>
                <th>Authors</th>
                <th>Published</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>
                        <span 
                            class="description-text"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="{{ $book->description }}"
                        >
                            {{ Str::limit($book->description, 30) }}
                        </span>
                    </td>
                    <td>
                        @if($book->image)
                            <a href="{{ Storage::disk('public')->url('books/' . $book->image) }}" 
                               data-fancybox
                               data-caption="{{ $book->title }}">
                                <img src="{{ Storage::disk('public')->url('books/' . $book->image) }}" 
                                     alt="{{ $book->title }}" 
                                     class="img-thumbnail"
                                     style="max-height: 50px;">
                            </a>
                        @else
                            <span class="text-muted">No image</span>
                        @endif
                    </td>
                    <td>
                        @foreach($book->authors as $author)
                            <a href="{{ route('authors.index', ['id' => $author->id]) }}" class="text-decoration-none">
                                {{ $author->last_name }}@if(!$loop->last), @endif
                            </a>
                        @endforeach
                    </td>
                    <td>{{ $book->published_at->format('Y-m-d') }}</td>
                    <td>
                        <button 
                            class="btn btn-sm btn-primary edit-book" 
                            data-book="{{ json_encode($book) }}"
                            data-authors="{{ json_encode($book->authors->pluck('id')) }}"
                        >
                            Edit
                        </button>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger delete-book">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="d-flex justify-content-center">
    {{ $books->links() }}
</div>

<script>
    $(document).ready(function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl, {
                html: true,
                delay: { show: 100, hide: 300 }
            });
        });
    });
</script>
