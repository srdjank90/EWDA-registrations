@extends('frontend.layout.layout')

@section('page')
    @php
        $country = (string) getFieldValue('country', $registration->id);
        $isSerbian = $country === 'Serbia' || $country === 'Srbija';
        $paymentSummaryHtml = registration_format_payment_summary_html((string) ($registration->payment_text ?? ''));
    @endphp

    <style>
        .payment-page {
            max-width: 1100px;
            margin: 0 auto;
            padding: 24px 12px 40px;
        }

        .payment-header-card {
            background: linear-gradient(135deg, #fff3f3 0%, #fff9f9 100%);
            border: 1px solid #f4cdcd;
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
            <h1 class="h3 fw-bold text-danger mb-1">
                {{ $isSerbian ? 'Plaćanje karticom nije uspelo' : 'Card payment failed' }}
            </h1>
            <p class="text-muted mb-0">
                {{ $isSerbian ? 'Pokušajte ponovo ili kontaktirajte podršku.' : 'Please try again or contact support.' }}
                <a href="mailto:prijava@congrexpo.co.rs">prijava@congrexpo.co.rs</a>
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
                    <div class="payment-summary-label">{{ $isSerbian ? 'Iznos' : 'Amount' }}</div>
                    <div class="payment-summary-value">{{ number_format((float) $registration->price_rsd, 2) }} {{ get_option('price_rsd_sign') }}</div>
                </div>
                <div class="payment-summary-item">
                    <div class="payment-summary-label">{{ $isSerbian ? 'Status' : 'Status' }}</div>
                    <div class="payment-summary-value">{{ $transaction['responseMsg'] ?? $transaction['responseMessage'] ?? 'Failed' }}</div>
                </div>
            </div>
        </div>

        <div class="payment-card">
            <div class="payment-card-head">{{ $isSerbian ? 'Detalji transakcije' : 'Transaction details' }}</div>
            <div class="payment-card-body">
                <div class="payment-field-row">
                    <div class="payment-field-label">{{ $isSerbian ? 'Kod statusa' : 'Status code' }}</div>
                    <div class="payment-field-value">{{ $transaction['responseCode'] ?? '-' }}</div>
                </div>
                @if ((string) ($registration->payment_text ?? '') !== '')
                    <div class="payment-field-row">
                        <div class="payment-field-label">{{ $isSerbian ? 'Rezime plaćanja' : 'Payment summary' }}</div>
                        <div class="payment-field-value">{!! $paymentSummaryHtml !!}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="text-center mt-3">
            <a class="btn btn-primary" href="{{ get_option('app_return_url', '#') }}">
                {{ $isSerbian ? 'Nazad na ' : 'Back to ' }}{{ get_option('app_name') }}
            </a>
        </div>
    </div>
@endsection
