@extends('layouts.admin')

@section('content')
<h3>Posts</h3>
<a href="{{ route('admin.posts.create') }}" class="btn btn-success mb-2">Add Post</a>
<table class="table table-bordered">
    <tr>
        <th>Title</th>
        <th>Content</th>
        {{-- <th>User</th> --}}
        <th>Actions</th>
    </tr>
    @foreach($posts as $post)
    <tr>
        <td>{{ $post->title }}</td>
        <td>{{ $post->content }}</td>
        <td>{{ $post->user->name }}</td>
        <td>
            <a href="{{ route('admin.posts.edit',$post->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form method="POST" action="{{ route('admin.posts.destroy',$post->id) }}" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
