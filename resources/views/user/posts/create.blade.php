@extends('layouts.admin')

@section('content')
<h3>{{ isset($post)? 'Edit Post' : 'Add Post' }}</h3>
<form method="POST" action="{{ isset($post)? route('admin.posts.update',$post->id) : route('admin.posts.store') }}">
    @csrf
    @if(isset($post)) @method('PUT') @endif
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ $post->title ?? '' }}" required>
    </div>
    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" required>{{ $post->content ?? '' }}</textarea>
    </div>
    <div class="mb-3">
        <label>User</label>
        <select name="user_id" class="form-control" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ isset($post) && $post->user_id==$user->id? 'selected' : '' }}>{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-primary">{{ isset($post)? 'Update' : 'Create' }}</button>
</form>
@endsection
