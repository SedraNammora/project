@extends("layout.app")
@section("title","add post")
@section("content")

<div class="container mt-5">
    <h1 class="text-warning text-center mb-4">Add New Post</h1>

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-5 rounded shadow-lg mx-auto" style="max-width: 600px;">
        @csrf

        <div class="mb-4">
            <input type="text" name="title" placeholder="Title" class=" form-control border-warning">
        </div>

        <div class=mb-4 border-warning">
            <textarea name="description" placeholder="Post description" class="form-control border-warning" rows="5"></textarea>
        </div>

        <div class="mb-4 ">
            <input type="file" name="image" class="form-control border-warning ">
        </div>

        <div class="text-center">
            <input type="submit" value="Send" class="btn btn-warning btn-lg px-5 py-2">
        </div>
    </form>
</div>

@endsection