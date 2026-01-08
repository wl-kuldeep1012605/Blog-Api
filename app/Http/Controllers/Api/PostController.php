<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
class PostController extends Controller
{
    // Create a new post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:30',
            'content' => 'required|string|max:200',
        ]);

        // Create post
        $post = Post::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post
        ], 201);
    }

    // public function index(Request $request)
    // {
    //     $posts = Post::where('user_id', $request->user()->id)->get();  
    //     return response()->json($posts);
    // }

public function index(Request $request)
{
    $perPage = 5;
    $posts = Post::with('user')
        ->latest()
        ->paginate($perPage);
        return response()->json([
        'page' => (int) $request->get('page', 1),
        'data' => $posts->items() 
    ]);
}



    // View
        public function show($id, Request $request)
    {
        $post = Post::where('user_id', $request->user()->id)->findOrFail($id);
        return response()->json($post);
    }


    // Update a post
        public function update(Request $request, $id)
        {
            
            $post = Post::where('user_id', $request->user()->id)->findOrFail($id);
            $request->validate([
                'title' => 'sometimes|required|string|max:30',
                'content' => 'sometimes|required|string|max:200',
            ]);
            $post->update($request->only(['title', 'content']));
            $post->refresh();
            return response()->json([
                'message' => 'Post updated successfully',
                'post' => $post
            ], 200);
        }
   // Delete a post
   public function destroy(Request $request, $id)
{
    // Find the post that belongs to the authenticated user
    $post = Post::where('id', $id)
                ->where('user_id', $request->user()->id)
                ->first();

    // If no post found, return friendly JSON
    if (!$post) {
        return response()->json([
            'message' => 'Post is not available'
        ], 404);
    }

    // Delete the post
    $post->delete();

    return response()->json([
        'message' => 'Post deleted successfully'
    ], 200);
}



}
