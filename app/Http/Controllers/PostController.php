<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::select('id', 'name')->get();
        $categories = Category::all();
        $tags = Tag::all();

        return view('posts.create', compact('users', 'categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        $request->validate([
            'user_id'     => "required|exists:users,id",
            'category_id' => "required|exists:categories,id",
            'title'       => 'required|string|max:255',
            'body'        => 'required|string',
        ]);

        // 1. Create Post
        $post = Post::create([
            'user_id'     => $request->user_id,
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'body'        => $request->body,
        ]);

        $tagsJson = is_array($request->tags) ? $request->tags[0] : $request->tags;

        $tags = json_decode($tagsJson, true); // array of ["value"=>"TagName"]

        $tagIds = [];

        if (is_array($tags)) {
            foreach ($tags as $tag) {
                if (!empty($tag['value'])) {
                    $tagModel = Tag::firstOrCreate(['name' => $tag['value']]);
                    $tagIds[] = $tagModel->id;
                }
            }
        }

        $post->tags()->sync($tagIds);

        return back()->with('success', 'Post Created Successfully!');


    }



    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {

    //    return $post->load('tags');


    //    return $post-> category;


    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}
