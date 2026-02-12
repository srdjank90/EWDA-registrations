@extends('backend.layout.layout')

@section('page')
    <div>
        Role create
        <div>
            <h3>Create Role</h3>
            <form action="{{ route('backend.roles.store') }}" method="POST">
                @csrf
                <div class="">
                    <label for="name">Role Name</label>
                    <input type="text" name="name" class="form-control" id="name" required>
                </div>
                <div class="">
                    <label for="name">Descirption</label>
                    <textarea name="description" id="description" cols="30" rows="3"></textarea>
                </div>
                <div>
                    <h4>Assign Permissions</h4>
                    @foreach ($permissions as $permission)
                        <div class="form-check">
                            <input class="" type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                id="permission{{ $permission->id }}">
                            <label class="" for="permission{{ $permission->id }}">
                                {{ $permission->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="">Create Role</button>
            </form>
        </div>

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
