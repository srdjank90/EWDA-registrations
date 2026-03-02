@extends('frontend.layout.layout')

@section('page')
    @php
        $termsAndConditionsContent = (string) get_option('terms_and_conditions_content', '');
    @endphp
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="card">
                    <div class="card-body">
                        <h2 class="mb-3">Terms and Conditions</h2>
                        @if (trim(strip_tags($termsAndConditionsContent)) !== '')
                            <div>{!! $termsAndConditionsContent !!}</div>
                        @else
                            <p class="text-muted mb-0">Terms and conditions content is not configured yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
