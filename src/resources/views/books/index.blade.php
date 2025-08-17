@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Our Books Collection</h1>
    
    <div class="row">
        @foreach($books as $book)
            <div class="col-md-4 mb-4">
                @include('components.books.card', ['book' => $book])
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center">
        {{ $books->links() }}
    </div>
</div>
@endsection
