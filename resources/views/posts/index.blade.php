@extends('layout.app')
@section('title', 'post')
@section('content')

<div class="text-center my-4">
    <a href="{{ route('posts.create') }}" class="btn btn-warning fw-bold px-4 py-2">
      <h3>  Add New Post </h3>
    </a>
</div>

<div class="container mt-4">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 justify-content-start">
        @forelse ($posts as $post)
            <div class="col d-flex">
                <div class="card shadow border border-2  d-flex flex-column "
                     style="width:450px ; height:550px">
                    <div class="text-center p-3 bg-warning bg-opacity-25 ">
                        <img src="{{ asset('images/posts/'.$post->image) }}" 
                             alt="{{ $post->title }}" 
                             class="img-fluid rounded img-thumbnail" 
                             style="height: 120px; object-fit: cover;">
                    </div>
                    <div class="card-body d-flex flex-column text-center bg-light">
                        <h5 class="card-title text-warning fst-italic mb-2">{{ $post->title }}</h5>
                        <div class="flex-grow-1 overflow-auto">
                        <p class="card-text fs-5 mb-3 text-start ">{{ $post->description }}</p>
                        </div>
                        <div class="d-flex gap-2 justify-content-center fs-4 mt-auto">
                            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-warning btn-sm ">
                                Read More
                            </a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm flex-fill">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <h3 class="text-center">There are no posts</h3>
        @endforelse
    </div>
</div>

@endsection