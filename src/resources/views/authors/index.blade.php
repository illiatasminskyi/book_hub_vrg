@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Our Authors</h1>
    
    <div class="row">
        @foreach($authors as $author)
            <div class="col-md-4 mb-4">
                @include('components.authors.card', ['author' => $author])
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center">
        {{ $authors->links() }}
    </div>
</div>
@endsection
