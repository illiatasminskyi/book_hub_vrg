@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Books</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBookModal">
            <i class="bi bi-plus-lg"></i> Add New Book
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            @if(request()->has('id'))
                @if($books->count() > 0)
                    <div class="alert alert-info mb-3">
                        Showing selected book
                        <a href="{{ route('books.index') }}" class="float-end text-decoration-none">
                            <i class="bi bi-x-lg"></i> Show all books
                        </a>
                    </div>
                @endif
            @endif

            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="search" class="form-control" placeholder="Search by title or author...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-sort-alpha-down"></i>
                        </span>
                        <select id="sort" class="form-select">
                            <option value="title,asc">Title (A-Z)</option>
                            <option value="title,desc">Title (Z-A)</option>
                            <option value="published_at,desc">Newest First</option>
                            <option value="published_at,asc">Oldest First</option>
                        </select>
                    </div>
                </div>
            </div>

            <div id="books-table">
                @include('books.table')
            </div>
        </div>
    </div>
</div>

@include('books.modals.create')
@include('books.modals.edit')
@endsection

@push('scripts')
<script>
    $('.form-select[multiple]').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Select authors'
    });

    let searchTimer;
    
    $('#search, #sort').on('input change', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(refreshTable, 300);
    });

    function refreshTable() {
        const search = $('#search').val();
        const [sort, direction] = $('#sort').val().split(',');
        
        $.get("{{ route('books.index') }}", {
            search: search,
            sort: sort,
            direction: direction
        }, function(data) {
            $('#books-table').html(data);
        });
    }
</script>
@endpush
