@extends('backend.layout.layout')

@section('page')
    <div>
        <div class="page-header">
            <div class="page-header-content">
                <div class="d-flex align-items-center gap-2">
                    <a href="javascript:void(0)"
                        class="btn btn-default btn-icon back-circle-btn history-back-btn"
                        data-fallback="{{ route('backend.roles.index') }}" aria-label="Back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="page-title">Edit Role</div>
                </div>
                <p class="page-desc">{{ $role->name }}</p>
            </div>
        </div>

        <div class="content-box">
            <form action="{{ route('backend.roles.update', $role) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="name" class="form-label">Role Name</label>
                    <input type="text" name="name" class="form-control" id="name" value="{{ $role->name }}"
                        required>
                </div>
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <x-tinymce name="description" :value="old('description', $role->description)" :config="[
                        'plugins' => 'link fontsize code',
                        'toolbar' => 'fontsize | bold italic underline | link | code',
                        'height' => 180,
                        'menubar' => false,
                        'statusbar' => false,
                        'content_style' => 'body { font-size: 14px; } p { line-height: 1.35; margin: 0 0 8px; }',
                    ]" />
                </div>
                <div class="form-group">
                    <label class="form-label">Assign Permissions</label>
                    <div class="d-flex flex-column gap-1">
                        @foreach ($permissions as $permission)
                            <label class="form-check d-flex align-items-center gap-2">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                    value="{{ $permission->id }}" id="permission{{ $permission->id }}"
                                    {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                <span>{{ $permission->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('backend.roles.index') }}" class="btn btn-default">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Update
                        role</button>
                </div>
            </form>
        </div>
    </div>
@endsection
