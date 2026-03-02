@extends('backend.layout.layout')

@section('page')
    <div>
        <div class="page-header">
            <div class="page-header-content">
                <div class="d-flex align-items-center gap-2">
                    <a href="javascript:void(0)"
                        class="btn btn-default btn-icon back-circle-btn history-back-btn"
                        data-fallback="{{ route('backend.users.index') }}" aria-label="Back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="page-title">Edit User</div>
                </div>
                <p class="page-desc">{{ $user->name }}</p>
            </div>
        </div>

        <div class="content-box">
            <form action="{{ route('backend.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" id="name" value="{{ $user->name }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email" value="{{ $user->email }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password (leave blank to keep current)</label>
                    <input type="password" name="password" class="form-control" id="password">
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" id="password_confirmation">
                </div>

                <div class="form-group">
                    <label for="role" class="form-label">Assign Role</label>
                    <select name="role" class="form-select" id="role" required>
                        <option value="" disabled>Select a role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" {{ $userRole == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('backend.users.index') }}" class="btn btn-default">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Update
                        user</button>
                </div>
            </form>
        </div>
    </div>
@endsection
