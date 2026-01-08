@extends('layouts.user') 
@section('content')
<h3>Admin Register</h3>
<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        <div id="nameError" class="text-danger"></div>
    </div>

    <div class="mb-3">
        <label>Email</label>
              <input type="email" name="email" 
           class="form-control @error('email') is-invalid @enderror"  value="{{ old('email') }}" required>
    @error('email')
        <div class="text-danger">{{ $message }}</div>
    @enderror
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" value="{{ old('password') }}" required>
        <div id="passwordError" class="text-danger"></div>
    </div>

    <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" value="{{ old('password_confirmation') }}" required>
            <div id="confirmError" class="text-danger"></div>
    </div>

    <button class="btn btn-primary">Register</button>
</form>

<p class="mt-2">Already have an account? <a href="{{ route('login') }}">Login</a></p>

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
