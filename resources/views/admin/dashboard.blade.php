@extends('layouts.admin')

@section('content')
<h1>Admin Dashboard</h1>
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card p-3">Total Users: {{ $usersCount }}</div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">Total Posts: {{ $postsCount }}</div>
    </div>
</div>
@endsection
