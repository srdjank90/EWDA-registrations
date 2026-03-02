@extends('frontend.layout.layout')

@section('page')
    @php
        $country = (string) getFieldValue('country', $registration->id);
        $isSerbian = $country === 'Serbia' || $country === 'Srbija';
        $paymentSummaryHtml = registration_format_payment_summary_html((string) ($registration->payment_text ?? ''));
        $city = getFieldValue('city', $registration->id);
        $postal = getFieldValue('postal_code', $registration->id) ?: getFieldValue('zip', $registration->id);
    @endphp

    <style>
        .payment-page {
            max-width: 1100px;
            margin: 0 auto;
            padding: 24px 12px 40px;
        }

        .payment-header-card {
            background: linear-gradient(135deg, #eefcf3 0%, #f8fffb 100%);
            border: 1px solid #cdeed9;
            border-radius: 18px;
            padding: 22px;
            margin-bottom: 14px;
        }

        .payment-summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .payment-summary-item {
            border: 1px solid #e3e9f2;
            border-radius: 12px;
            background: #fff;
            padding: 10px 12px;
        }

        .payment-summary-label {
            color: #667085;
            font-size: .78rem;
            margin-bottom: 2px;
        }

        .payment-summary-value {
            font-weight: 600;
            color: #111827;
            word-break: break-word;
        }

        .payment-card {
            border: 1px solid #dce5f1;
            border-radius: 16px;
            background: #fff;
            margin-bottom: 14px;
        }

        .payment-card-head {
            border-bottom: 1px solid #eef2f8;
            padding: 12px 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .payment-card-body {
            padding: 12px 14px;
        }

        .payment-field-row {
            border-bottom: 1px dashed #e7edf6;
            padding: 9px 0;
        }

        .payment-field-row:last-child {
            border-bottom: 0;
        }

        .payment-field-label {
            color: #667085;
            font-size: .82rem;
            margin-bottom: 2px;
        }

        .payment-field-value {
            color: #111827;
            font-weight: 500;
            word-break: break-word;
        }

        @media (max-width: 768px) {
            .payment-summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="payment-page">
        <div class="text-center mb-3">
            <img src="{{ get_option('app_logo', '/assets/images/all-logo.png') }}" alt="Event logo" class="img-fluid mb-3">
            <h1 class="h3 fw-bold mb-1">
                {{ $isSerbian ? 'Uplata karticom je uspešno završena' : 'Card payment completed successfully' }}
            </h1>
            <p class="text-muted mb-0">
                {{ $isSerbian ? 'Vaša registracija je potvrđena.' : 'Your registration has been confirmed.' }}
            </p>
        </div>

        <div class="payment-header-card">
            <div class="payment-summary-grid">
                <div class="payment-summary-item">
                    <div class="payment-summary-label">{{ $isSerbian ? 'Broj prijave' : 'Registration ID' }}</div>
                    <div class="payment-summary-value">{{ $registration->key }}</div>
                </div>
                <div class="payment-summary-item">
                    <div class="payment-summary-label">{{ $isSerbian ? 'Order ID' : 'Order ID' }}</div>
                    <div class="payment-summary-value">{{ $transaction['customerId'] ?? $transaction['merchantPaymentId'] ?? $registration->key }}</div>
                </div>
                <div class="payment-summary-item">
                    <div class="payment-summary-label">{{ $isSerbian ? 'Transakcija' : 'Transaction ID' }}</div>
                    <div class="payment-summary-value">{{ $transaction['pgTranId'] ?? '-' }}</div>
                </div>
                <div class="payment-summary-item">
                    <div class="payment-summary-label">{{ $isSerbian ? 'Iznos' : 'Amount' }}</div>
                    <div class="payment-summary-value">{{ number_format((float) ($transaction['amount'] ?? $registration->price_rsd), 2) }} {{ get_option('price_rsd_sign') }}</div>
                </div>
            </div>
        </div>

        <div class="payment-card">
            <div class="payment-card-head">{{ $isSerbian ? 'Detalji transakcije' : 'Transaction details' }}</div>
            <div class="payment-card-body">
                <div class="payment-field-row">
                    <div class="payment-field-label">{{ $isSerbian ? 'Status transakcije' : 'Transaction status' }}</div>
                    <div class="payment-field-value">{{ $transaction['responseMsg'] ?? $transaction['responseMessage'] ?? 'Success' }}</div>
                </div>
                <div class="payment-field-row">
                    <div class="payment-field-label">{{ $isSerbian ? 'Kod statusa' : 'Status code' }}</div>
                    <div class="payment-field-value">{{ $transaction['responseCode'] ?? '-' }}</div>
                </div>
                <div class="payment-field-row">
                    <div class="payment-field-label">{{ $isSerbian ? 'Datum transakcije' : 'Transaction date' }}</div>
                    <div class="payment-field-value">{{ $transaction['pgTranDate'] ?? '-' }}</div>
                </div>
                @if ((string) ($registration->payment_text ?? '') !== '')
                    <div class="payment-field-row">
                        <div class="payment-field-label">{{ $isSerbian ? 'Rezime plaćanja' : 'Payment summary' }}</div>
                        <div class="payment-field-value">{!! $paymentSummaryHtml !!}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="payment-card">
            <div class="payment-card-head">{{ $isSerbian ? 'Podaci o učesniku' : 'Participant details' }}</div>
            <div class="payment-card-body">
                <div class="payment-field-row">
                    <div class="payment-field-label">{{ $isSerbian ? 'Ime i prezime' : 'Name' }}</div>
                    <div class="payment-field-value">{{ getFieldValue('title', $registration->id) }} {{ getFieldValue('first_name', $registration->id) }} {{ getFieldValue('last_name', $registration->id) }}</div>
                </div>
                <div class="payment-field-row">
                    <div class="payment-field-label">{{ $isSerbian ? 'Institucija' : 'Institution' }}</div>
                    <div class="payment-field-value">{{ getFieldValue('institution', $registration->id) }}</div>
                </div>
                <div class="payment-field-row">
                    <div class="payment-field-label">{{ $isSerbian ? 'Email' : 'Email' }}</div>
                    <div class="payment-field-value">{{ getFieldValue('email', $registration->id) }}</div>
                </div>
                <div class="payment-field-row">
                    <div class="payment-field-label">{{ $isSerbian ? 'Adresa' : 'Address' }}</div>
                    <div class="payment-field-value">{{ getFieldValue('address', $registration->id) }}, {{ $city }}, {{ $postal }}, {{ $country }}</div>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <a class="btn btn-primary" href="{{ get_option('app_return_url', '#') }}">
                {{ $isSerbian ? 'Nazad na ' : 'Back to ' }}{{ get_option('app_name') }}
            </a>
        </div>
    </div>
@endsection
