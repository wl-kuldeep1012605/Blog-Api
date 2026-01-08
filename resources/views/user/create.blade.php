@extends('layouts.user')

@section('content')
<h3>{{ isset($post)? 'Edit Post' : 'Add Post' }}</h3>
<form method="POST" action="{{ isset($post)? route('posts.update',$post->id) : route('posts.store') }}">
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
    <button class="btn btn-primary">{{ isset($post)? 'Update' : 'Create' }}</button>
</form>
@endsection
