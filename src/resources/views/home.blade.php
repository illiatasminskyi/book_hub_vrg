@extends('layouts.app')

@section('content')
<div class="px-4 py-5 my-5 text-center">
    <h1 class="display-5 fw-bold">Welcome to BookHub</h1>
    <div class="col-lg-6 mx-auto">
        <p class="lead mb-4">
            Discover your next favorite book or author in our extensive collection.
        </p>
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg px-4 gap-3">Browse Books</a>
            <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary btn-lg px-4">Meet Authors</a>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-6">
            <h2>Latest Books</h2>
            @include('components.books.latest', ['books' => $latestBooks])
        </div>
        <div class="col-md-6">
            <h2>Featured Authors</h2>
            @include('components.authors.featured', ['authors' => $featuredAuthors])
        </div>
    </div>
</div>
@endsection
