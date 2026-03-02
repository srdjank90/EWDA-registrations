@extends('frontend.layout.layout')

@section('page')
    @php
        $isSerbian = $registration->country == 'Serbia' || $registration->country == 'Srbija';
        $filteredValues = $fieldValues->filter(function ($value) {
            return !in_array($value->name, ['payment_method_id'], true);
        });
        $groupedValues = $filteredValues->groupBy(function ($value) {
            return optional($value->baseField)->registration_section_id ?? 0;
        });
        $paymentMethodName = registration_primary_text(optional($paymentMethod)->name ?? '');
        $registrationFeeName = registration_primary_text(optional($registrationFee)->name ?? '');
    @endphp

    <style>
        .review-page {
            max-width: 1100px;
            margin: 0 auto;
            padding: 24px 12px 96px;
        }

        .review-header-card {
            background: linear-gradient(135deg, #f8fbff 0%, #f3f6fb 100%);
            border: 1px solid #dce5f1;
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 16px;
        }

        .review-summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .review-summary-item {
            border: 1px solid #e3e9f2;
            border-radius: 12px;
            background: #fff;
            padding: 10px 12px;
        }

        .review-summary-label {
            color: #667085;
            font-size: .78rem;
            margin-bottom: 2px;
        }

        .review-summary-value {
            font-weight: 600;
            color: #111827;
        }

        .review-card {
            border: 1px solid #dce5f1;
            border-radius: 16px;
            background: #fff;
            margin-bottom: 14px;
        }

        .review-card-head {
            border-bottom: 1px solid #eef2f8;
            padding: 12px 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .review-card-body {
            padding: 12px 14px;
        }

        .review-field-row {
            border-bottom: 1px dashed #e7edf6;
            padding: 9px 0;
        }

        .review-field-row:last-child {
            border-bottom: 0;
        }

        .review-field-label {
            color: #667085;
            font-size: .82rem;
            margin-bottom: 2px;
        }

        .review-field-value {
            color: #111827;
            font-weight: 500;
            word-break: break-word;
        }

        .review-file-preview {
            margin-top: 8px;
            width: 350px;
            max-width: 100%;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #f9fafb;
            overflow: hidden;
        }

        .review-file-preview img {
            display: block;
            max-width: 100%;
            height: auto;
        }

        .review-file-preview iframe {
            width: 100%;
            height: 420px;
            border: 0;
            display: block;
            background: #fff;
        }

        .review-action-bar {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, .96);
            border-top: 1px solid #dde6f2;
            padding: 10px 12px;
            backdrop-filter: blur(4px);
        }

        .review-action-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .review-summary-grid {
                grid-template-columns: 1fr;
            }

            .review-action-inner {
                justify-content: stretch;
            }

            .review-action-inner .btn {
                flex: 1;
            }

            .review-file-preview {
                width: 100%;
            }
        }
    </style>

    <div class="review-page">
        <div class="text-center mb-3">
            <img src="{{ get_option('app_logo', '/assets/images/all-logo.png') }}" alt="Event logo" class="img-fluid mb-3">
            <h1 class="h3 fw-bold mb-1">{{ $isSerbian ? 'Pregled Prijave' : 'Registration Review' }}</h1>
            <p class="text-muted mb-0">{{ $isSerbian ? 'Proverite podatke pre potvrde prijave.' : 'Review your details before confirming registration.' }}</p>
        </div>

        <div class="review-header-card">
            <div class="review-summary-grid">
                <div class="review-summary-item">
                    <div class="review-summary-label">{{ $isSerbian ? 'Broj prijave' : 'Registration ID' }}</div>
                    <div class="review-summary-value">{{ $registration->key }}</div>
                </div>
                @if ($paymentMethodName !== '')
                    <div class="review-summary-item">
                        <div class="review-summary-label">{{ $isSerbian ? 'Način plaćanja' : 'Payment method' }}</div>
                        <div class="review-summary-value">{{ $paymentMethodName }}</div>
                    </div>
                @endif
                @if ($registrationFeeName !== '')
                    <div class="review-summary-item">
                        <div class="review-summary-label">{{ $isSerbian ? 'Kotizacija' : 'Registration fee' }}</div>
                        <div class="review-summary-value">{{ $registrationFeeName }}</div>
                    </div>
                @endif
                <div class="review-summary-item">
                    <div class="review-summary-label">{{ $isSerbian ? 'Ukupno' : 'Total' }}</div>
                    <div class="review-summary-value">
                        @if ($isSerbian)
                            {{ number_format((float) $registration->price_rsd, 2) }} {{ get_option('price_rsd_sign') }}
                        @else
                            {{ number_format((float) $registration->price, 2) }} {{ get_option('price_eur_sign') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($registration->payment_text && $registration->payment_text !== '' && $registration->price > 0)
            @php
                $paymentSummaryHtml = registration_format_payment_summary_html((string) $registration->payment_text);
            @endphp
            <div class="review-card">
                <div class="review-card-head">{{ $isSerbian ? 'Rezime plaćanja' : 'Payment summary' }}</div>
                <div class="review-card-body">
                    <div class="review-field-value">{!! $paymentSummaryHtml !!}</div>
                </div>
            </div>
        @endif

        @foreach ($groupedValues as $sectionId => $values)
            @php
                $sectionName = registration_primary_text($sectionNames[$sectionId] ?? '');
                $orderedValues = $values
                    ->sortBy(function ($value) {
                        return $value->name === 'registration_fee_id' ? 0 : 1;
                    })
                    ->values();
            @endphp
            <div class="review-card">
                <div class="review-card-head">{{ $sectionName !== '' ? $sectionName : ($isSerbian ? 'Podaci' : 'Details') }}</div>
                <div class="review-card-body">
                    @foreach ($orderedValues as $value)
                        @php
                            $isRegistrationFeeField = $value->name === 'registration_fee_id';
                            $fieldLabel = registration_primary_text(optional($value->baseField)->label ?? $value->name);
                            $rawValue = (string) $value->value;
                            $fieldValue = registration_field_value_label($value->baseField, $rawValue);
                            $fieldLabel = $isRegistrationFeeField ? ($isSerbian ? 'Kotizacija' : 'Registration fee') : $fieldLabel;
                            $fieldValue = ($isRegistrationFeeField && $registrationFeeName !== '') ? $registrationFeeName : $fieldValue;
                            $fieldName = (string) $value->name;
                            $fieldType = (string) (optional($value->baseField)->input_type ?? '');
                            $isUrl = filter_var($rawValue, FILTER_VALIDATE_URL) !== false;
                            $isFileField = $fieldType === 'file' || str_contains($fieldName, 'student_card');
                            $filePath = $isUrl ? parse_url($rawValue, PHP_URL_PATH) : '';
                            $fileExtension = strtolower(pathinfo((string) $filePath, PATHINFO_EXTENSION));
                            $isImageFile = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                            $isPdfFile = $fileExtension === 'pdf';
                        @endphp
                        <div class="review-field-row">
                            <div class="review-field-label">{{ $fieldLabel }}</div>
                            <div class="review-field-value">
                                @if ($isFileField && $isUrl)
                                    @if ($isImageFile)
                                        <a target="_blank" href="{{ $rawValue }}" class="d-inline-block">
                                            <div class="review-file-preview">
                                                <img src="{{ $rawValue }}" alt="Uploaded file preview">
                                            </div>
                                        </a>
                                    @elseif($isPdfFile)
                                        <a target="_blank" href="{{ $rawValue }}" class="d-inline-block">
                                            <div class="review-file-preview">
                                                <iframe src="{{ $rawValue }}"></iframe>
                                            </div>
                                        </a>
                                    @else
                                        <a target="_blank" href="{{ $rawValue }}">{{ $rawValue }}</a>
                                    @endif
                                @elseif ($isUrl)
                                    <a target="_blank" href="{{ $rawValue }}">{{ $rawValue }}</a>
                                @else
                                    {{ $fieldValue }}
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="review-action-bar">
        <div class="review-action-inner">
            <a class="btn btn-outline-secondary" href="{{ route('registration.cancel', $registration->key) }}">
                {{ $isSerbian ? 'Odustani' : 'Cancel' }}
            </a>
            <a class="btn btn-primary" id="confirmRegistrationBtn" href="{{ route('registration.confirm', $registration->key) }}">
                <span>{{ $isSerbian ? 'Potvrdi prijavu' : 'Confirm registration' }}</span>
                <span class="spinner-border spinner-border-sm ms-2 d-none" id="confirmRegistrationLoader" role="status" aria-hidden="true"></span>
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const confirmBtn = document.getElementById('confirmRegistrationBtn');
            const confirmLoader = document.getElementById('confirmRegistrationLoader');
            if (!confirmBtn || !confirmLoader) {
                return;
            }

            confirmBtn.addEventListener('click', function(event) {
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
                    return;
                }

                confirmBtn.classList.add('disabled');
                confirmBtn.setAttribute('aria-disabled', 'true');
                confirmBtn.style.pointerEvents = 'none';
                confirmLoader.classList.remove('d-none');
            });
        });
    </script>
@endsection
