@extends('frontend.layout.layout')

@section('page')
    <div class="container px-3" style="min-height:550px">
        <div class="row">
            <div class="col-12 text-center">
                <img src="{{ get_option('app_logo', '/assets/images/all-logo.png') }}" class="mb-5" alt="">
                <h1 class="text-center fw-bold text-success">
                    @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                        HVALA NA DOSTAVLJENIM INFORMACIJAMA
                    @else
                        THANK YOU FOR THE SUBMITTED INFORMATION
                    @endif
                </h1>
            </div>
        </div>
    </div>
@endsection
