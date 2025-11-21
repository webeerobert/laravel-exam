<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Post::query()->with('user')->orderBy('published_at', 'desc')->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $post = Post::query()->create($request->get('user'));
        // $user = new Post(['user_id' => $post->id]);
        // return $post->user()->saveMany([$user]);
        return Post::create($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(User $post):User
    {
        return $post->load('posts');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        return tap($post->update($request->all()));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        return $post->delete();
    }
}
