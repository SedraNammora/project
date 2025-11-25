@extends("layout.app")
@section("title","show post")
@section("content")

<div class="container mt-5">
    <div class="bg-white p-5 rounded shadow-lg mx-auto" style="max-width: 500px;">
        <h1 class="text-warning text-center mb-4">{{ $posts->title }}</h1>

        <p class="fs-4 text-start mb-3"><strong class="fs-3">Description:</strong> {{ $posts->description }}</p>

        <div class="text-center mb-3">
            <img src="/images/posts/{{ $posts->image }}" class="img-fluid rounded" style="max-height: 250px;">
        </div>

        <p class="fs-6 text-muted text-start mb-4"><strong class="fs-6">Added at:</strong> {{ $posts->created_at }}</p>

        <div class="d-flex gap-2 justify-content-center">
            <a href="{{ route('posts.index') }}" class="btn btn-outline-danger px-4 py-2">Back</a>
            <a href="{{ route('posts.edit', $posts->id) }}" class="btn btn-warning px-4 py-2">Edit Post</a>
        </div>
    </div>
</div>

@endsection