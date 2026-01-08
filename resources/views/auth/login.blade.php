@extends('layouts.user')

@section('content')
<h3>Login</h3>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button class="btn btn-primary">Login</button>
</form>
<p class="mt-2">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
@endsection
