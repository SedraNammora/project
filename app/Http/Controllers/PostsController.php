<?php

namespace App\Http\Controllers;

use App\Models\posts;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts=Posts::all(); //->with("posts",$posts)
        return view("posts.index",compact("posts"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("posts.create");
    }

    public function store(Request $request)
    {
    
        if($request->hasFile("image")){
            $imageName=$request->file("image")->getClientOriginalName()."-". time() .".".
            $request->file("image")->getClientOriginalExtension();
            $request->file("image")->move(public_path("images/posts"),$imageName);
        }

    $posts=posts::create([
        "title"=>$request->title,
        "description"=>$request->description,
        "image"=>$imageName
    ] );
    return redirect()->route("posts.index");
    }

    public function show(posts $posts)
    {
    
        return view("posts.show",compact("posts"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(posts $posts)
    {
        return view("posts.edit",compact("posts"));
    }


    public function update(Request $request, posts $posts)
    {
        if($request->hasFile("image")){
            $imageName=$request->file("image")->getClientOriginalName()."-". time() .".".
            $request->file("image")->getClientOriginalExtension();
            $request->file("image")->move(public_path("images/posts"),$imageName);
        
    }else{
        $imageName=$posts->image;
    }
    $posts->update([
         "title"=>$request->title,
        "description"=>$request->description,
        "image"=>$imageName
    ]);
    return redirect()->route("posts.index");
}
    public function destroy(posts $posts)
    {
        $posts->delete();
        return redirect()->route("posts.index");
    
}
}