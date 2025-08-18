@extends('layouts.app')

@section('content')
<div class="px-4 py-5 my-5 text-center">
    <h1 class="display-5 fw-bold">Welcome to BookHub</h1>
    <div class="col-lg-6 mx-auto">
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg px-4 gap-3">Browse Books</a>
            <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary btn-lg px-4">Meet Authors</a>
        </div>
    </div>
</div>
@endsection
