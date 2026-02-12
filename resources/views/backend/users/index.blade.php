@extends('backend.layout.layout')

@section('page')
<div>
    <h1>User List</h1>
    <a href="{{ route('backend.users.create') }}">Create user</a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        {{ $user->roles->pluck('name')->join(', ') }}
                    </td>
                    <td>
                        <a href="{{ route('backend.users.edit', $user) }}" class="btn btn-warning">Edit</a>
                        @if ($user->id != auth()->user()->id)
                        <form action="{{ route('backend.users.destroy', $user) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">Delete</button>
                        </form>

                        @endif

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection