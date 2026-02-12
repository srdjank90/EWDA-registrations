@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Edit field <span class="count">{{ $field->name }}</span>
                </div>
                <p class="page-desc">Here you can edit your field.</p>
            </div>
            <div class="page-header-actions">

            </div>
        </div>

        <form
            action="{{ route('backend.registrations.setup.sections.fields.update', [$field->registration_section_id, $field->id]) }}"
            method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <!-- Type and Position -->
                    <div class="row">
                        <div class="col-md-9">
                            <!-- Input Type -->
                            <div class="form-group">
                                <label class="form-label" for="input_type">Field Input Type</label>
                                <select type="text" name="input_type" class="form-select" id="input_type" required>
                                    <option value="">Select Input</option>
                                    <option value="text" {{ $field->input_type == 'text' ? 'selected' : '' }}>Text
                                    </option>
                                    <option value="dropdown" {{ $field->input_type == 'dropdown' ? 'selected' : '' }}>
                                        Dropdown
                                    </option>
                                    <option value="checkbox" {{ $field->input_type == 'checkbox' ? 'selected' : '' }}>
                                        Checkbox
                                    </option>
                                    <option value="checkbox-multi"
                                        {{ $field->input_type == 'checkbox-multi' ? 'selected' : '' }}>
                                        Checkbox Multi</option>
                                    <option value="radio" {{ $field->input_type == 'radio' ? 'selected' : '' }}>Radio
                                    </option>
                                    <option value="radio-multi" {{ $field->input_type == 'radio-multi' ? 'selected' : '' }}>
                                        Radio
                                        Multi
                                    </option>
                                    <option value="file" {{ $field->input_type == 'file' ? 'selected' : '' }}>File
                                    </option>
                                    <option value="placeholder" {{ $field->input_type == 'placeholder' ? 'selected' : '' }}>
                                        Placeholder
                                    </option>
                                    <option value="registration-fees-checkbox"
                                        {{ $field->input_type == 'registration-fees-checkbox' ? 'selected' : '' }}>
                                        Registration
                                        Fees
                                        Checkbox</option>
                                    <option value="registration-fees-radio"
                                        {{ $field->input_type == 'registration-fees-radio' ? 'selected' : '' }}>
                                        Registration Fees
                                        Radio
                                    </option>
                                    <option value="payment-options"
                                        {{ $field->input_type == 'payment-options' ? 'selected' : '' }}>
                                        Payment Options
                                    </option>
                                    <option value="hidden" {{ $field->input_type == 'hidden' ? 'selected' : '' }}>
                                        Hidden
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <!-- Position -->
                            <div class="form-group">
                                <label class="form-label" for="position">Position</label>
                                <input type="number" min="0" max="100" name="position" class="form-control"
                                    id="position" required value="{{ $field->position }}">
                            </div>
                        </div>
                    </div>
                    <!-- Name -->
                    <div class="form-group">
                        <label class="form-label" for="name">Field Name</label>
                        <input type="text" name="name" class="form-control" id="name" required
                            value="{{ $field->name }}">
                    </div>
                    <!-- Label -->
                    <div class="form-group label-group">
                        <label class="form-label" for="label">Field Label</label>
                        <textarea class="form-control" name="label" id="label" cols="30" rows="4">{{ $field->label }}</textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <!-- Placeholder -->
                    <div class="form-group placeholder-group">
                        <label class="form-label" for="placeholder">Placeholder</label>
                        <input type="text" name="placeholder" class="form-control" id="placeholder"
                            value="{{ $field->placeholder }}">
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <!-- Info -->
                            <div class="form-group info-group">
                                <label class="form-label" for="info">Info</label>
                                <input type="text" name="info" class="form-control" id="info"
                                    value="{{ $field->info }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <!-- Class -->
                            <div class="form-group class-group">
                                <label class="form-label" for="class">Class</label>
                                <input type="text" name="class" class="form-control" id="class"
                                    value="{{ $field->class }}">
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group description-group">
                        <label class="form-label" for="description">Descirption</label>
                        <textarea class="form-control" name="description" id="description" cols="30" rows="4">{{ $field->description }}</textarea>
                    </div>

                </div>

                <div class="col-md-12 mb-3 mt-2">
                    <!-- Required -->
                    <div class="form-check form-check-inline required-group">
                        <input class="form-check-input" type="checkbox" name="required" value="1" id="required"
                            {{ old('required', $field->required) ? 'checked' : '' }} />
                        <label class="form-check-label" for="required">
                            Required
                        </label>
                    </div>
                    <!-- For Fees -->
                    <div class="form-check form-check-inline for-fees-group">
                        <input class="form-check-input" type="checkbox" name="for_fees" value="1" id="for_fees"
                            {{ old('for_fees', $field->for_fees) ? 'checked' : '' }} />
                        <label class="form-check-label" for="for_fees">
                            For Fees
                        </label>
                    </div>
                    <!-- Active -->
                    <div class="form-check form-check-inline active-group">
                        <input class="form-check-input" type="checkbox" name="active" value="1" id="active"
                            {{ old('active', $field->active) ? 'checked' : '' }} />
                        <label class="form-check-label" for="active">
                            Active
                        </label>
                    </div>
                    <!-- Display registration view -->
                    <div class="form-check form-check-inline registration-view-group">
                        <input class="form-check-input" type="checkbox" name="display_registration_view" value="1"
                            id="display_registration_view"
                            {{ old('display_registration_view', $field->display_registration_view) ? 'checked' : '' }} />
                        <label class="form-check-label" for="display_registration_view">
                            Display in registration view
                        </label>
                    </div>

                    <!-- Has Payment -->
                    <div class="form-check form-check-inline has-payment-group">
                        <input class="form-check-input" type="checkbox" name="has_payment" value="1"
                            id="has_payment" {{ old('has_payment', $field->has_payment) ? 'checked' : '' }} />
                        <label class="form-check-label" for="has_payment">
                            Has Payment
                        </label>
                    </div>
                </div>

                <div class="col-md-6 payment-related-elements">
                    <p class="border-bottom">Regular Price</p>
                    <!-- Price -->
                    <div class="form-group">
                        <label class="form-label" for="price">Price</label>
                        <input type="text" name="price" class="form-control" id="price"
                            value="{{ $field->price }}">
                    </div>

                    <!-- Price Text -->
                    <div class="form-group">
                        <label class="form-label" for="price_text">Price Text</label>
                        <input type="text" name="price_text" class="form-control" id="price_text"
                            value="{{ $field->price_text }}">
                    </div>
                </div>

                <div class="col-md-6 payment-related-elements">
                    <p class="border-bottom">Price with VAT</p>
                    <!-- Price Vat -->
                    <div class="form-group">
                        <label class="form-label" for="price_vat">Price Vat</label>
                        <input type="text" name="price_vat" class="form-control" id="price_vat"
                            value="{{ $field->price_vat }}">
                    </div>

                    <!-- Price Text Vat -->
                    <div class="form-group">
                        <label class="form-label" for="price_text_vat">Price Text</label>
                        <input type="text" name="price_text_vat" class="form-control" id="price_text_vat"
                            value="{{ $field->price_text_vat }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Options -->
                    <div class="form-group options-group">
                        <label class="form-label" for="options">Options</label>
                        <textarea class="form-control" name="options" id="options" cols="30" rows="12">{{ $field->options }}</textarea>
                    </div>
                </div>
                <div class="col-md-8">
                    <!-- Conditions JS -->
                    <div class="form-group conditions-group">
                        <label class="form-label" for="conditions_js">Conditions JS</label>
                        <textarea name="conditions_js" id="conditions_js" cols="30" rows="3">{{ $field->conditions_js }}</textarea>
                    </div>
                </div>
                <div class="col-12">
                    <!-- Predefined Content -->
                    <div class="form-group predefined-content-group">
                        <label class="form-label" for="predefined_content">Predefined Content</label>
                        <x-tinymce name="predefined_content" :value="$field->predefined_content" />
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
        placeholderHide = [
            'label-group',
            'placeholder-group',
            'info-group',
            'class-group',
            'description-group',
            'required-group',
            'for-fees-group',
            'active-group',
            'registration-view-group',
            'has-payment-group',
            'payment-related-elements',
            'options-group',
            'conditions-group',
        ];

        // Initialize CodeMirror editor
        var conditionJsEditor = CodeMirror.fromTextArea(document.getElementById('conditions_js'), {
            lineNumbers: true,
            mode: 'javascript',
            tabSize: 2,
            indentUnit: 2,
            lineWrapping: true
        });

        document.addEventListener("DOMContentLoaded", function() {
            const hasPaymentCheckbox = document.getElementById("has_payment");
            const paymentRelatedElements = document.querySelectorAll(".payment-related-elements");
            const selectElement = document.getElementById('input_type');

            const placeholderHide = [
                'label-group', 'placeholder-group', 'info-group', 'class-group',
                'description-group', 'required-group', 'for-fees-group',
                'active-group', 'registration-view-group', 'has-payment-group',
                'payment-related-elements', 'options-group', 'conditions-group',
            ];

            // Funkcija za prikazivanje ili sakrivanje elemenata na osnovu checkbox-a
            function togglePaymentElements() {
                paymentRelatedElements.forEach(element => {
                    if (hasPaymentCheckbox.checked) {
                        element.classList.remove("d-none");
                    } else {
                        element.classList.add("d-none");
                    }
                });
            }

            // Funkcija za dodavanje ili uklanjanje klase 'd-none' na osnovu vrednosti select-a
            function toggleClassesBasedOnValue(value) {
                placeholderHide.forEach(className => {
                    const elements = document.querySelectorAll(`.${className}`);
                    elements.forEach(element => {
                        if (value === 'placeholder') {
                            element.classList.add('d-none');
                        } else {
                            element.classList.remove('d-none');
                            togglePaymentElements();
                        }
                    });
                });
            }

            // Provera početnih stanja nakon učitavanja DOM-a
            toggleClassesBasedOnValue(selectElement.value); // Proveri inicijalnu vrednost select-a
            togglePaymentElements(); // Proveri inicijalno stanje checkbox-a

            // Dodaj event listener za promenu vrednosti checkbox-a
            hasPaymentCheckbox.addEventListener('change', function() {
                togglePaymentElements();
            });

            // Dodaj event listener za promenu vrednosti select-a
            selectElement.addEventListener('change', function() {
                toggleClassesBasedOnValue(selectElement.value);
            });
        });
    </script>
@endsection
