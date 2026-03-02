@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <div class="page-header">
            <div class="page-header-content">
                <div class="d-flex align-items-center gap-2">
                    <a href="javascript:void(0)" class="btn btn-default btn-icon back-circle-btn history-back-btn"
                        data-fallback="{{ route('backend.paymentmethods.index') }}" aria-label="Back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="page-title">Payment Method <span class="count">{{ $paymentMethod->name }}</span></div>
                </div>
                <p class="page-desc">Manage payment method settings and behavior.</p>
            </div>
        </div>

        <div class="content-box">
            <form action="{{ route('backend.paymentmethods.update', $paymentMethod->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-12 col-lg-7">
                        <div class="form-group">
                            <label class="form-label" for="name">Name</label>
                            <input class="form-control" type="text" name="name" id="name"
                                value="{{ old('name', $paymentMethod->name) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="form-group">
                            <label class="form-label" for="type">Type</label>
                            <select class="form-select" name="type" id="type" required>
                                <option value="bank-transfer"
                                    {{ old('type', $paymentMethod->type) === 'bank-transfer' ? 'selected' : '' }}>
                                    bank-transfer
                                </option>
                                <option value="card-transfer"
                                    {{ old('type', $paymentMethod->type) === 'card-transfer' ? 'selected' : '' }}>
                                    card-transfer
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-lg-7">
                        <div class="form-group">
                            <label class="form-label" for="info">Info</label>
                            <input class="form-control" type="text" name="info" id="info"
                                value="{{ old('info', $paymentMethod->info) }}">
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="form-group">
                            <label class="form-label" for="mode">Mode</label>
                            <select class="form-select" name="mode" id="mode" required>
                                <option value="live"
                                    {{ old('mode', $paymentMethod->mode) === 'live' ? 'selected' : '' }}>
                                    live
                                </option>
                                <option value="testing"
                                    {{ old('mode', $paymentMethod->mode) === 'testing' ? 'selected' : '' }}>
                                    testing
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <x-tinymce name="description" :value="old('description', $paymentMethod->description)" :config="[
                        'plugins' => 'link fontsize code',
                        'toolbar' => 'fontsize | bold italic underline | link | code',
                        'height' => 200,
                        'menubar' => false,
                        'statusbar' => false,
                        'content_style' => 'body { font-size: 14px; } p { line-height: 1.35; margin: 0 0 8px; }',
                    ]" />
                </div>

                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                        {{ old('is_active', $paymentMethod->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        Active payment method
                    </label>
                </div>

                @if ($paymentMethod->module)
                    <div class="text-muted small mt-2">Module: {{ $paymentMethod->module }}</div>
                @endif

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-regular fa-floppy-disk"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
