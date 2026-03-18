@extends('frontend.layout.layout')

@section('page')
@php
$isSerbian = $registration->country == 'Serbia' || $registration->country == 'Srbija';
@endphp

<style>
    .registration-success-page {
        max-width: 860px;
        margin: 0 auto;
        padding: 28px 12px 32px;
    }

    .registration-success-card {
        border: 1px solid #dce5f1;
        border-radius: 18px;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 8px 28px rgba(16, 24, 40, 0.06);
    }

    .registration-success-head {
        padding: 22px 20px;
        background: linear-gradient(135deg, #f8fbff 0%, #f2f6ff 100%);
        border-bottom: 1px solid #e5edf8;
        text-align: center;
    }

    .registration-success-body {
        padding: 20px;
        text-align: center;
    }

    .registration-code-box {
        display: inline-block;
        margin: 10px 0;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid #dbe5f3;
        background: #f8fbff;
        font-weight: 700;
        letter-spacing: .3px;
    }
</style>

<div class="registration-success-page">
    <div class="registration-success-card">
        <div class="registration-success-head">
            <img src="{{ get_option('app_logo', '/assets/images/all-logo.png') }}" alt="Event logo" class="img-fluid mb-3">
            <h1 class="h4 fw-bold text-dark mb-1">
                {{ $isSerbian ? 'Onlajn registracija - bankarsko plaćanje' : 'Online registration - bank payment' }}
            </h1>
        </div>
        <div class="registration-success-body">
            <p class="mb-1">
                {{ $isSerbian ? 'Vaša registracija je primljena.' : 'Your registration has been received.' }}
            </p>
            <p class="mb-1">{{ $isSerbian ? 'Registracioni kod:' : 'Registration code:' }}</p>
            <div class="registration-code-box">{{ $registration->key }}</div>

            <p class="mt-2 mb-0">
                {{ $isSerbian
                        ? 'Predračun sa podacima za plaćanje je automatski poslat na vašu email adresu. <br>Ukoliko ga niste primili na adresu koju ste naveli prilikom registracije, molimo vas da proverite i sve spam/neželjene foldere. <br>Za sve dodatne informacije, molimo vas da kontaktirate Sekretarijat na <a href="mailto:ewda2026@congrexpo.co.rs">ewda2026@congrexpo.co.rs</a>.<br>EWDA 2026 Registracioni tim'
                        : 'A proforma invoice with payment details has been automatically sent to your email address. <br> If you have not received it at the email address provided during registration, please check all spam/junk folders. <br> For any additional information, please contact the Secretariat at <a href="mailto:ewda2026@congrexpo.co.rs">ewda2026@congrexpo.co.rs</a>.<br> EWDA 2026 Registration Team' }}
            </p>

            <div class="mt-3">
                <a href="{{ get_option('app_return_url', '#') }}" class="btn btn-primary">
                    {{ $isSerbian ? 'Povratak na početnu' : 'Back to home' }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection