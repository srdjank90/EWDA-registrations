@extends('backend.layout.layout')

@section('page')
    <div>
        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Permissions</div>
                <p class="page-desc">Manage all available system permissions.</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('backend.permissions.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i>
                    Create permission</a>
            </div>
        </div>

        <div class="content-box">
            <x-backend.table :rows="$permissions" empty-text="No permissions found." :columns="[
                ['label' => 'Name'],
                ['label' => 'Description'],
                ['label' => 'Actions', 'class' => 'text-end', 'width' => '170'],
            ]">
                @foreach ($permissions as $permission)
                    <tr>
                        <td>{{ $permission->name }}</td>
                        <td>{{ $permission->description }}</td>
                        <td class="text-end">
                            <a href="{{ route('backend.permissions.edit', $permission) }}" class="btn btn-icon"
                                title="Edit permission"><i class="fa-solid fa-pencil"></i></a>
                            <form action="{{ route('backend.permissions.destroy', $permission) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-icon" type="submit" title="Delete permission"><i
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
