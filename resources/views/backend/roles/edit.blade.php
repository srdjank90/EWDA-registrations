@extends('backend.layout.layout')

@section('page')
<div>
    Role edit

    <h3>Edit Role <code> {{ $role->name }}</code></h3>

    <form action="{{ route('backend.roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Role Name</label>
            <input type="text" name="name" id="name" value="{{ $role->name }}" required>
        </div>
        <div class="">
            <label for="name">Descirption</label>
            <textarea name="description" id="description" cols="30" rows="3">{{ $role->description }}</textarea>
        </div>
        <h4>Assign Permissions</h4>
        <div class="form-group">
            @foreach ($permissions as $permission)
                <div class="form-check">
                    <input class="" type="checkbox" name="permissions[]"
                           value="{{ $permission->id }}" id="permission{{ $permission->id }}"
                           {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                    <label class="form-check-label" for="permission{{ $permission->id }}">
                        {{ $permission->name }}
                    </label>
                </div>
            @endforeach
        </div>
        <button type="submit">Update Role</button>
    </form>
</div>
@endsection

