@extends('backend.layout.layout')

@section('page')
<div>
    Permissions list
    <a href="{{ route('backend.permissions.create') }}">Create Permission</a>

    <div>
        <div class="col-md-8">
            <h1>Permissions List</h1>

            @if ($permissions->isEmpty())
                <p>No permissions found.</p>
            @else
                <table class="table mt-3">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permissions as $permission)
                            <tr>
                                <td>{{ $permission->name }}</td>
                                <td>{{ $permission->description }}</td>
                                <td>
                                    <a href="{{ route('backend.permissions.edit', $permission) }}" class="btn btn-warning">Edit</a>
                                    <form action="{{ route('backend.permissions.destroy', $permission) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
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

    @if (session('status'))
        <div class="response-status">
            {{ session('status') }}
        </div>
    @endif
</div>
@endsection

