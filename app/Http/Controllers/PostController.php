<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;

class PostController extends Controller
{

    public function index()
    {
        return "This index of Posts";
    }

    public function create() 
    {
        //
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $validated = $request->validated(); // Access validated data
        Post::create($validated);
        return redirect('/posts');
    }

    public function show(Post $post)    
    {
        //
    }

    public function edit(Post $post)
    {
        //
    }

    public function update(Request $request, Post $post)
    {
        //
    }

    public function destroy(Post $post)
    {
        //
    }
}
