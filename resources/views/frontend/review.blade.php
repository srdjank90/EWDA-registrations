@extends('frontend.layout.layout')

@section('page')
    <div class="container px-3">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <img src="/assets/images/banner.png" class="mb-5" alt="">
                <h1 class="text-center fw-bold text-black">
                    @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                        PREGLED PRIJAVE
                    @else
                        REVIEW REGISTRATION
                    @endif
                </h1>
            </div>
            <div class="col-6 mt-5">
                @foreach ($fieldValues as $value)
                    @if ($value->name != 'payment_method_id' && $value->name != 'registration_fee_id')
                        @if (str_contains($value->value, 'http'))
                            <div class="mb-2"> {{ $value->baseField->label }}: <a target="_blank"
                                    href="{{ $value->value }}">{{ $value->value }}</a> </div>
                        @else
                            @php
                                $label = explode('/', $value->baseField->label);
                                $labelSrb = $label[1];
                                $labelEng = $label[0];
                                $valueV = explode('/', $value->value);
                                if (count($valueV) == 2) {
                                    $valueEng = $valueV[0];
                                    $valueSrb = $valueV[1];
                                } else {
                                    $valueEng = $valueV[0];
                                    $valueSrb = $valueV[0];
                                }

                            @endphp
                            @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                                <div class="mb-2"> {{ $labelSrb }}: <b>{{ $valueSrb }}</b> </div>
                            @else
                                <div class="mb-2"> {{ $labelEng }}: <b>{{ $valueEng }}</b> </div>
                            @endif
                        @endif
                    @endif
                @endforeach
            </div>

            <div class="col-6 mt-5">

                @if ($paymentMethod && $paymentMethod->name && $paymentMethod->name !== '')
                    <div class="mb-2">
                        @php
                            $pMet = explode('/', $paymentMethod->name);
                        @endphp
                        @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                            Način plaćanja: <strong>{{ $pMet[1] }}</strong>
                        @else
                            Payment method: <strong>{{ $pMet[0] }}</strong>
                        @endif
                    </div>
                @endif

                @if ($registrationFee && $registrationFee->name && $registrationFee->name !== '')
                    <div class="mb-2">
                        @php
                            $fee = explode('|', $registrationFee->name);
                        @endphp
                        @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                            Kotizacija: <strong>{{ $fee[1] }}</strong>
                        @else
                            Registration Fee: <strong>{{ $fee[0] }}</strong>
                        @endif
                    </div>
                @endif

                @if ($registration->payment_text && $registration->payment_text !== '' && $registration->price > 0)
                    <div class="mb-2">
                        @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                            Rezime plaćanja:<b>{{ $registration->payment_text }} </b>
                        @else
                            Payments summary:<b>{{ $registration->payment_text }} </b>
                        @endif
                    </div>
                @endif

                @if ($registration->price && $registration->price !== '')
                    <div class="mb-2">
                        @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                            <span class="fs-5">Cena:</span>
                            <span class="fs-4 fw-bold">{{ number_format($registration->price_rsd, 2) }}
                                {{ get_option('price_rsd_sign') }}</span>
                        @else
                            <span class="fs-5">Price:</span>
                            <span class="fs-4 fw-bold">{{ number_format($registration->price, 2) }}
                                {{ get_option('price_eur_sign') }}</span>
                        @endif

                    </div>
                @endif

            </div>

            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a class="btn btn-secondary" href="{{ route('registration.cancel', $registration->key) }}">
                        @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                            Odustani
                        @else
                            Cancel
                        @endif
                    </a>
                    <a class="btn btn-primary" href="{{ route('registration.confirm', $registration->key) }}">
                        @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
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
