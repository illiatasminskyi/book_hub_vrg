<div class="table-responsive">
    @if($authors->isEmpty())
        <div class="alert alert-info" role="alert">
            No authors found
        </div>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Last Name</th>
                    <th scope="col">First Name</th>
                    <th scope="col">Middle Name</th>
                    <th scope="col">Books</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
        <tbody>
            @foreach($authors as $author)
                <tr>
                    <td>{{ $author->last_name }}</td>
                    <td>{{ $author->first_name }}</td>
                    <td>{{ $author->middle_name }}</td>
                    <td class="text-wrap" style="width: 50%;">
                        <div class="books-list">
                            @forelse($author->books as $book)
                                <a href="{{ route('books.index', ['id' => $book->id]) }}" class="book-link">
                                    {{ $book->title }}@if(!$loop->last),@endif
                                </a>
                            @empty
                                <span class="text-muted">No books</span>
                            @endforelse
                        </div>
                    </td>
                    <td>
                        <button 
                            class="btn btn-sm btn-primary edit-author" 
                            data-author="{{ json_encode($author) }}"
                        >
                            Edit
                        </button>
                        <form action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger delete-author">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@if($authors->hasPages())
    <div class="d-flex justify-content-center mt-3">
        {{ $authors->links() }}
    </div>
@endif
