@extends('frontend.layout.layout')

@section('page')
    <div class="container px-3">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <img src="{{ get_option('app_logo', '/assets/images/all-logo.png') }}" class="mb-5" alt="">
                <h1 class="text-center fw-bold text-black">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        PREGLED ČLANARINE
                    @else
                        REVIEW MEMBERSHIP
                    @endif
                </h1>
            </div>

            <div class="col-md-6 offset-3 mt-5 mb-4 text-center">
                <!-- Membership Data -->
                <div class="fs-5 mb-2">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Ime: <b>{{ $membership->first_name }}</b>
                    @else
                        First name: <b>{{ $membership->first_name }}</b>
                    @endif
                </div>
                <div class="fs-5 mb-2">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Prezime: <b>{{ $membership->last_name }}</b>
                    @else
                        Last name: <b>{{ $membership->last_name }}</b>
                    @endif
                </div>
                <div class="fs-5 mb-2">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Institucija: <b>{{ $membership->institution }}</b>
                    @else
                        Institution: <b>{{ $membership->institution }}</b>
                    @endif
                </div>
                <div class="fs-5 mb-2">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        PIB: <b>{{ $membership->pib }}</b>
                    @else
                        VAT: <b>{{ $membership->pib }}</b>
                    @endif
                </div>
                <div class="fs-5 mb-2">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Broj licence: <b>{{ $membership->register_number }}</b>
                    @else
                        License number: <b>{{ $membership->register_number }}</b>
                    @endif
                </div>
                <div class="fs-5 mb-2">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Adresa: <b>{{ $membership->address }}</b>
                    @else
                        Address: <b>{{ $membership->address }}</b>
                    @endif
                </div>
                <div class="fs-5 mb-2">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Grad: <b>{{ $membership->city }}</b>
                    @else
                        City: <b>{{ $membership->city }}</b>
                    @endif
                </div>
                <div class="fs-5 mb-2">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Država: <b>{{ $membership->country }}</b>
                    @else
                        Country: <b>{{ $membership->country }}</b>
                    @endif
                </div>
                <div class="fs-5 mb-2">
                    Email: <b>{{ $membership->email }}</b>
                </div>
                <div class="fs-5 mb-2">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Telefon: <b>{{ $membership->phone }}</b>
                    @else
                        Phone: <b>{{ $membership->phone }}</b>
                    @endif
                </div>
                <div class="fs-5 mb-2">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Način plaćanja:
                        @if ($membership->payment_method == 'bank')
                            <b>Uplata na račun u banci</b>
                        @endif
                    @else
                        Payment method:
                        @if ($membership->payment_method == 'bank')
                            <b>Payment to bank account</b>
                        @endif
                    @endif
                </div>
                <div class="fs-3">
                    @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                        Cena: <b>{{ $membership->formatted_price_rsd }}</b>
                    @else
                        Price: <b>{{ $membership->formatted_price }}</b>
                    @endif
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a class="btn btn-secondary" href="{{ route('membership.cancel', $membership->key) }}">
                        @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                            Odustani
                        @else
                            Cancel
                        @endif
                    </a>
                    <a class="btn btn-primary" href="{{ route('membership.confirm', $membership->key) }}">
                        @if ($membership->country == 'Serbia' || $membership->country == 'Srbija')
                            Potvrdi
                        @else
                            Confirm
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
