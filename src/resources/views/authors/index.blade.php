@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Authors</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAuthorModal">
            <i class="bi bi-plus-lg"></i> Add New Author
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            @if(request()->has('id'))
                @php
                    $filteredAuthor = $authors->first();
                @endphp
                @if($filteredAuthor)
                    <div class="alert alert-info mb-3">
                        Showing results for author: {{ $filteredAuthor->first_name }} {{ $filteredAuthor->last_name }}
                        <a href="{{ route('authors.index') }}" class="float-end text-decoration-none">
                            <i class="bi bi-x-lg"></i> Clear filter
                        </a>
                    </div>
                @endif
            @endif

            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="search" class="form-control" placeholder="Search by name...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-sort-alpha-down"></i>
                        </span>
                        <select id="sort" class="form-select">
                            <option value="last_name,asc">Last Name (A-Z)</option>
                            <option value="last_name,desc">Last Name (Z-A)</option>
                            <option value="first_name,asc">First Name (A-Z)</option>
                            <option value="first_name,desc">First Name (Z-A)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div id="authors-table">
                @include('authors.table')
            </div>
        </div>
    </div>
</div>

@include('authors.modals.create')
@include('authors.modals.edit')
@endsection

@push('scripts')
<script>
    let searchTimer;

    $('#search, #sort').on('input change', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(refreshTable, 300);
    });

    function refreshTable() {
        const search = $('#search').val();
        const [sort, direction] = $('#sort').val().split(',');

        $.get("{{ route('authors.index') }}", {
            search: search,
            sort: sort,
            direction: direction
        }, function(data) {
            $('#authors-table').html(data);
        });
    }
</script>
@endpush
