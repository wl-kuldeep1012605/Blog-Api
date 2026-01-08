@extends('layouts.app')

@section('content')
<h2>Welcome, {{ auth()->user()->name }}</h2>

<p>Your posts:</p>
<a href="{{ route('posts.create') }}" class="btn btn-success mb-3">Create Post</a>

@if($posts->count())
<table class="table table-bordered">
    <tr>
        <th>Title</th>
        <th>Actions</th>
    </tr>
    @foreach($posts as $post)
    <tr>
        <td>{{ $post->title }}</td>
        <td>
            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-primary btn-sm">Edit</a>
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline-block">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@else
<p>No posts yet.</p>
@endif
@endsection
