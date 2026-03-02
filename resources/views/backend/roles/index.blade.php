@extends('backend.layout.layout')

@section('page')
    <div>
        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Roles</div>
                <p class="page-desc">Manage role definitions and access levels.</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('backend.roles.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i>
                    Create role</a>
            </div>
        </div>

        <div class="content-box">
            <x-backend.table :rows="$roles" empty-text="No roles found." :columns="[
                ['label' => 'Name'],
                ['label' => 'Description'],
                ['label' => 'Actions', 'class' => 'text-end', 'width' => '170'],
            ]">
                @foreach ($roles as $role)
                    <tr>
                        <td>{{ $role->name }}</td>
                        <td>{{ $role->description }}</td>
                        <td class="text-end">
                            <a href="{{ route('backend.roles.edit', $role) }}" class="btn btn-icon" title="Edit role"><i
                                    class="fa-solid fa-pencil"></i></a>
                            <form action="{{ route('backend.roles.destroy', $role) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-icon" type="submit" title="Delete role"><i
                                        class="fa-regular fa-trash-can"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </x-backend.table>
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
        @if (session('success'))
            <div class="response-status">
                {{ session('success') }}
            </div>
        @endif
    </div>
@endsection
