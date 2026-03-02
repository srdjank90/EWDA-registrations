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
            background: linear-gradient(135deg, #f1fff7 0%, #eff6ff 100%);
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
                <h1 class="h4 fw-bold text-success mb-1">
                    {{ $isSerbian ? 'Onlajn registracija je završena' : 'Online registration completed' }}
                </h1>
            </div>
            <div class="registration-success-body">
                <p class="mb-1">
                    {{ $isSerbian ? 'Vaša registracija je uspešno primljena.' : 'Your registration has been successfully received.' }}
                </p>
                <p class="mb-1">{{ $isSerbian ? 'Registracioni kod:' : 'Registration code:' }}</p>
                <div class="registration-code-box">{{ $registration->key }}</div>

                <div class="mt-3">
                    <a href="{{ get_option('app_return_url', '#') }}" class="btn btn-primary">
                        {{ $isSerbian ? 'Povratak na početnu' : 'Back to home' }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
