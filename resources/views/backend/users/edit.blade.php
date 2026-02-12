@extends('backend.layout.layout')

@section('page')
<div>
    <h1>Edit User: {{ $user->name }}</h1>

    <form action="{{ route('backend.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="">
            <label for="name">Name</label>
            <input type="text" name="name" class="" id="name" value="{{ $user->name }}" required>
        </div>

        <div class="">
            <label for="email">Email</label>
            <input type="email" name="email" class="" id="email" value="{{ $user->email }}" required>
        </div>

        <div class="">
            <label for="password">Password (leave blank to keep current password)</label>
            <input type="password" name="password" class="" id="password">
        </div>

        <div class="">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" name="password_confirmation" class="" id="password_confirmation">
        </div>

        <div class="">
            <label for="role">Assign Role</label>
            <select name="role" class="" id="role" required>
                <option value="" disabled>Select a role</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" {{ $userRole == $role->id ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="">Update User</button>
    </form>
</div>
@endsection

