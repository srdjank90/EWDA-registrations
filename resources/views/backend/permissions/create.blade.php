@extends('backend.layout.layout')

@section('page')
    <div>
        <div class="page-header">
            <div class="page-header-content">
                <div class="d-flex align-items-center gap-2">
                    <a href="javascript:void(0)"
                        class="btn btn-default btn-icon back-circle-btn history-back-btn"
                        data-fallback="{{ route('backend.permissions.index') }}" aria-label="Back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="page-title">Create Permission</div>
                </div>
                <p class="page-desc">Add a new permission key for roles.</p>
            </div>
        </div>

        <div class="content-box">
            <form action="{{ route('backend.permissions.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name" class="form-label">Permission Name</label>
                    <input type="text" name="name" class="form-control" id="name" required>
                </div>
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <x-tinymce name="description" :value="old('description')" :config="[
                        'plugins' => 'link fontsize code',
                        'toolbar' => 'fontsize | bold italic underline | link | code',
                        'height' => 180,
                        'menubar' => false,
                        'statusbar' => false,
                        'content_style' => 'body { font-size: 14px; } p { line-height: 1.35; margin: 0 0 8px; }',
                    ]" />
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('backend.permissions.index') }}" class="btn btn-default">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Create permission</button>
                </div>
            </form>
        </div>

        @if ($errors->any())
            <div class="response-errors mt-2">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection
