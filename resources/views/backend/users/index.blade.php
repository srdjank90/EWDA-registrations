@extends('backend.layout.layout')

@section('page')
    <div>
        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Users</div>
                <p class="page-desc">Manage all backend users and their roles.</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('backend.users.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i>
                    Create user</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="content-box">
            <x-backend.table :rows="$users" empty-text="No users found." :columns="[
                ['label' => 'Name'],
                ['label' => 'Email'],
                ['label' => 'Role'],
                ['label' => 'Actions', 'class' => 'text-end', 'width' => '170'],
            ]">
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
                        <td class="text-end">
                            <a href="{{ route('backend.users.edit', $user) }}" class="btn btn-icon"
                                title="Edit user"><i class="fa-solid fa-pencil"></i></a>
                            @if ($user->id != auth()->user()->id)
                                <form action="{{ route('backend.users.destroy', $user) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-icon"
                                        onclick="return confirm('Are you sure you want to delete this user?');"
                                        title="Delete user"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-backend.table>
        </div>
    </div>
@endsection
