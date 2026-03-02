@extends('backend.layout.layout')

@section('page')
    @php
        $fieldValuesBySection = [];
        $orphanFieldValues = [];

        foreach ($fieldValues as $fieldValue) {
            $baseField = $fieldValue->baseField;
            if (!$baseField) {
                $orphanFieldValues[] = $fieldValue;
                continue;
            }

            $sectionId = $baseField->registration_section_id;
            if (!isset($fieldValuesBySection[$sectionId])) {
                $fieldValuesBySection[$sectionId] = collect();
            }

            $fieldValuesBySection[$sectionId]->push($fieldValue);
        }

        foreach ($fieldValuesBySection as $sectionId => $items) {
            $fieldValuesBySection[$sectionId] = $items->sortBy(function ($item) {
                return $item->baseField->position ?? 99999;
            })->values();
        }
    @endphp

    <div class="container-fluid page-container registration-edit-page">
        <div class="page-header">
            <div class="d-flex align-items-center gap-1">
                <a href="javascript:void(0)" class="btn btn-default btn-icon back-circle-btn history-back-btn"
                    data-fallback="{{ route('backend.registrations.index') }}" aria-label="Back">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div class="page-header-content">
                    <div class="page-title">
                        Registration {{ $registration->key }}
                        <span class="count">{{ $registration->status }}</span>
                    </div>
                    <p class="page-desc">Edit registration details with values exactly as submitted on frontend.</p>
                </div>
            </div>
            <div class="page-header-actions">
                <form action="{{ route('backend.registration.instructions.send', $registration->id) }}" method="POST"
                    class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-default"
                        onclick="return confirm('Send payment instructions to registrant?');">
                        <i class="fa-solid fa-paper-plane"></i> Send Instructions
                    </button>
                </form>
                @if (isset($registrationFee) && stripos($registrationFee->name ?? '', 'student') !== false)
                    <form action="{{ route('backend.registration.student-card.send', $registration->id) }}" method="POST"
                        class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-default"
                            onclick="return confirm('Send student card upload link to registrant?');">
                            <i class="fa-solid fa-paper-plane"></i> Send Student Card Link
                        </button>
                    </form>
                @endif
                <button type="button" class="btn btn-default" id="send-invoice-btn">
                    <i class="fa-solid fa-envelope"></i> Send Invoice
                </button>
            </div>
        </div>

        <div class="content-box registration-edit-summary mb-3">
            <div class="row g-3">
                <div class="col-12 col-md-3">
                    <div class="summary-tile">
                        <div class="summary-label">ID</div>
                        <div><code class="code-text">{{ $registration->id }}</code></div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="summary-tile">
                        <div class="summary-label">Created</div>
                        <div>{{ $registration->created_at ? $registration->created_at->format('d M Y H:i') : '-' }}</div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="summary-tile">
                        <div class="summary-label">Paid at</div>
                        <div>{{ $registration->paid_at ? \Carbon\Carbon::parse($registration->paid_at)->format('d M Y H:i') : '-' }}</div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="summary-tile">
                        <div class="summary-label">Payment method</div>
                        <div>{{ $paymentMethod ? $paymentMethod->name : '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend.registrations.update', $registration->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="content-box mb-3">
                <div class="alert alert-info registration-edit-help mb-3">
                    <i class="fa-solid fa-circle-info me-2"></i>
                    Review data per section. Conditional fields are automatically shown/hidden based on selected values (same rules as frontend).
                </div>
                <div class="row g-3">
                    <div class="form-group col-md-3">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="Submitted" {{ old('status', $registration->status) == 'Submitted' ? 'selected' : '' }}>Submitted</option>
                            <option value="Pending" {{ old('status', $registration->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Completed" {{ old('status', $registration->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Canceled" {{ old('status', $registration->status) == 'Canceled' ? 'selected' : '' }}>Canceled</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="payment_method_id">Payment method</label>
                        <select class="form-control" id="payment_method_id" name="payment_method_id">
                            <option value="">-- Choose --</option>
                            @foreach ($paymentMethods as $method)
                                <option value="{{ $method->id }}"
                                    {{ (string) old('payment_method_id', $registration->payment_method_id) === (string) $method->id ? 'selected' : '' }}>
                                    {{ $method->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="price">Price (EUR)</label>
                        <input class="form-control" type="number" step="0.01" min="0" id="price" name="price"
                            value="{{ old('price', $registration->price) }}" required>
                        <small class="text-muted">Current RSD: {{ $registration->formatted_price_rsd }}</small>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="paid_at">Paid at</label>
                        <input class="form-control" type="date" id="paid_at" name="paid_at"
                            value="{{ old('paid_at', $registration->paid_at ? \Carbon\Carbon::parse($registration->paid_at)->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label for="payment_text">Payment description</label>
                    <textarea class="form-control" id="payment_text" name="payment_text" rows="2">{{ old('payment_text', $registration->payment_text) }}</textarea>
                </div>

                @if (isset($registrationFee))
                    <div class="registration-fee-chip mt-3">
                        <strong>Registration Fee:</strong> {{ $registrationFee->name }}
                    </div>
                @endif
            </div>

            <ul class="nav nav-tabs mb-0" role="tablist">
                @foreach ($sections as $section)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab"
                            data-bs-target="#registration-section-tab-{{ $section->id }}" type="button" role="tab">
                            {{ $section->name }}
                        </button>
                    </li>
                @endforeach
                @if (!empty($orphanFieldValues))
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#registration-section-tab-legacy"
                            type="button" role="tab">Legacy</button>
                    </li>
                @endif
            </ul>

            <div class="tab-content">
                @foreach ($sections as $section)
                    @php
                        $sectionValues = $fieldValuesBySection[$section->id] ?? collect();
                        $sectionElementId = $section->selector ?: 'registration-section-' . $section->id;
                        $isSponsorSection = str_contains(strtolower((string) $section->name), 'sponsor') || str_contains(strtolower((string) $section->selector), 'sponsor');
                    @endphp
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="registration-section-tab-{{ $section->id }}"
                        role="tabpanel">
                        <div class="content-box section-pane-box">
                            <div id="{{ $sectionElementId }}" class="registration-edit-section-root {{ $isSponsorSection ? 'registration-sponsor-section' : '' }}"
                                data-section-name="{{ strtolower((string) $section->name) }}">
                                @if ($section->show_description && $section->description)
                                    <p class="text-muted mb-3">{{ registration_primary_text($section->description) }}</p>
                                @endif

                                @forelse ($sectionValues as $value)
                                    @php
                                        $field = $value->baseField;
                                        $inputType = $field ? $field->input_type : null;
                                        $label = $field?->label ?: $value->name;
                                        $fieldName = $value->name;
                                        $currentValue = old('fields.' . $value->id, $value->value);
                                        $required = $field?->required ? 'required' : '';
                                        $options = registration_parse_field_options($field);
                                    @endphp

                                    @if ($value->name !== 'payment_method' && $value->name !== 'registration_fee_id')
                                        @if ($inputType === 'file')
                                            <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $fieldName }}">
                                                <label class="form-label">{{ registration_primary_text($label) }}</label>
                                                @if ($value->value)
                                                    <div><a target="_blank" href="{{ $value->value }}">{{ $value->value }}</a></div>
                                                @else
                                                    <div>-</div>
                                                @endif
                                            </div>
                                        @elseif ($inputType === 'placeholder')
                                            <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $fieldName }}">
                                                {!! $field?->predefined_content ?? '' !!}
                                            </div>
                                        @elseif ($inputType === 'checkbox-multi')
                                            @php
                                                $selectedValues = preg_split('/[\n,\|]+/', (string) $currentValue);
                                                $selectedValues = array_filter(array_map(fn($item) => registration_primary_text(trim((string) $item, " \t\n\r\0\x0B\"'")), $selectedValues ?: []), fn($item) => $item !== '');
                                            @endphp
                                            <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $fieldName }}">
                                                <label class="form-label">{{ registration_primary_text($label) }}</label>
                                                @if (!empty($field?->description))
                                                    <div class="small text-muted mb-1">{{ registration_primary_text($field->description) }}</div>
                                                @endif
                                                @foreach ($options as $index => $option)
                                                    <div class="form-check">
                                                        <input class="form-check-input" data-field-name="{{ $fieldName }}" type="checkbox"
                                                            name="fields_multi[{{ $value->id }}][]" value="{{ $option['value'] }}"
                                                            id="field-{{ $value->id }}-{{ $index }}"
                                                            {{ in_array($option['value'], $selectedValues, true) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="field-{{ $value->id }}-{{ $index }}">
                                                            {{ $option['label'] }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @elseif ($inputType === 'radio-multi' || $inputType === 'radio' || $inputType === 'activities')
                                            @php
                                                $normalizedCurrent = registration_primary_text(trim((string) $currentValue, " \t\n\r\0\x0B\"'"));
                                            @endphp
                                            <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $fieldName }}">
                                                <label class="form-label">{{ registration_primary_text($label) }}</label>
                                                @if (!empty($field?->description))
                                                    <div class="small text-muted mb-1">{{ registration_primary_text($field->description) }}</div>
                                                @endif
                                                @foreach ($options as $index => $option)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" data-field-name="{{ $fieldName }}"
                                                            name="fields[{{ $value->id }}]" id="field-{{ $value->id }}-{{ $index }}"
                                                            value="{{ $option['value'] }}" {{ $required }}
                                                            {{ $normalizedCurrent === registration_primary_text($option['value']) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="field-{{ $value->id }}-{{ $index }}">
                                                            {{ $option['label'] }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @elseif ($inputType === 'dropdown' || $inputType === 'countries')
                                            <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $fieldName }}">
                                                <label class="form-label" for="field-{{ $value->id }}">{{ registration_primary_text($label) }}</label>
                                                <select class="form-control" data-field-name="{{ $fieldName }}" id="field-{{ $value->id }}"
                                                    name="fields[{{ $value->id }}]" {{ $required }}>
                                                    <option value="">Select</option>
                                                    @if ($inputType === 'countries')
                                                        @foreach (registration_countries() as $country)
                                                            <option value="{{ $country }}" {{ (string) $currentValue === (string) $country ? 'selected' : '' }}>
                                                                {{ $country }}
                                                            </option>
                                                        @endforeach
                                                    @else
                                                        @foreach ($options as $option)
                                                            <option value="{{ $option['value'] }}" {{ registration_primary_text((string) $currentValue) === registration_primary_text($option['value']) ? 'selected' : '' }}>
                                                                {{ $option['label'] }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @if (!empty($field?->info))
                                                    <small class="text-muted">{{ registration_primary_text($field->info) }}</small>
                                                @endif
                                            </div>
                                        @elseif ($inputType === 'checkbox')
                                            <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $fieldName }}">
                                                <input type="hidden" name="fields[{{ $value->id }}]" value="">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" data-field-name="{{ $fieldName }}"
                                                        id="field-{{ $value->id }}" name="fields[{{ $value->id }}]" value="On"
                                                        {{ !empty($currentValue) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="field-{{ $value->id }}">
                                                        {{ registration_primary_text($label) }}
                                                    </label>
                                                </div>
                                                @if (!empty($field?->description))
                                                    <small class="text-muted">{{ registration_primary_text($field->description) }}</small>
                                                @endif
                                            </div>
                                        @elseif ($inputType === 'hidden')
                                            <input type="hidden" data-field-name="{{ $fieldName }}" name="fields[{{ $value->id }}]"
                                                value="{{ $currentValue }}">
                                        @elseif ($inputType === 'textarea')
                                            <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $fieldName }}">
                                                <label for="field-{{ $value->id }}" class="form-label">{{ registration_primary_text($label) }}</label>
                                                <textarea class="form-control" data-field-name="{{ $fieldName }}" id="field-{{ $value->id }}" name="fields[{{ $value->id }}]"
                                                    rows="3" {{ $required }}>{{ $currentValue }}</textarea>
                                                @if (!empty($field?->info))
                                                    <small class="text-muted">{{ registration_primary_text($field->info) }}</small>
                                                @endif
                                            </div>
                                        @elseif ($inputType === 'number')
                                            <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $fieldName }}">
                                                <label for="field-{{ $value->id }}" class="form-label">{{ registration_primary_text($label) }}</label>
                                                <input class="form-control" type="number" data-field-name="{{ $fieldName }}" id="field-{{ $value->id }}"
                                                    name="fields[{{ $value->id }}]" value="{{ $currentValue }}" {{ $required }}>
                                            </div>
                                        @elseif ($inputType === 'email')
                                            <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $fieldName }}">
                                                <label for="field-{{ $value->id }}" class="form-label">{{ registration_primary_text($label) }}</label>
                                                <input class="form-control" type="email" data-field-name="{{ $fieldName }}" id="field-{{ $value->id }}"
                                                    name="fields[{{ $value->id }}]" value="{{ $currentValue }}" {{ $required }}>
                                            </div>
                                        @else
                                            <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $fieldName }}">
                                                <label for="field-{{ $value->id }}" class="form-label">{{ registration_primary_text($label) }}</label>
                                                <input class="form-control" type="text" data-field-name="{{ $fieldName }}" id="field-{{ $value->id }}"
                                                    name="fields[{{ $value->id }}]" value="{{ $currentValue }}" {{ $required }}>
                                                @if (!empty($field?->info))
                                                    <small class="text-muted">{{ registration_primary_text($field->info) }}</small>
                                                @endif
                                            </div>
                                        @endif
                                    @endif
                                @empty
                                    <div class="text-muted">No saved fields in this section for current registration.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endforeach

                @if (!empty($orphanFieldValues))
                    <div class="tab-pane fade" id="registration-section-tab-legacy" role="tabpanel">
                        <div class="content-box section-pane-box">
                            @foreach ($orphanFieldValues as $value)
                                <div class="registration-edit-field mb-3" data-field-wrapper data-field-name="{{ $value->name }}">
                                    <label class="form-label">{{ $value->name }}</label>
                                    <input class="form-control" type="text" name="fields[{{ $value->id }}]"
                                        data-field-name="{{ $value->name }}" value="{{ old('fields.' . $value->id, $value->value) }}">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="content-box mt-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-default"><i class="fa-solid fa-floppy-disk"></i> Save changes</button>
                </div>
            </div>
        </form>
    </div>

    <div class="modal" id="sendInvoiceModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Send invoice</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('backend.registration.invoice.send', $registration->id) }}">
                    <div class="modal-body">
                        @csrf
                        <p class="mb-2">Add date and send invoice to registrant.</p>
                        <div class="form-group">
                            <label for="payment-date">Date of issue</label>
                            <input type="date"
                                value="{{ $registration->paid_at !== null ? \Carbon\Carbon::parse($registration->paid_at)->format('Y-m-d') : '' }}"
                                name="payment_date" id="payment-date" class="form-control" />
                        </div>
                        @if ($registration->paid_at != null)
                            <div class="mt-2 text-muted">Invoice has already been sent for this registrant.</div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <style>
        .registration-edit-summary .summary-tile {
            border: 1px solid #e8ecf3;
            border-radius: 12px;
            padding: 10px 12px;
            background: #fafbfd;
            height: 100%;
        }

        .registration-edit-summary .summary-label {
            font-size: 12px;
            color: #6f7a8a;
            margin-bottom: 4px;
        }

        .registration-edit-help {
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 14px;
        }

        .registration-fee-chip {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: #f4f7fb;
            border: 1px solid #dbe4f1;
            font-size: 13px;
        }

        .section-pane-box {
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }

        .registration-edit-page .nav-tabs .nav-link {
            font-weight: 600;
        }

        .registration-edit-page .registration-edit-field {
            border: 1px solid #edf1f7;
            border-radius: 10px;
            padding: 10px 12px;
            background: #fff;
        }

        .registration-edit-page .registration-edit-field + .registration-edit-field {
            margin-top: 10px;
        }

        .registration-edit-page .registration-edit-field .form-label {
            font-weight: 600;
            margin-bottom: 6px;
        }
    </style>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sendBtn = document.getElementById('send-invoice-btn');
            if (sendBtn) {
                sendBtn.addEventListener('click', function() {
                    const invoiceModal = new bootstrap.Modal(document.getElementById('sendInvoiceModal'));
                    invoiceModal.show();
                });
            }

            const safeNullElement = {
                classList: {
                    add() {},
                    remove() {},
                    toggle() {
                        return false;
                    },
                    contains() {
                        return false;
                    },
                },
                style: {},
                value: '',
                checked: false,
                disabled: false,
                textContent: '',
                innerHTML: '',
                parentElement: null,
                setAttribute() {},
                removeAttribute() {},
                addEventListener() {},
                removeEventListener() {},
                querySelector() {
                    return null;
                },
                querySelectorAll() {
                    return [];
                },
                closest() {
                    return null;
                },
            };

            @foreach ($sections as $section)
                @php
                    $selector = (string) ($section->selector ?? '');
                    $isValidIdentifier = preg_match('/^[A-Za-z_$][A-Za-z0-9_$]*$/', $selector) === 1;
                    $sectionElementId = $selector !== '' ? $selector : 'registration-section-' . $section->id;
                @endphp
                @if ($isValidIdentifier)
                    let {{ $selector }} = document.getElementById('{{ $sectionElementId }}') || safeNullElement;
                @endif
            @endforeach

            function getFieldInputsByAlias(alias) {
                return Array.from(document.querySelectorAll(`[data-field-name="${alias}"]`));
            }

            function getFieldWrapperByAlias(alias) {
                return document.querySelector(`[data-field-wrapper][data-field-name="${alias}"]`);
            }

            function sanitizeOptionValue(value) {
                return String(value || '')
                    .toLowerCase()
                    .replaceAll('"', '')
                    .replaceAll("'", '')
                    .replaceAll('\\', '')
                    .trim();
            }

            function resolveSelectedValueByAliases(aliases) {
                for (const alias of aliases) {
                    const inputs = getFieldInputsByAlias(alias);
                    const checkedRadio = inputs.find((el) => el.type === 'radio' && el.checked);
                    if (checkedRadio) {
                        return sanitizeOptionValue(checkedRadio.value || '');
                    }

                    const selectInput = inputs.find((el) => el.tagName === 'SELECT');
                    if (selectInput && selectInput.value) {
                        return sanitizeOptionValue(selectInput.value);
                    }
                }

                return '';
            }

            function clearWrapperInputs(wrapper) {
                if (!wrapper) {
                    return;
                }

                wrapper.querySelectorAll('input, textarea, select').forEach((element) => {
                    if (element.type === 'checkbox' || element.type === 'radio') {
                        element.checked = false;
                    } else if (element.type !== 'hidden') {
                        element.value = '';
                    }
                });
            }

            function toggleWrapper(wrapper, show) {
                if (!wrapper) {
                    return;
                }

                wrapper.classList.toggle('d-none', !show);
                wrapper.querySelectorAll('input, textarea, select').forEach((element) => {
                    if (!show) {
                        element.setAttribute('disabled', 'disabled');
                    } else {
                        element.removeAttribute('disabled');
                    }
                });

                if (!show) {
                    clearWrapperInputs(wrapper);
                }
            }

            function applyDietaryConditionalInputs() {
                const selectedValue = resolveSelectedValueByAliases([
                    'dietary_requirements',
                    'dietary_requirement',
                    'dietary',
                ]);

                const allergyWrapper = getFieldWrapperByAlias('dietary_alergies') || getFieldWrapperByAlias('dietary_allergies');
                const otherWrapper = getFieldWrapperByAlias('dietary_other');

                const showAllergy = selectedValue.includes('allerg') || selectedValue.includes('alerg');
                const showOther = selectedValue.includes('other') || selectedValue.includes('drugo');

                if (!selectedValue) {
                    toggleWrapper(allergyWrapper, false);
                    toggleWrapper(otherWrapper, false);
                    return;
                }

                toggleWrapper(allergyWrapper, showAllergy);
                toggleWrapper(otherWrapper, showOther);
            }

            function applyLetterInvitationConditionalInputs() {
                const letterValue = resolveSelectedValueByAliases([
                    'letter_of_invitation',
                    'letter_invitation',
                    'invitation_letter',
                ]);

                const passportWrapper = getFieldWrapperByAlias('passport_no') || getFieldWrapperByAlias('passport_number');
                if (!passportWrapper) {
                    return;
                }

                const yesValues = ['yes', 'da', 'true', '1'];
                const showPassport = yesValues.includes(letterValue) || letterValue.startsWith('yes') || letterValue.startsWith('da');
                toggleWrapper(passportWrapper, showPassport);
            }

            function applySponsorInformationConditionalSection() {
                const sectionBySelector = document.getElementById('sponsorInformationSection');
                const sectionByName = Array.from(document.querySelectorAll('.registration-edit-section-root')).find((sectionEl) => {
                    const name = String(sectionEl.dataset.sectionName || '').toLowerCase();
                    return name.includes('sponsor');
                });
                const sponsorSection = sectionBySelector || sectionByName;

                if (!sponsorSection) {
                    return;
                }

                const selectedValue = resolveSelectedValueByAliases([
                    'payment_type',
                    'payment_option',
                    'payment_options',
                    'payment_method',
                ]);

                const shouldShow = selectedValue.includes('sponsor') || selectedValue.includes('sponzor');
                sponsorSection.classList.toggle('d-none', !shouldShow);
                sponsorSection.querySelectorAll('input, textarea, select').forEach((element) => {
                    if (!shouldShow) {
                        element.setAttribute('disabled', 'disabled');
                    } else {
                        element.removeAttribute('disabled');
                    }
                });
            }

            function conditionsJS() {
                const originalGetElementById = document.getElementById.bind(document);
                document.getElementById = function(id) {
                    return originalGetElementById(id) || safeNullElement;
                };

                try {
                    const cancelationPolicy = document.getElementById('cancelationPolicy') ||
                        document.getElementById('cancellationPolicy') ||
                        document.querySelector('[data-field-name="cancelationPolicy"]') ||
                        document.querySelector('[data-field-name="cancellationPolicy"]') ||
                        document.querySelector('[data-field-name="cancelation_policy"]') ||
                        document.querySelector('[data-field-name="cancellation_policy"]');
                    window.cancelationPolicy = cancelationPolicy;
                    window.cancellationPolicy = cancelationPolicy;

                    @foreach ($sections as $section)
                        @if ($section->conditions_js)
                            try {
                                {!! $section->conditions_js !!}
                            } catch (error) {
                                console.error('Section conditions_js error (section_id={{ $section->id }})', error);
                            }
                        @endif

                        @foreach ($section->fields as $field)
                            @if ($field->conditions_js)
                                try {
                                    {!! $field->conditions_js !!}
                                } catch (error) {
                                    console.error('Field conditions_js error (field_id={{ $field->id }}, section_id={{ $section->id }})', error);
                                }
                            @endif
                        @endforeach
                    @endforeach
                } finally {
                    document.getElementById = originalGetElementById;
                }
            }

            function parseConditions() {
                applyDietaryConditionalInputs();
                applyLetterInvitationConditionalInputs();
                applySponsorInformationConditionalSection();

                try {
                    conditionsJS();
                } catch (error) {
                    console.error('conditionsJS execution error:', error);
                }
            }

            document.querySelectorAll('input, textarea, select').forEach((element) => {
                const eventName = element.type === 'checkbox' || element.type === 'radio' || element.tagName === 'SELECT' ? 'change' : 'input';
                element.addEventListener(eventName, () => {
                    setTimeout(parseConditions, 0);
                });
            });

            parseConditions();
        });
    </script>
@endsection
