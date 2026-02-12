@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">
                    Registration {{ $registration->key }} 
                    <span class="count">{{ $registration->status }}</span>
                </div>
                <p class="page-desc">Edit registration details and send invoice.</p>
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
        
        <div class="content-box">
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="text-muted">ID</div>
                    <div><code class="code-text">{{ $registration->id }}</code></div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Created</div>
                    <div>{{ $registration->created_at ? $registration->created_at->format('d M Y H:i') : '-' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Paid at</div>
                    <div>{{ $registration->paid_at ? \Carbon\Carbon::parse($registration->paid_at)->format('d M Y H:i') : '-' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Payment method</div>
                    <div>{{ $paymentMethod ? $paymentMethod->name : '-' }}</div>
                </div>
            </div>

            <form action="{{ route('backend.registrations.update', $registration->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="form-group col-md-3">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="Submitted" {{ old('status', $registration->status) == 'Submitted' ? 'selected' : '' }}>
                                Submitted</option>
                            <option value="Pending" {{ old('status', $registration->status) == 'Pending' ? 'selected' : '' }}>
                                Pending</option>
                            <option value="Completed" {{ old('status', $registration->status) == 'Completed' ? 'selected' : '' }}>
                                Completed</option>
                            <option value="Canceled" {{ old('status', $registration->status) == 'Canceled' ? 'selected' : '' }}>
                                Canceled</option>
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

                <div class="form-group">
                    <label for="payment_text">Payment description</label>
                    <textarea class="form-control" id="payment_text" name="payment_text" rows="2">{{ old('payment_text', $registration->payment_text) }}</textarea>
                </div>

                @if (isset($registrationFee))
                    <div class="mb-3">
                        <strong>Registration Fee:</strong> {{ $registrationFee->name }}
                    </div>
                @endif

                @foreach ($fieldValues as $value)
                    @php
                        $field = $value->baseField;
                        $inputType = $field ? $field->input_type : null;
                    @endphp
                    @if ($value->name != 'payment_method' && $value->name != 'registration_fee_id')
                        @if ($inputType === 'file')
                            <div class="mb-3">
                                <label class="form-label">{{ $field?->label ?? $value->name }}</label>
                                @if ($value->value)
                                    <div><a target="_blank" href="{{ $value->value }}">{{ $value->value }}</a></div>
                                @else
                                    <div>-</div>
                                @endif
                            </div>
                        @elseif ($inputType === 'placeholder')
                            <div class="mb-3">
                                {!! $field?->predefined_content ?? '' !!}
                            </div>
                        @elseif ($inputType === 'checkbox-multi')
                            @php
                                $options = $field ? explode('|', $field->options) : [];
                                $selectedValues = old('fields_multi.' . $value->id, $value->value ? explode(',', $value->value) : []);
                            @endphp
                            <div class="mb-3">
                                <label class="form-label">{{ $field?->label ?? $value->name }}</label>
                                @foreach ($options as $index => $option)
                                    @php
                                        $parts = explode(':', $option);
                                        $optValue = $parts[0] ?? $option;
                                        $optLabel = $parts[1] ?? $optValue;
                                    @endphp
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                            name="fields_multi[{{ $value->id }}][]" value="{{ $optValue }}"
                                            id="field-{{ $value->id }}-{{ $index }}"
                                            {{ in_array($optValue, $selectedValues, true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="field-{{ $value->id }}-{{ $index }}">
                                            {{ $optLabel }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($inputType === 'radio-multi')
                            @php
                                $options = $field ? explode('|', $field->options) : [];
                                $currentValue = old('fields.' . $value->id, $value->value);
                            @endphp
                            <div class="mb-3">
                                <label class="form-label">{{ $field?->label ?? $value->name }}</label>
                                @foreach ($options as $index => $option)
                                    @php
                                        $parts = explode(':', $option);
                                        $optValue = $parts[0] ?? $option;
                                        $optLabel = $parts[1] ?? $optValue;
                                    @endphp
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="fields[{{ $value->id }}]"
                                            id="field-{{ $value->id }}-{{ $index }}" value="{{ $optValue }}"
                                            {{ $currentValue == $optValue ? 'checked' : '' }}>
                                        <label class="form-check-label" for="field-{{ $value->id }}-{{ $index }}">
                                            {{ $optLabel }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($inputType === 'radio')
                            @php
                                $options = $field ? explode(',', $field->options) : [];
                                $currentValue = old('fields.' . $value->id, $value->value);
                            @endphp
                            <div class="mb-3">
                                <label class="form-label">{{ $field?->label ?? $value->name }}</label>
                                @foreach ($options as $index => $option)
                                    @php $opt = trim($option); @endphp
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="fields[{{ $value->id }}]"
                                            id="field-{{ $value->id }}-{{ $index }}" value="{{ $opt }}"
                                            {{ $currentValue == $opt ? 'checked' : '' }}>
                                        <label class="form-check-label" for="field-{{ $value->id }}-{{ $index }}">
                                            {{ $opt }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($inputType === 'dropdown')
                            @php
                                $options = $field ? explode('|', $field->options) : [];
                                $currentValue = old('fields.' . $value->id, $value->value);
                            @endphp
                            <div class="mb-3">
                                <label class="form-label" for="field-{{ $value->id }}">{{ $field?->label ?? $value->name }}</label>
                                <select class="form-control" id="field-{{ $value->id }}" name="fields[{{ $value->id }}]">
                                    <option value="">Select</option>
                                    @foreach ($options as $option)
                                        <option value="{{ $option }}" {{ $currentValue == $option ? 'selected' : '' }}>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @elseif ($inputType === 'checkbox')
                            @php
                                $currentValue = old('fields.' . $value->id, $value->value);
                            @endphp
                            <div class="mb-3">
                                <input type="hidden" name="fields[{{ $value->id }}]" value="">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="field-{{ $value->id }}"
                                        name="fields[{{ $value->id }}]" value="On"
                                        {{ $currentValue ? 'checked' : '' }}>
                                    <label class="form-check-label" for="field-{{ $value->id }}">
                                        {{ $field?->label ?? $value->name }}
                                    </label>
                                </div>
                            </div>
                        @elseif ($inputType === 'hidden')
                            <input type="hidden" name="fields[{{ $value->id }}]" value="{{ old('fields.' . $value->id, $value->value) }}">
                        @elseif ($inputType === 'email')
                            <div class="form-group">
                                <label for="field-{{ $value->id }}">{{ $field?->label ?? $value->name }}</label>
                                <input class="form-control" type="email" id="field-{{ $value->id }}"
                                    name="fields[{{ $value->id }}]" value="{{ old('fields.' . $value->id, $value->value) }}">
                            </div>
                        @elseif ($inputType === 'text')
                            <div class="form-group">
                                <label for="field-{{ $value->id }}">{{ $field?->label ?? $value->name }}</label>
                                <input class="form-control" type="text" id="field-{{ $value->id }}"
                                    name="fields[{{ $value->id }}]" value="{{ old('fields.' . $value->id, $value->value) }}">
                            </div>
                        @else
                            <div class="form-group">
                                <label for="field-{{ $value->id }}">{{ $field?->label ?? $value->name }}</label>
                                <input class="form-control" type="text" id="field-{{ $value->id }}"
                                    name="fields[{{ $value->id }}]" value="{{ old('fields.' . $value->id, $value->value) }}">
                            </div>
                        @endif
                    @endif
                @endforeach

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-default"><i class="fa-solid fa-floppy-disk"></i> Save
                        changes</button>
                    <a class="btn btn-default" href="{{ route('backend.registrations.index') }}"><i
                            class="fa-solid fa-arrow-left"></i> Back</a>
                </div>
            </form>
        </div>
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

@section('script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sendBtn = document.getElementById("send-invoice-btn");
            if (sendBtn) {
                sendBtn.addEventListener("click", function() {
                    var invoiceModal = new bootstrap.Modal(document.getElementById("sendInvoiceModal"));
                    invoiceModal.show();
                });
            }
        });
    </script>
@endsection
