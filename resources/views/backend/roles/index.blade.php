@extends('backend.layout.layout')

@section('page')
<div>
    Roles list
    <a href="{{ route('backend.roles.create') }}">Create role</a>

    <div>
        <div class="col-md-8">
            <h1>Roles List</h1>

            @if ($roles->isEmpty())
                <p>No roles found.</p>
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
                        @foreach ($roles as $role)
                            <tr>
                                <td>{{ $role->name }}</td>
                                <td>{{ $role->description }}</td>
                                <td>
                                    <a href="{{ route('backend.roles.edit', $role) }}" class="btn btn-warning">Edit</a>
                                    <form action="{{ route('backend.roles.destroy', $role) }}" method="POST" style="display:inline;">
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

