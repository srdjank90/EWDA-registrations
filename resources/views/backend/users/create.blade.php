@extends('backend.layout.layout')

@section('page')
<div>
    <h1>Create User</h1>

    <form action="{{ route('backend.users.store') }}" method="POST">
        @csrf

        <div class="">
            <label for="name">Name</label>
            <input type="text" name="name" class="" id="name" required>
        </div>

        <div class="">
            <label for="email">Email</label>
            <input type="email" name="email" class="" id="email" required>
        </div>

        <div class="">
            <label for="password">Password</label>
            <input type="password" name="password" class="" id="password" required>
        </div>

        <div class="">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" name="password_confirmation" class="" id="password_confirmation" required>
        </div>

        <div class="">
            <label for="role">Assign Role</label>
            <select name="role" class="" id="role" required>
                <option value="" disabled selected>Select a role</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="">Create User</button>
    </form>

    @if ($errors->any())
        <div class="response-errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection

