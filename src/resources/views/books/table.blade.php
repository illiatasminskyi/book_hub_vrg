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
                    <td>{{ Str::limit($book->description, 100) }}</td>
                    <td>
                        @if($book->image)
                            <img src="{{ Storage::disk('public')->url('books/' . $book->image) }}" 
                                 alt="{{ $book->title }}" 
                                 class="img-thumbnail"
                                 style="max-height: 50px;">
                        @else
                            <span class="text-muted">No image</span>
                        @endif
                    </td>
                    <td>
                        {{ $book->authors->pluck('last_name')->join(', ') }}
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
