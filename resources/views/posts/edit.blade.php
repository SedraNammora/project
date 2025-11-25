@extends("layout.app")
@section("title","edit post")
@section("content")

<div class="container mt-5">
    <h1 class="text-warning text-center mb-4 fs-4">Update {{ $posts->title }} Post</h1>

    <form action="{{ route('posts.update', $posts->id) }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-5 rounded shadow-lg mx-auto" style="max-width: 600px;">
        @csrf
        @method("PUT")

        <div class="mb-4">
            <input type="text" name="title" placeholder="Title" value="{{ $posts->title }}" 
                   class="form-control border-warning fs-6">
        </div>

        <div class="mb-4">
            <textarea name="description" placeholder="Post description" class="form-control border-warning fs-7" rows="4">{{ $posts->description }}</textarea>
        </div>

        <div class="mb-4 text-center">
            <input type="file" name="image" id="image" class="d-none">
            <label for="image" class="btn btn-light w-100 p-0 border-warning">
                <img src="/images/posts/{{ $posts->image }}" class="img-fluid rounded" style="max-height: 200px; object-fit: cover;">
            </label>
        </div>

        <div class="text-center">
            <input type="submit" value="Send" class="btn btn-warning btn-lg px-5 py-2">
        </div>
    </form>
</div>

@endsection