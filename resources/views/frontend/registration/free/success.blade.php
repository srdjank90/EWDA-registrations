@extends('frontend.layout.layout')

@section('page')
    <div class="container px-3" style="min-height:550px">
        <div class="row">
            <div class="col-12 text-center">
                <img src="/assets/images/banner.png" class="mb-5" alt="">
                <h1 class="text-center fw-bold text-success">
                    @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                        ONLAJN REGISTRACIJA JE ZAVRŠENA
                    @else
                        ONLINE REGISTRATION DONE
                    @endif
                </h1>
            </div>
            <div class="col-12 text-center">
                @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                    Vaša registracija je primljena pod kodom
                @else
                    Your registration is received with registration code
                @endif
                <strong>{{ $registration->key }}</strong>
            </div>
            <div class="col-12 text-center mt-3">
                <a href="{{ get_option('app_return_url', '#') }}">
                    @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                        Povratak na početnu
                    @else
                        Back to home
                    @endif
                </a>
            </div>
        </div>
    </div>
@endsection
