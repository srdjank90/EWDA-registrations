@extends('backend.layout.layout')

@section('page')
<div>
    Permission edit

    <h3>Edit Permission <code> {{ $permission->name }}</code></h3>

    <form action="{{ route('backend.permissions.update', $permission) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Permission Name</label>
            <input type="text" name="name" id="name" value="{{ $permission->name }}" required>
        </div>
        <div class="">
            <label for="name">Descirption</label>
            <textarea name="description" id="description" cols="30" rows="3">{{ $permission->description }}</textarea>
        </div>
        <button type="submit">Update Permission</button>
    </form>
</div>
@endsection

