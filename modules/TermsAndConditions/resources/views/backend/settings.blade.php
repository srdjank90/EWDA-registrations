@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <div class="page-header">
            <div class="d-flex align-items-center gap-1">
                <a href="javascript:void(0)" class="btn btn-default btn-icon back-circle-btn history-back-btn"
                    data-fallback="{{ route('backend.modules.index') }}" aria-label="Back">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div class="page-header-content">
                    <div class="page-title">Terms And Conditions <span class="count">settings</span></div>
                    <p class="page-desc">Configure terms content used on registration form and terms page.</p>
                </div>
            </div>
        </div>

        <div class="content-box">
            <form action="{{ route('module.terms-and-conditions.settings.save') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Terms and Conditions Content</label>
                    <small class="text-muted d-block mb-2">This content is shown on the Terms and Conditions page.</small>
                    <x-tinymce name="terms_and_conditions_content" :value="$termsAndConditionsContent" :config="[
                        'plugins' => 'link lists code',
                        'toolbar' => 'undo redo | styles | bold italic underline | bullist numlist | link | code',
                        'height' => 420,
                    ]" />
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-regular fa-floppy-disk"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
