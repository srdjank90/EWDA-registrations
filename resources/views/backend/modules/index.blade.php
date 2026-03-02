@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Modules <span class="count">{{ $modules->count() }}</span></div>
                <p class="page-desc">Manage available modules for MinuteForm system</p>
            </div>
        </div>

        @if (!$databaseReady)
            <div class="alert alert-warning">
                Modules table is not ready. Run <code>php artisan migrate</code> to enable activate/deactivate.
            </div>
        @endif

        <div class="row g-3">
            @forelse ($modules as $module)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="content-box module-card m-0">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                @if ($module->logo)
                                    <img src="{{ $module->logo }}" alt="{{ $module->name }}" class="module-logo">
                                @else
                                    <div class="module-logo module-logo-placeholder">
                                        <i class="fa-solid fa-cube"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ $module->name }}</div>
                                    <div class="text-muted small">{{ $module->slug }}</div>
                                </div>
                            </div>
                            <span class="status {{ $module->is_active ? 'success' : 'warning' }}">
                                {{ $module->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <p class="text-muted mb-3">{{ $module->description ?: 'No description provided.' }}</p>

                        <div class="d-flex align-items-center justify-content-between module-card-footer">
                            <small class="text-muted">Version: {{ $module->version ?: '1.0.0' }}</small>

                            <div class="d-flex align-items-center gap-2">
                                @if (\Illuminate\Support\Facades\Route::has('module.' . $module->slug . '.settings'))
                                    <a href="{{ route('module.' . $module->slug . '.settings') }}"
                                        class="btn btn-default btn-icon module-settings-btn {{ !$module->is_active ? 'disabled' : '' }}"
                                        title="Module settings"
                                        {{ !$module->is_active ? 'aria-disabled=true tabindex=-1' : '' }}>
                                        <i class="fa-solid fa-gear"></i>
                                    </a>
                                @endif
                                @if ($module->is_active)
                                    <form method="POST" action="{{ route('backend.modules.deactivate', $module->slug) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-default"
                                            {{ !$databaseReady ? 'disabled' : '' }}>
                                            Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('backend.modules.activate', $module->slug) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary"
                                            {{ !$databaseReady ? 'disabled' : '' }}>
                                            <i class="fa-solid fa-plug-circle-check"></i> Activate
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="content-box text-center">
                        <p class="mb-0">No modules found in <code>/modules</code>.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
