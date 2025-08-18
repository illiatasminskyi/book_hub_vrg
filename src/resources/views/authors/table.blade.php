<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Middle Name</th>
                <th>Books</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($authors as $author)
                <tr>
                    <td>{{ $author->last_name }}</td>
                    <td>{{ $author->first_name }}</td>
                    <td>{{ $author->middle_name }}</td>
                    <td style="width: 30%; white-space: normal;">
                        <div class="books-list">
                            @foreach($author->books as $book)
                                <a href="{{ route('books.index', ['id' => $book->id]) }}" class="book-link">
                                    {{ $book->title }}@if(!$loop->last),@endif
                                </a>
                            @endforeach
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
</div>
<div class="d-flex justify-content-center">
    {{ $authors->links() }}
</div>
