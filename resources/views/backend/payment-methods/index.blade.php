@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Payment Methods <span class="count">{{ $paymentMethods->count() }}</span></div>
                <p class="page-desc">Manage active payment methods and open method settings.</p>
            </div>
        </div>

        <div class="row g-3">
            @forelse ($paymentMethods as $method)
                @php
                    $moduleSettingsRoute = null;
                    $moduleIsActive = true;
                    $methodIsActive = isset($method->is_active) ? (bool) $method->is_active : true;
                    $isCoreBank = $method->module === 'core' && $method->type === 'bank-transfer';
                    $canDeactivate = true;
                    if ($isCoreBank && $methodIsActive) {
                        $canDeactivate = $paymentMethods->where('id', '!=', $method->id)->where('is_active', true)->count() > 0;
                    }
                    if ($method->module && $method->module !== 'core' && \Illuminate\Support\Facades\Route::has('module.' . $method->module . '.settings')) {
                        $moduleSettingsRoute = route('module.' . $method->module . '.settings');
                    }
                    if ($method->module && $method->module !== 'core') {
                        $moduleIsActive = module_active($method->module);
                    }
                @endphp
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="content-box module-card m-0">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                            <div>
                                <div class="fw-semibold">{{ $method->name }}</div>
                                <div class="text-muted small">{{ $method->type }}</div>
                            </div>
                            <span class="status {{ $methodIsActive ? 'success' : 'warning' }}">
                                {{ $methodIsActive ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <p class="text-muted mb-3">{{ $method->info ?: 'No short description.' }}</p>

                        <div class="d-flex align-items-center justify-content-between">
                            <small class="text-muted">Module: {{ $method->module ?: 'core' }}</small>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('backend.paymentmethods.edit', $method->id) }}"
                                    class="btn btn-default btn-icon action-circle-btn" title="Edit"
                                    data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                    <i class="fa-solid fa-gear"></i>
                                </a>

                                @if ($moduleSettingsRoute)
                                    <a href="{{ $moduleSettingsRoute }}" class="btn btn-default btn-icon action-circle-btn"
                                        title="Module settings" data-bs-toggle="tooltip" data-bs-placement="top"
                                        aria-label="Module settings">
                                        <i class="fa-solid fa-sliders"></i>
                                    </a>
                                @endif

                                @if ($methodIsActive)
                                    <form method="POST" action="{{ route('backend.paymentmethods.deactivate', $method->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-default"
                                            {{ !$canDeactivate ? 'disabled' : '' }}
                                            title="{{ !$canDeactivate ? 'Activate another payment method first.' : '' }}">
                                            Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('backend.paymentmethods.activate', $method->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary" {{ !$moduleIsActive ? 'disabled' : '' }}>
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
                        <p class="mb-0">No payment methods found.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
