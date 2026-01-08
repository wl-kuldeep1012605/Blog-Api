<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Auth
    public function showRegisterForm() { 
        return view('auth.register'); 
    }
    public function register(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed|min:6'
        ]);
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'is_admin'=>1
        ]);
        Auth::login($user);
        return redirect()->route('admin.dashboard');
    }

    public function showLoginForm(){ 
        return view('auth.login'); 
    }
    public function login(Request $request){
        $credentials = $request->validate(['email'=>'required|email','password'=>'required']);
        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return Auth::user()->is_admin===1 ? redirect()->route('admin.dashboard') : redirect()->route('user.dashboard');
        }
        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // Dashboard
    public function dashboard(){
        $usersCount = User::count();
        $postsCount = Post::count();
        return view('admin.dashboard', compact('usersCount','postsCount'));
    }

    // Users CRUD Admin
    public function usersIndex(){ 
        $users = User::where('is_admin',0)->get();
        return view('admin.users.index', compact('users')); 
    }
    public function usersCreate(){ 
        return view('admin.users.create'); 
    }
    public function usersStore(Request $request){
        $request->validate(['name' => 'required|regex:/^[a-zA-Z\s]+$/',
        'email'=>'required|email|unique:users',
        'password'=>'required|confirmed|min:6']);
        User::create(['name'=>$request->name,'email'=>$request->email,'password'=>Hash::make($request->password),'is_admin'=>0]);
        return redirect()->route('admin.users.index');
    }
    
    public function usersEdit(User $user){ 
        return view('admin.users.edit', compact('user')); 
    }
    
    
    public function usersUpdate(Request $request, User $user){
        $request->validate(['name'=>'required',
        'email'=>'required|email|unique:users,email,'.$user->id]);
        $user->update($request->only('name','email'));
        return redirect()->route('admin.users.index');
    }


    

    public function usersDestroy(User $user){
        $user->delete(); 
        return redirect()->route('admin.users.index'); 
    }

    // Posts CRUD Admin
    public function postsIndex(){ 
        $posts = Post::latest()->get(); 
        return view('admin.posts.index', compact('posts')); 
    }

    public function postsCreate(){ 
        $users = User::where('is_admin',0)->get(); 
        return view('admin.posts.create', compact('users')); 
    }
    
    public function postsStore(Request $request){
        $request->validate(['title'=>'required','content'=>'required','user_id'=>'required']);
        Post::create($request->all());
        return redirect()->route('admin.posts.index');
    }
    
    public function postsEdit(Post $post){ 
        $users = User::where('is_admin',0)->get(); 
        return view('admin.posts.edit', compact('post','users')); 
    }
    
    public function postsUpdate(Request $request, Post $post){
        $request->validate(['title'=>'required','content'=>'required','user_id'=>'required']);
        $post->update($request->all());
        return redirect()->route('admin.posts.index');
    }

    public function postsDestroy(Post $post){
        $post->delete(); return redirect()->route('admin.posts.index');
    }
}
