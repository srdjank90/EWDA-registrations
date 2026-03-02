@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <style>
            .field-edit-compact .form-group {
                margin-bottom: .6rem;
            }

            .field-edit-compact .form-label {
                margin-bottom: .2rem;
            }

            .field-edit-compact .text-muted {
                font-size: .72rem;
                line-height: 1.25;
            }
        </style>

        <div class="page-header">
            <div class="d-flex align-items-center gap-1">
                <a href="javascript:void(0)" class="btn btn-default btn-icon back-circle-btn history-back-btn"
                    data-fallback="{{ route('backend.registrations.setup.index') }}" aria-label="Back">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div class="page-header-content">
                    <div class="page-title">Edit field <span class="count">{{ $field->name }}</span>
                    </div>
                    <p class="page-desc">Here you can edit your field.</p>
                </div>
            </div>
        </div>

        <form
            action="{{ route('backend.registrations.setup.sections.fields.update', [$field->registration_section_id, $field->id]) }}"
            method="POST">
            @csrf
            @method('PUT')

            <ul class="nav nav-tabs mb-3" id="fieldEditTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="main-tab" data-bs-toggle="tab" data-bs-target="#main"
                            type="button" role="tab" aria-controls="main" aria-selected="true">Main</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment"
                            type="button" role="tab" aria-controls="payment" aria-selected="false">Payment</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="options-tab" data-bs-toggle="tab" data-bs-target="#options"
                            type="button" role="tab" aria-controls="options" aria-selected="false">Options</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="setup-tab" data-bs-toggle="tab" data-bs-target="#setup"
                            type="button" role="tab" aria-controls="setup" aria-selected="false">Setup</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="predefined-tab" data-bs-toggle="tab" data-bs-target="#predefined"
                            type="button" role="tab" aria-controls="predefined" aria-selected="false">Predefined Content</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="conditions-tab" data-bs-toggle="tab" data-bs-target="#conditions"
                            type="button" role="tab" aria-controls="conditions" aria-selected="false">Conditions JS</button>
                    </li>
                </ul>

        <div class="content-box field-edit-compact">
                <div class="tab-content" id="fieldEditTabContent">
                    <div class="tab-pane fade show active" id="main" role="tabpanel" aria-labelledby="main-tab">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="fa-regular fa-pen-to-square text-primary"></i>
                            <small class="text-muted">Configure field structure, labels and visibility flags in one place.</small>
                        </div>
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="input_type">Field Input Type</label>
                                    <select type="text" name="input_type" class="form-select" id="input_type" required>
                                        <option value="">Select Input</option>
                                        <option value="text" {{ $field->input_type == 'text' ? 'selected' : '' }}>Text</option>
                                        <option value="email" {{ $field->input_type == 'email' ? 'selected' : '' }}>Email</option>
                                        <option value="number" {{ $field->input_type == 'number' ? 'selected' : '' }}>Number</option>
                                        <option value="phone" {{ $field->input_type == 'phone' ? 'selected' : '' }}>Phone</option>
                                        <option value="countries" {{ $field->input_type == 'countries' ? 'selected' : '' }}>Countries</option>
                                        <option value="dropdown" {{ $field->input_type == 'dropdown' ? 'selected' : '' }}>Dropdown</option>
                                        <option value="checkbox" {{ $field->input_type == 'checkbox' ? 'selected' : '' }}>Checkbox</option>
                                        <option value="checkbox-multi" {{ $field->input_type == 'checkbox-multi' ? 'selected' : '' }}>Checkbox Multi</option>
                                        <option value="radio" {{ $field->input_type == 'radio' ? 'selected' : '' }}>Radio</option>
                                        <option value="radio-multi" {{ $field->input_type == 'radio-multi' ? 'selected' : '' }}>Radio Multi</option>
                                        <option value="activities" {{ $field->input_type == 'activities' ? 'selected' : '' }}>Activities</option>
                                        <option value="file" {{ $field->input_type == 'file' ? 'selected' : '' }}>File</option>
                                        <option value="textarea" {{ $field->input_type == 'textarea' ? 'selected' : '' }}>Textarea</option>
                                        <option value="placeholder" {{ $field->input_type == 'placeholder' ? 'selected' : '' }}>Placeholder</option>
                                        <option value="registration-fees-checkbox" {{ $field->input_type == 'registration-fees-checkbox' ? 'selected' : '' }}>Registration Fees Checkbox</option>
                                        <option value="registration-fees-radio" {{ $field->input_type == 'registration-fees-radio' ? 'selected' : '' }}>Registration Fees Radio</option>
                                        <option value="payment-options" {{ $field->input_type == 'payment-options' ? 'selected' : '' }}>Payment Options</option>
                                        <option value="hidden" {{ $field->input_type == 'hidden' ? 'selected' : '' }}>Hidden</option>
                                    </select>
                                    <small class="text-muted d-block mt-1">Choose how this field is rendered on the registration form.</small>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="form-label" for="name">Field Name</label>
                                    <input type="text" name="name" class="form-control" id="name" required
                                        value="{{ $field->name }}">
                                    <small class="text-muted d-block mt-1">Unique key used in DB, exports and conditions.</small>
                                </div>
                            </div>
                            <div class="col-lg-3 label-group">
                                <div class="form-group">
                                    <label class="form-label" for="label">Field Label</label>
                                    <input type="text" name="label" class="form-control" id="label"
                                        value="{{ $field->label }}">
                                    <small class="text-muted d-block mt-1">Visible text shown above/beside the input.</small>
                                </div>
                            </div>
                            <div class="col-lg-2 class-group">
                                <div class="form-group">
                                    <label class="form-label" for="class">Class</label>
                                    <input type="text" name="class" class="form-control" id="class"
                                        value="{{ $field->class }}">
                                    <small class="text-muted d-block mt-1">Bootstrap width class (example: <code>col-md-6</code>).</small>
                                </div>
                            </div>
                            <div class="col-lg-1">
                                <div class="form-group">
                                    <label class="form-label" for="position">Position</label>
                                    <input type="number" min="0" max="100" name="position" class="form-control"
                                        id="position" required value="{{ $field->position }}">
                                    <small class="text-muted d-block mt-1">Order in section.</small>
                                </div>
                            </div>
                            <div class="col-lg-6 placeholder-group">
                                <div class="form-group">
                                    <label class="form-label" for="placeholder">Placeholder</label>
                                    <input type="text" name="placeholder" class="form-control" id="placeholder"
                                        value="{{ $field->placeholder }}">
                                    <small class="text-muted d-block mt-1">Example hint displayed inside the input.</small>
                                </div>
                            </div>
                            <div class="col-lg-6 info-group">
                                <div class="form-group">
                                    <label class="form-label" for="info">Info</label>
                                    <input type="text" name="info" class="form-control" id="info"
                                        value="{{ $field->info }}">
                                    <small class="text-muted d-block mt-1">Short helper text for extra guidance.</small>
                                </div>
                            </div>
                            <div class="col-12 description-group">
                                <div class="form-group">
                                    <label class="form-label" for="description">Description</label>
                                    <x-tinymce name="description" :value="$field->description" :config="[
                                        'plugins' => 'link fontsize code',
                                        'toolbar' => 'fontsize | bold italic underline | link | code',
                                        'height' => 180,
                                        'menubar' => false,
                                        'statusbar' => false,
                                        'content_style' => 'body { font-size: 14px; } p { line-height: 1.35; margin: 0 0 8px; }',
                                    ]" />
                                    <small class="text-muted d-block mt-1">Longer explanatory content shown with this field.</small>
                                </div>
                            </div>

                            <div class="col-12 mt-2">
                                <div class="border rounded-3 p-3 bg-light-subtle">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="fa-solid fa-sliders text-secondary"></i>
                                        <strong>Field behavior & visibility</strong>
                                    </div>
                                    <small class="text-muted d-block mb-3">These flags control validation, payment behavior and frontend visibility.</small>
                                    <div class="row g-2">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-check required-group">
                                                <input class="form-check-input" type="checkbox" name="required" value="1" id="required"
                                                    {{ old('required', $field->required) ? 'checked' : '' }} />
                                                <label class="form-check-label" for="required">Required</label>
                                            </div>
                                            <small class="text-muted d-block mt-1">User must fill this field before submit.</small>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-check for-fees-group">
                                                <input class="form-check-input" type="checkbox" name="for_fees" value="1" id="for_fees"
                                                    {{ old('for_fees', $field->for_fees) ? 'checked' : '' }} />
                                                <label class="form-check-label" for="for_fees">For Fees</label>
                                            </div>
                                            <small class="text-muted d-block mt-1">Binds this field to registration fee logic.</small>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-check active-group">
                                                <input class="form-check-input" type="checkbox" name="active" value="1" id="active"
                                                    {{ old('active', $field->active) ? 'checked' : '' }} />
                                                <label class="form-check-label" for="active">Active</label>
                                            </div>
                                            <small class="text-muted d-block mt-1">Inactive fields are hidden and ignored.</small>
                                        </div>
                                        <div class="col-lg-8 col-md-6">
                                            <div class="form-check registration-view-group">
                                                <input class="form-check-input" type="checkbox" name="display_registration_view" value="1"
                                                    id="display_registration_view"
                                                    {{ old('display_registration_view', $field->display_registration_view) ? 'checked' : '' }} />
                                                <label class="form-check-label" for="display_registration_view">Display in registration view</label>
                                            </div>
                                            <small class="text-muted d-block mt-1">Shows this field on frontend registration form.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="payment" role="tabpanel" aria-labelledby="payment-tab">
                        <div class="form-check has-payment-group mb-3">
                            <input class="form-check-input" type="checkbox" name="has_payment" value="1" id="has_payment"
                                {{ old('has_payment', $field->has_payment) ? 'checked' : '' }} />
                            <label class="form-check-label" for="has_payment">Has Payment</label>
                            <small class="text-muted d-block mt-1">Enable price fields when this option is checked.</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 payment-related-elements">
                                <p class="border-bottom">Regular Price</p>
                                <div class="form-group">
                                    <label class="form-label" for="price">Price</label>
                                    <input type="text" name="price" class="form-control" id="price"
                                        value="{{ $field->price }}">
                                    <small class="text-muted d-block mt-1">Net/base amount without VAT.</small>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="price_text">Price Text</label>
                                    <input type="text" name="price_text" class="form-control" id="price_text"
                                        value="{{ $field->price_text }}">
                                    <small class="text-muted d-block mt-1">Formatted display text for base amount.</small>
                                </div>
                            </div>
                            <div class="col-md-6 payment-related-elements">
                                <p class="border-bottom">Price with VAT</p>
                                <div class="form-group">
                                    <label class="form-label" for="price_vat">Price Vat</label>
                                    <input type="text" name="price_vat" class="form-control" id="price_vat"
                                        value="{{ $field->price_vat }}">
                                    <small class="text-muted d-block mt-1">VAT amount for this field.</small>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="price_text_vat">Price Text</label>
                                    <input type="text" name="price_text_vat" class="form-control" id="price_text_vat"
                                        value="{{ $field->price_text_vat }}">
                                    <small class="text-muted d-block mt-1">Formatted display text for VAT amount.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="options" role="tabpanel" aria-labelledby="options-tab">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group options-group">
                                    <label class="form-label" for="options">Options</label>
                                    <textarea class="form-control" name="options" id="options" cols="30" rows="12">{{ $field->options }}</textarea>
                                    <small class="text-muted d-block mt-1">Enter options list or JSON depending on selected input type.</small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group countries-excluded-group d-none">
                                    <label class="form-label" for="excluded_countries">Excluded countries</label>
                                    @php
                                        $excludedCountries = registration_excluded_countries($field->options);
                                    @endphp
                                    <textarea class="form-control" id="excluded_countries" cols="30" rows="6"
                                        placeholder="One country per line">{{ implode("\n", $excludedCountries) }}</textarea>
                                    <small class="text-muted">These countries will be hidden from Countries field dropdown.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="setup" role="tabpanel" aria-labelledby="setup-tab">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group setup-group">
                                    <label class="form-label" for="setup">Setup</label>
                                    <textarea class="form-control" name="setup" id="setup" cols="30" rows="8">{{ $field->getRawOriginal('setup') }}</textarea>
                                    <input type="hidden" name="setup_json" id="setup_json" value="">
                                    <small class="text-muted d-block mt-1">JSON setup payload for advanced field behavior.</small>
                                </div>
                            </div>
                            <div class="col-md-12 d-none" id="activitiesSetupBuilderWrap">
                                <div class="border rounded-3 p-3 bg-light-subtle">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="fw-semibold">
                                            <i class="fa-solid fa-list-check text-primary me-1"></i>
                                            Field Setup
                                        </div>
                                        <button type="button" class="btn btn-default btn-sm" id="addActivitiesSetupItemBtn">
                                            <i class="fa-solid fa-plus"></i> Add item
                                        </button>
                                    </div>
                                    <small class="text-muted d-block mb-2">Each item has value, label, short label, price and registration fee visibility.</small>
                                    <div id="activitiesSetupItems" class="d-flex flex-column gap-3"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="predefined" role="tabpanel" aria-labelledby="predefined-tab">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group predefined-content-group">
                                    <label class="form-label" for="predefined_content">Predefined Content</label>
                                    <x-tinymce name="predefined_content" :value="$field->predefined_content" :config="['height' => 490]" />
                                    <small class="text-muted d-block mt-1">Static rich text block rendered for this field when applicable.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="conditions" role="tabpanel" aria-labelledby="conditions-tab">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group conditions-group">
                                    <label class="form-label" for="conditions_js">Conditions JS</label>
                                    <textarea name="conditions_js" id="conditions_js" cols="30" rows="8">{{ $field->conditions_js }}</textarea>
                                    <small class="text-muted d-block mt-1">JavaScript condition used to dynamically show or hide this field.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-default">
                            <i class="fa-regular fa-floppy-disk"></i>
                            Update
                        </button>
                    </div>
                </div>
        </div>
        </form>
    </div>
    <script>
        var conditionJsEditor = null;
        const conditionsElement = document.getElementById('conditions_js');
        if (conditionsElement) {
            conditionJsEditor = CodeMirror.fromTextArea(conditionsElement, {
                lineNumbers: true,
                mode: 'javascript',
                tabSize: 2,
                indentUnit: 2,
                lineWrapping: true
            });

            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tabTrigger => {
                tabTrigger.addEventListener('shown.bs.tab', function(e) {
                    if (e.target && e.target.getAttribute('data-bs-target') === '#conditions') {
                        setTimeout(() => conditionJsEditor.refresh(), 0);
                    }
                });
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            const initialActivityItems = @json($field->input_type === 'activities' ? (registration_activity_options_matrix($field)['items'] ?? []) : []);
            const hasPaymentCheckbox = document.getElementById("has_payment");
            const paymentRelatedElements = document.querySelectorAll(".payment-related-elements");
            const selectElement = document.getElementById('input_type');
            const excludedCountries = document.getElementById('excluded_countries');
            const optionsInput = document.getElementById('options');
            const setupInput = document.getElementById('setup');
            const setupJsonInput = document.getElementById('setup_json');
            const optionsGroup = document.querySelector('.options-group');
            const setupGroup = document.querySelector('.setup-group');
            const activitiesSetupBuilderWrap = document.getElementById('activitiesSetupBuilderWrap');
            const activitiesSetupItems = document.getElementById('activitiesSetupItems');
            const addActivitiesSetupItemBtn = document.getElementById('addActivitiesSetupItemBtn');
            const registrationFees = @json($registrationFees->map(fn($fee) => ['id' => (string) $fee->id, 'name' => $fee->name])->values());
            const formElement = document.querySelector('form');
            let activitiesBuilderLoaded = false;
            let activitiesTinymceCounter = 0;

            const placeholderHide = [
                'label-group', 'placeholder-group', 'info-group', 'class-group',
                'description-group', 'required-group', 'for-fees-group',
                'active-group', 'registration-view-group', 'has-payment-group',
                'payment-related-elements', 'options-group', 'countries-excluded-group', 'conditions-group',
            ];

            function togglePaymentElements() {
                paymentRelatedElements.forEach((element) => {
                    element.classList.toggle("d-none", !hasPaymentCheckbox.checked);
                });
            }

            function toggleCountriesOptions(value) {
                const countriesGroup = document.querySelector('.countries-excluded-group');
                if (!countriesGroup || !optionsGroup) {
                    return;
                }

                const isCountries = value === 'countries';
                countriesGroup.classList.toggle('d-none', !isCountries);
                optionsGroup.classList.toggle('d-none', isCountries);
            }

            function isActivityField() {
                return selectElement.value === 'activities';
            }

            function toggleClassesBasedOnValue(value) {
                placeholderHide.forEach((className) => {
                    const elements = document.querySelectorAll(`.${className}`);
                    elements.forEach((element) => {
                        if (value === 'placeholder') {
                            element.classList.add('d-none');
                        } else {
                            element.classList.remove('d-none');
                            togglePaymentElements();
                        }
                    });
                });

                toggleCountriesOptions(value);
                toggleActivitySetupBuilder();
            }

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function initActivitiesLabelEditor(row, initialHtml) {
                const labelTextarea = row.querySelector('.activities-item-label');
                if (!labelTextarea) {
                    return;
                }

                if (typeof window.tinymce === 'undefined') {
                    const retryCount = Number(labelTextarea.dataset.tinymceRetry || '0');
                    if (retryCount < 10) {
                        labelTextarea.dataset.tinymceRetry = String(retryCount + 1);
                        setTimeout(() => initActivitiesLabelEditor(row, initialHtml), 150);
                    }
                    return;
                }

                if (!labelTextarea.id) {
                    activitiesTinymceCounter += 1;
                    labelTextarea.id = `activities_item_label_${Date.now()}_${activitiesTinymceCounter}`;
                }

                labelTextarea.value = String(initialHtml || '');
                labelTextarea.dataset.tinymceRetry = '0';

                if (window.tinymce.get(labelTextarea.id)) {
                    labelTextarea.dataset.editorReady = '1';
                    return;
                }

                window.tinymce.init({
                    target: labelTextarea,
                    menubar: false,
                    statusbar: false,
                    plugins: 'link fontsize code',
                    toolbar: 'fontsize | bold italic underline | link | code',
                    height: 180,
                    content_style: 'body { font-size: 14px; } p { line-height: 1.35; margin: 0 0 8px; }',
                    setup: function(editor) {
                        editor.on('init', function() {
                            labelTextarea.dataset.editorReady = '1';
                        });
                        editor.on('change keyup', function() {
                            editor.save();
                        });
                    },
                });
            }

            function initAllActivitiesLabelEditors() {
                Array.from(activitiesSetupItems?.querySelectorAll('.activities-setup-item-row') || []).forEach((row) => {
                    const labelTextarea = row.querySelector('.activities-item-label');
                    if (!labelTextarea) {
                        return;
                    }
                    const existingValue = labelTextarea.value || '';
                    initActivitiesLabelEditor(row, existingValue);
                });
            }

            function createActivitiesSetupRow(item = {}) {
                const row = document.createElement('div');
                const selectedIds = Array.isArray(item.display_on) ? item.display_on.map((id) => String(id)) : [];
                const optionsHtml = registrationFees.map((fee) => {
                    const feeId = String(fee.id);
                    const selected = selectedIds.includes(feeId) ? 'selected' : '';
                    return `<option value="${feeId}" ${selected}>${String(fee.name || '')}</option>`;
                }).join('');

                row.className = 'activities-setup-item-row';
                row.innerHTML = `
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="row g-3">
                                <div class="col-lg-8">
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Pos</label>
                                        <input type="number" min="1" class="form-control form-control-sm activities-item-position" value="${item.position || ''}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Value</label>
                                        <input type="text" class="form-control form-control-sm activities-item-value" value="${escapeHtml(item.value || '')}" placeholder="value_key">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Label</label>
                                        <textarea class="form-control form-control-sm activities-item-label" rows="6">${escapeHtml(item.label || '')}</textarea>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label class="form-label small mb-1">Display On</label>
                                    <select class="form-select form-select-sm activities-item-display-on" multiple size="10">${optionsHtml}</select>
                                    <small class="text-muted d-block mt-2">Select registration fees where this item is visible.</small>
                                    <div class="row g-2 mt-1">
                                        <div class="col-6">
                                            <label class="form-label small mb-1">Short Label</label>
                                            <input type="text" class="form-control form-control-sm activities-item-short-label" value="${escapeHtml(item.short_label || item.short_desc || '')}" placeholder="Short Label">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small mb-1">Price</label>
                                            <input type="number" step="0.01" class="form-control form-control-sm activities-item-price" value="${item.price ?? ''}" placeholder="0.00">
                                        </div>
                                    </div>
                                    <div class="text-end mt-3">
                                        <button type="button" class="btn btn-icon btn-sm p-0 border-0 bg-transparent shadow-none activities-item-remove" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                row.querySelector('.activities-item-remove')?.addEventListener('click', () => {
                    const labelTextarea = row.querySelector('.activities-item-label');
                    if (labelTextarea?.id && typeof window.tinymce !== 'undefined') {
                        const editor = window.tinymce.get(labelTextarea.id);
                        if (editor) {
                            editor.remove();
                        }
                    }
                    row.remove();
                    syncActivitiesSetupPositions();
                });

                initActivitiesLabelEditor(row, item.label || '');
                return row;
            }

            function syncActivitiesLabelEditors() {
                if (typeof window.tinymce !== 'undefined') {
                    window.tinymce.triggerSave();
                }
                Array.from(activitiesSetupItems?.querySelectorAll('.activities-setup-item-row') || []).forEach((row) => {
                    const hiddenInput = row.querySelector('.activities-item-label');
                    if (hiddenInput) {
                        hiddenInput.value = String(hiddenInput.value || '').trim();
                    }
                });
            }

            function syncActivitiesSetupPositions() {
                if (!activitiesSetupItems) {
                    return;
                }
                syncActivitiesLabelEditors();
                Array.from(activitiesSetupItems.querySelectorAll('.activities-setup-item-row')).forEach((row, index) => {
                    const positionInput = row.querySelector('.activities-item-position');
                    const valueInput = row.querySelector('.activities-item-value');
                    const labelInput = row.querySelector('.activities-item-label');
                    const shortLabelInput = row.querySelector('.activities-item-short-label');
                    const priceInput = row.querySelector('.activities-item-price');
                    const displayOnInput = row.querySelector('.activities-item-display-on');
                    const rowIndex = index;
                    if (positionInput) {
                        if (!positionInput.value || Number(positionInput.value) <= 0) {
                            positionInput.value = String(index + 1);
                        }
                        positionInput.name = `activities_setup[${rowIndex}][position]`;
                    }
                    if (valueInput) {
                        valueInput.name = `activities_setup[${rowIndex}][value]`;
                    }
                    if (labelInput) {
                        labelInput.name = `activities_setup[${rowIndex}][label]`;
                    }
                    if (shortLabelInput) {
                        shortLabelInput.name = `activities_setup[${rowIndex}][short_label]`;
                    }
                    if (priceInput) {
                        priceInput.name = `activities_setup[${rowIndex}][price]`;
                    }
                    if (displayOnInput) {
                        displayOnInput.name = `activities_setup[${rowIndex}][display_on][]`;
                    }
                });
            }

            function parseActivitiesSetupItems() {
                const items = [];
                if (!setupInput) {
                    return items;
                }

                let parsed = null;
                const raw = (setupInput.value || '').trim();
                if (raw !== '') {
                    try {
                        parsed = JSON.parse(raw);
                        if (typeof parsed === 'string') {
                            parsed = JSON.parse(parsed);
                        }
                    } catch (error) {
                        parsed = null;
                    }
                }

                const sourceItems = parsed && Array.isArray(parsed.items) ? parsed.items : initialActivityItems;
                if (!Array.isArray(sourceItems)) {
                    return items;
                }

                sourceItems.forEach((item, index) => {
                    if (!item || typeof item !== 'object') {
                        return;
                    }

                    let displayOn = [];
                    if (Array.isArray(item.display_on)) {
                        displayOn = item.display_on.map((id) => String(id)).filter(Boolean);
                    } else if (item.fee_prices && typeof item.fee_prices === 'object') {
                        displayOn = Object.keys(item.fee_prices).map((id) => String(id)).filter(Boolean);
                    } else if (item.registration_fee_id) {
                        displayOn = [String(item.registration_fee_id)];
                    }

                    const firstFeePrice = item.fee_prices && typeof item.fee_prices === 'object'
                        ? Object.values(item.fee_prices)[0]
                        : null;

                    items.push({
                        value: String(item.value || '').trim(),
                        label: String(item.label || item.value || '').trim(),
                        short_label: String(item.short_label || item.short_desc || '').trim(),
                        price: item.price ?? firstFeePrice ?? '',
                        position: item.position ?? (index + 1),
                        display_on: displayOn,
                    });
                });

                return items.sort((a, b) => Number(a.position || 0) - Number(b.position || 0));
            }

            function loadActivitiesSetupBuilder() {
                if (!activitiesSetupItems || activitiesBuilderLoaded) {
                    return;
                }
                activitiesSetupItems.innerHTML = '';
                const items = parseActivitiesSetupItems();
                items.forEach((item) => activitiesSetupItems.appendChild(createActivitiesSetupRow(item)));
                syncActivitiesSetupPositions();
                activitiesBuilderLoaded = true;
            }

            function serializeActivitiesSetupBuilder() {
                if (!setupInput || !activitiesSetupItems) {
                    return;
                }

                syncActivitiesSetupPositions();
                const items = [];

                Array.from(activitiesSetupItems.querySelectorAll('.activities-setup-item-row')).forEach((row, index) => {
                    const rawPosition = row.querySelector('.activities-item-position')?.value?.trim() || '';
                    const position = Number(rawPosition);
                    const valueInput = row.querySelector('.activities-item-value')?.value?.trim() || '';
                    const labelInput = row.querySelector('.activities-item-label')?.value?.trim() || valueInput;
                    const shortLabelInput = row.querySelector('.activities-item-short-label')?.value?.trim() || '';
                    const rawPrice = row.querySelector('.activities-item-price')?.value?.trim() || '';
                    const displayOn = Array.from(row.querySelector('.activities-item-display-on')?.selectedOptions || [])
                        .map((option) => String(option.value || '').trim())
                        .filter(Boolean);

                    const labelTextForSlug = String(labelInput || '').replace(/<[^>]*>/g, ' ');
                    const value = valueInput || String(labelTextForSlug || '')
                        .toLowerCase()
                        .trim()
                        .replace(/[^a-z0-9]+/g, '_')
                        .replace(/^_+|_+$/g, '');

                    if (value !== '') {
                        items.push({
                            value,
                            label: labelInput || value,
                            short_label: shortLabelInput,
                            price: rawPrice === '' ? null : Number(rawPrice),
                            position: Number.isFinite(position) && position > 0 ? Math.floor(position) : (index + 1),
                            display_on: displayOn,
                        });
                    }
                });

                setupInput.value = JSON.stringify({ mode: 'activities', items });
                if (setupJsonInput) {
                    setupJsonInput.value = setupInput.value;
                }
            }

            function toggleActivitySetupBuilder() {
                const showBuilder = isActivityField();
                if (activitiesSetupBuilderWrap) {
                    activitiesSetupBuilderWrap.classList.toggle('d-none', !showBuilder);
                }
                if (setupGroup) {
                    setupGroup.classList.toggle('d-none', showBuilder);
                }
                if (showBuilder) {
                    loadActivitiesSetupBuilder();
                    setTimeout(initAllActivitiesLabelEditors, 0);
                }
            }

            toggleClassesBasedOnValue(selectElement.value);
            togglePaymentElements();

            hasPaymentCheckbox.addEventListener('change', togglePaymentElements);
            selectElement.addEventListener('change', function() {
                toggleClassesBasedOnValue(selectElement.value);
            });
            addActivitiesSetupItemBtn?.addEventListener('click', function() {
                if (!activitiesSetupItems) {
                    return;
                }
                activitiesSetupItems.appendChild(createActivitiesSetupRow({}));
                syncActivitiesSetupPositions();
                setTimeout(initAllActivitiesLabelEditors, 0);
            });
            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tabTrigger => {
                tabTrigger.addEventListener('shown.bs.tab', function(e) {
                    if (e.target && e.target.getAttribute('data-bs-target') === '#setup' && isActivityField()) {
                        setTimeout(initAllActivitiesLabelEditors, 0);
                    }
                });
            });

            formElement.addEventListener('submit', function() {
                if (conditionJsEditor) {
                    conditionJsEditor.save();
                }

                if (isActivityField()) {
                    serializeActivitiesSetupBuilder();
                } else if (setupJsonInput) {
                    setupJsonInput.value = setupInput?.value || '';
                }

                if (selectElement.value === 'countries' && optionsInput) {
                    const excluded = (excludedCountries?.value || '')
                        .split('\n')
                        .map(item => item.trim())
                        .filter(Boolean);
                    optionsInput.value = JSON.stringify({
                        excluded_countries: excluded
                    });
                }
            });
        });
    </script>
@endsection
