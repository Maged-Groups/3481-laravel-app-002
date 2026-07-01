<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostStatus;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();

        return view('posts.index', ['posts' => $posts]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $post_statuses = PostStatus::all();

        return view('posts.create', ['post_statuses' => $post_statuses]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $postData =  $request->all();

        $postData['user_id'] = 1;

        $addedPost = Post::create($postData);

        if ($addedPost) {
            // Create a success message
            $request->session()->flash('success', 'Post created successfully');

            // Redirect to the posts index page
            return redirect()->route('posts.index');
        } else {
            // Create a error message
            $request->session()->flash('error', 'Post creation failed');
            return redirect()->route('posts.create');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('posts.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
