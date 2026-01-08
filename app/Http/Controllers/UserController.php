<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Post;

class UserController extends Controller
{
    // Dashboard
    public function dashboard(){
    $posts = auth()->user()->posts; // only user's posts
    return view('user.dashboard', compact('posts'));
}


    // User Posts CRUD
    public function postsIndex(){ $posts = auth()->user()->posts; 
        return view('user.posts.index', compact('posts')); 
    }
    
    public function postsCreate(){ 
        return view('user.posts.create'); 
    }


    public function postsStore(Request $request){
        $request->validate(['title'=>'required','content'=>'required']);
        auth()->user()->posts()->create($request->all());
        return redirect()->route('posts.index');
    }

    public function postsEdit(Post $post){ 
        if($post->user_id!==auth()->id()) abort(403); 
        return view('user.posts.edit', compact('post')); 
    }
    
    public function postsUpdate(Request $request, Post $post){ 
        if($post->user_id!==auth()->id()) abort(403);
        $request->validate(['title'=>'required','content'=>'required']);
        $post->update($request->all());
        return redirect()->route('posts.index');
    }
    
    public function postsDestroy(Post $post){
         if($post->user_id!==auth()->id()) abort(403); $post->delete(); 
         return redirect()->route('posts.index'); 
    }

}
