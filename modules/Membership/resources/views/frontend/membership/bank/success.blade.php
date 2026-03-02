@extends('frontend.layout.layout')

@section('page')
    <div class="container px-3" style="min-height:550px">
        <div class="row">
            <div class="col-12 text-center">
                <img src="{{ get_option('app_logo', '/assets/images/all-logo.png') }}" class="mb-5" alt="">
                <h1 class="text-center fw-bold text-black">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        ČLANARINA PLAĆANJE NA RAČUN BANKE
                    @else
                        MEMBERSHIP BANK PAYMENT
                    @endif
                </h1>
            </div>
            <div class="col-12 text-center">
                @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                    Vaša članarina je primljena sa kodom članarine
                @else
                    Your membership is received with membership code
                @endif
                <strong>{{ $membership->key }}</strong>
            </div>
            <div class="col-12 text-center">
                @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                    Proforma faktura sa detaljima plaćanja automatski je poslata na e-mail adresu koju ste naveli.
                @else
                    A Proforma Invoice with payment details is automatically sent to the email address you provided.
                @endif
            </div>
            <div class="col-12 text-center mt-3">
                <a href="{{ get_option('app_return_url', '#') }}">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Povratak na početnu
                    @else
                        Back to home
                    @endif
                </a>
            </div>
        </div>
    </div>
@endsection
