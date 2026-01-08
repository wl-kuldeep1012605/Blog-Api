@extends('layouts.admin')

@section('content')
<h3>{{ isset($user)? 'Edit User' : 'Add User' }}</h3>
<form method="POST" action="{{ isset($user)? route('admin.users.update',$user->id) : route('admin.users.store') }}">
    @csrf
    @if(isset($user)) @method('PUT') @endif
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $user->name ?? '' }}" required>
        <div id="nameError" class="text-danger"></div>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $user->email ?? '' }}" required>
        <div id="emailError" class="text-danger"></div>
    </div>
    @if(!isset($user))
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
        <div id="passwordError" class="text-danger"></div>

    </div>
    <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
        <div id="confirmError" class="text-danger"></div>
    </div>
    @endif
    <button class="btn btn-primary">{{ isset($user)? 'Update' : 'Create' }}</button>
</form>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    // Clear old error
    document.getElementById('confirmError').textContent = '';

     document.getElementById('nameError').textContent = '';

    let name = document.querySelector('[name="name"]').value;
    let valid = true;

    // Regex: only letters and spaces allowed
    if (!/^[a-zA-Z\s]+$/.test(name)) {
        document.getElementById('nameError').textContent = 'Name must contain only letters.';
        valid = false;
    }

    if (!valid) {
        e.preventDefault(); // Stop form submission
    }

    let pass = document.querySelector('[name="password"]').value;
    let confirm = document.querySelector('[name="password_confirmation"]').value;

    if (pass !== confirm) {
        e.preventDefault(); // Stop form submission
        document.getElementById('confirmError').textContent = 'Passwords do not match!';
    }
});

</script>

@endsection
