@extends('layouts.admin')

@section('content')
<h3>Users</h3>
<a href="{{ route('admin.users.create') }}" class="btn btn-success mb-2">Add User</a>
<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>
            <a href="{{ route('admin.users.edit',$user->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form method="POST" action="{{ route('admin.users.destroy',$user->id) }}" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
