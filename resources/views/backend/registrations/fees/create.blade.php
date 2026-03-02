@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Create Registration Fee <span class="count">new</span>
                </div>
                <p class="page-desc">Create new Registration Fee and manage</p>
            </div>
            <div class="page-header-actions">
                <a href="javascript:void(0)" class="btn btn-default btn-icon back-circle-btn history-back-btn"
                    data-fallback="{{ route('backend.registrations.fees.index') }}" aria-label="Back">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>
        </div>
        <form action="{{ route('backend.registrations.fees.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-12 mb-2">
                    <!-- Name -->
                    <div class="form-group">
                        <label class="form-label" for="name">Name</label>
                        <input class="form-control" type="text" name="name" id="name"
                             required>
                    </div>
                    <!-- Description -->
                    <div class="form-group">
                        <label class="form-label" for="name">Descirption</label>
                        <x-tinymce name="description" :value="old('description')" :config="[
                            'plugins' => 'link fontsize code',
                            'toolbar' => 'fontsize | bold italic underline | link | code',
                            'height' => 200,
                            'menubar' => false,
                            'statusbar' => false,
                            'content_style' => 'body { font-size: 14px; } p { line-height: 1.35; margin: 0 0 8px; }',
                        ]" />
                    </div>
                    <!-- Has Payment -->
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="has_payment" id="has_payment" value="1"
                            >
                        <label class="form-check-label" for="has_payment">Has Payment</label>
                    </div>
                </div>
                <div class="col-md-12 mt-2 payment-related-elements d-none">
                    <div class="alert alert-warning" role="alert">
                        Regular registration fee starts on <strong>{{ get_option('registrations_regular_start_date') }}</strong>.
                        Late registration fee starts on <strong>{{ get_option('registrations_late_start_date') }}</strong>.
                      </div>
                </div>
                <div class="col-md-6 payment-related-elements d-none">
                    <p class="border-bottom">Early registration fee</p>
                    <!-- Price Early -->
                    <div class="form-group">
                        <label class="form-label" for="price_early">Price Early</label>
                        <input class="form-control" type="text" name="price_early" class="" id="price_early"
                            >
                    </div>
                    <!-- Text Early -->
                    <div class="form-group">
                        <label class="form-label" for="text_early">Text Early</label>
                        <textarea class="form-control" name="text_early" id="text_early" cols="30" rows="3"></textarea>
                    </div>
                    <!-- Price Early VAT -->
                    <div class="form-group">
                        <label class="form-label" for="price_early_vat">Price Early VAT</label>
                        <input class="form-control" type="text" name="price_early_vat" class="" id="price_early_vat"
                            value="">
                    </div>
                    <!-- Text Early VAT -->
                    <div class="form-group">
                        <label class="form-label" for="text_early_vat">Text Early VAT</label>
                        <textarea class="form-control" name="text_early_vat" id="text_early_vat" cols="30" rows="3"></textarea>
                    </div>
                </div>
                <div class="col-md-6 payment-related-elements d-none">
                    <p class="border-bottom">Regular registration fee</p>
                    <!-- Price Regular -->
                    <div class="form-group">
                        <label class="form-label" for="price_regular">Price Regular</label>
                        <input class="form-control" type="text" name="price_regular" class="" id="price_regular">
                    </div>
                    <!-- Text Regular -->
                    <div class="form-group">
                        <label class="form-label" for="text_regular">Text Regular</label>
                        <textarea class="form-control" name="text_regular" id="text_regular" cols="30" rows="3"></textarea>
                    </div>
                    <!-- Price Regular VAT -->
                    <div class="form-group">
                        <label class="form-label" for="price_regular_vat">Price Regular VAT</label>
                        <input class="form-control" type="text" name="price_regular_vat" class="" id="price_regular_vat">
                    </div>
                    <!-- Text Regular VAT -->
                    <div class="form-group">
                        <label class="form-label" for="text_regular_vat">Text Regular VAT</label>
                        <textarea class="form-control" name="text_regular_vat" id="text_regular_vat" cols="30" rows="3"></textarea>
                    </div>
                </div>

                <div class="col-md-6 payment-related-elements d-none">
                    <p class="border-bottom">Late registration fee</p>
                    <!-- Price Late -->
                    <div class="form-group">
                        <label class="form-label" for="price_late">Price Late</label>
                        <input class="form-control" type="text" name="price_late" class="" id="price_late"
                            >
                    </div>
                    <!-- Text Late -->
                    <div class="form-group">
                        <label class="form-label" for="text_late">Text Late</label>
                        <textarea class="form-control" name="text_late" id="text_late" cols="30" rows="3"></textarea>
                    </div>
                    <!-- Price Late VAT -->
                    <div class="form-group">
                        <label class="form-label" for="price_late">Price Late VAT</label>
                        <input class="form-control" type="text" name="price_late_vat" class="" id="price_late_vat"
                            >
                    </div>
                    <!-- Text Late VAT -->
                    <div class="form-group">
                        <label class="form-label" for="text_late_vat">Text Late VAT</label>
                        <textarea class="form-control" name="text_late_vat" id="text_late_vat" cols="30" rows="3"></textarea>
                    </div>
                </div>
                <div class="col-md-3">
                    <!-- Section Fields -->
                    <div class="form-group">
                        <label class="form-label" for="section_fields">Section Fields <button type="button"
                                class="btn btn-default btn-sm" onclick="removeAllSelections()"><i
                                    class="fa-solid fa-rotate-left"></i> Reset</button></label>
                        <select class="form-select" name="section_fields[]" id="section_fields" class="" multiple style="height: 298px">
                            @foreach ($sectionFields as $sectionField)
                                <option value="{{ $sectionField->id }}">
                                    {{ $sectionField->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                </div>
                <div class="col-md-9">
                    <!-- Conditions JS -->
                    <div class="form-group">
                        <label class="form-label" for="conditions_js">Conditions JS</label>
                        <textarea class="form-control" name="conditions_js" id="conditions_js" cols="30" rows="3"></textarea>
                    </div>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-default">
                        <i class="fa-regular fa-floppy-disk"></i> 
                        Update
                    </button>
                </div>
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

        document.addEventListener("DOMContentLoaded", function () {
            const hasPaymentCheckbox = document.getElementById("has_payment");
            const paymentRelatedElements = document.querySelectorAll(".payment-related-elements");

            // Funkcija za prikazivanje ili sakrivanje elemenata
            function togglePaymentElements() {
                paymentRelatedElements.forEach(element => {
                if (hasPaymentCheckbox.checked) {
                    element.classList.remove("d-none");
                } else {
                    element.classList.add("d-none");
                }
                });
            }

            // Provera početnog stanja
            togglePaymentElements();

            // Event listener za promene checkbox-a
            hasPaymentCheckbox.addEventListener("change", togglePaymentElements);
        });
    </script>
@endsection
