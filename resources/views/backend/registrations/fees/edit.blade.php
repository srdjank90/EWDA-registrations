@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div class="page-header-content">
                <div class="d-flex align-items-center gap-2">
                    <a href="javascript:void(0)" class="btn btn-default btn-icon back-circle-btn history-back-btn"
                        data-fallback="{{ route('backend.registrations.fees.index') }}" aria-label="Back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <div class="page-title">Edit Registration Fee <span class="count">{{ $registrationFee->name }}</span>
                        </div>
                        <p class="page-desc">Manage registration fee details and pricing periods.</p>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend.registrations.fees.update', $registrationFee) }}" method="POST">
            @csrf
            @method('PUT')

            <ul class="nav nav-tabs" id="registrationFeeEditTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="main-tab" data-bs-toggle="tab" data-bs-target="#main"
                        type="button" role="tab" aria-controls="main" aria-selected="true">Main</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="early-tab" data-bs-toggle="tab" data-bs-target="#early"
                        type="button" role="tab" aria-controls="early" aria-selected="false">Early</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="regular-tab" data-bs-toggle="tab" data-bs-target="#regular"
                        type="button" role="tab" aria-controls="regular" aria-selected="false">Regular</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="late-tab" data-bs-toggle="tab" data-bs-target="#late"
                        type="button" role="tab" aria-controls="late" aria-selected="false">Late</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="section-fields-tab" data-bs-toggle="tab" data-bs-target="#section-fields"
                        type="button" role="tab" aria-controls="section-fields" aria-selected="false">Section Fields</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="conditions-tab" data-bs-toggle="tab" data-bs-target="#conditions"
                        type="button" role="tab" aria-controls="conditions" aria-selected="false">Conditions JS</button>
                </li>
            </ul>

            <div class="tab-content" id="registrationFeeEditTabContent">
                <div class="tab-pane fade show active" id="main" role="tabpanel" aria-labelledby="main-tab">
                    <div class="content-box">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label class="form-label" for="name">Name</label>
                                    <input class="form-control" type="text" name="name" id="name"
                                        value="{{ $registrationFee->name }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="description">Description</label>
                                    <x-tinymce name="description" :value="$registrationFee->description" :config="[
                                        'plugins' => 'link fontsize code',
                                        'toolbar' => 'fontsize | bold italic underline | link | code',
                                        'height' => 200,
                                        'menubar' => false,
                                        'statusbar' => false,
                                        'content_style' => 'body { font-size: 14px; } p { line-height: 1.35; margin: 0 0 8px; }',
                                    ]" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="has_payment" id="has_payment" value="1"
                                        {{ old('your_boolean_field', $registrationFee->has_payment) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="has_payment">Has Payment</label>
                                </div>

                                <div class="alert alert-warning mt-3 payment-related-elements d-none" role="alert">
                                    Regular registration fee starts on <strong>{{ get_option('registrations_regular_start_date') }}</strong>.<br>
                                    Late registration fee starts on <strong>{{ get_option('registrations_late_start_date') }}</strong>.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="early" role="tabpanel" aria-labelledby="early-tab">
                    <div class="content-box payment-related-elements d-none">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="price_early">Price Early</label>
                                    <input class="form-control" type="text" name="price_early" id="price_early"
                                        value="{{ $registrationFee->price_early }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="text_early">Text Early</label>
                                    <textarea class="form-control" name="text_early" id="text_early" cols="30" rows="3">{{ $registrationFee->text_early }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="price_early_vat">Price Early VAT</label>
                                    <input class="form-control" type="text" name="price_early_vat" id="price_early_vat"
                                        value="{{ $registrationFee->price_early_vat }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="text_early_vat">Text Early VAT</label>
                                    <textarea class="form-control" name="text_early_vat" id="text_early_vat" cols="30" rows="3">{{ $registrationFee->text_early_vat }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="regular" role="tabpanel" aria-labelledby="regular-tab">
                    <div class="content-box payment-related-elements d-none">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="price_regular">Price Regular</label>
                                    <input class="form-control" type="text" name="price_regular" id="price_regular"
                                        value="{{ $registrationFee->price_regular }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="text_regular">Text Regular</label>
                                    <textarea class="form-control" name="text_regular" id="text_regular" cols="30" rows="3">{{ $registrationFee->text_regular }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="price_regular_vat">Price Regular VAT</label>
                                    <input class="form-control" type="text" name="price_regular_vat" id="price_regular_vat"
                                        value="{{ $registrationFee->price_regular_vat }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="text_regular_vat">Text Regular VAT</label>
                                    <textarea class="form-control" name="text_regular_vat" id="text_regular_vat" cols="30" rows="3">{{ $registrationFee->text_regular_vat }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="late" role="tabpanel" aria-labelledby="late-tab">
                    <div class="content-box payment-related-elements d-none">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="price_late">Price Late</label>
                                    <input class="form-control" type="text" name="price_late" id="price_late"
                                        value="{{ $registrationFee->price_late }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="text_late">Text Late</label>
                                    <textarea class="form-control" name="text_late" id="text_late" cols="30" rows="3">{{ $registrationFee->text_late }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="price_late_vat">Price Late VAT</label>
                                    <input class="form-control" type="text" name="price_late_vat" id="price_late_vat"
                                        value="{{ $registrationFee->price_late_vat }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="text_late_vat">Text Late VAT</label>
                                    <textarea class="form-control" name="text_late_vat" id="text_late_vat" cols="30" rows="3">{{ $registrationFee->text_late_vat }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="section-fields" role="tabpanel" aria-labelledby="section-fields-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label" for="section_fields">Section Fields
                                <button type="button" class="btn btn-default btn-sm" onclick="removeAllSelections()">
                                    <i class="fa-solid fa-rotate-left"></i> Reset
                                </button>
                            </label>
                            <select class="form-select" name="section_fields[]" id="section_fields" multiple style="height: 360px">
                                @foreach ($sectionFields as $sectionField)
                                    <option value="{{ $sectionField->id }}"
                                        {{ in_array($sectionField->id, old('section_fields', $registrationFee->sectionFields->pluck('id')->toArray())) ? 'selected' : '' }}>
                                        {{ $sectionField->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="conditions" role="tabpanel" aria-labelledby="conditions-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label" for="conditions_js">Conditions JS</label>
                            <textarea class="form-control" name="conditions_js" id="conditions_js" cols="30" rows="8">{{ $registrationFee->conditions_js }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-default">
                    <i class="fa-regular fa-floppy-disk"></i>
                    Update
                </button>
            </div>
        </form>
    </div>
    <script>
        var conditionJsEditor = CodeMirror.fromTextArea(document.getElementById('conditions_js'), {
            lineNumbers: true,
            mode: 'javascript',
            theme: 'dracula',
            tabSize: 2,
            indentUnit: 2,
            lineWrapping: true
        });

        function removeAllSelections() {
            const selectElement = document.getElementById('section_fields');
            for (let i = 0; i < selectElement.options.length; i++) {
                selectElement.options[i].selected = false;
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const hasPaymentCheckbox = document.getElementById("has_payment");
            const paymentRelatedElements = document.querySelectorAll(".payment-related-elements");

            function togglePaymentElements() {
                paymentRelatedElements.forEach(element => {
                    if (hasPaymentCheckbox.checked) {
                        element.classList.remove("d-none");
                    } else {
                        element.classList.add("d-none");
                    }
                });
            }

            togglePaymentElements();
            hasPaymentCheckbox.addEventListener("change", togglePaymentElements);

            document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tab => {
                tab.addEventListener('shown.bs.tab', function(event) {
                    if (event.target.getAttribute('data-bs-target') === '#conditions') {
                        conditionJsEditor.refresh();
                    }
                });
            });
        });
    </script>
@endsection
