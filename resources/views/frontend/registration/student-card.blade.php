@extends('frontend.layout.layout')

@section('page')
    <div class="container px-3" style="min-height:550px">
        <div class="row">
            <div class="col-12 text-center">
                <img src="{{ get_option('app_logo', '/assets/images/all-logo.png') }}" class="mb-5" alt="">
                <h1 class="text-center fw-bold">
                    @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                        DOSTAVA STUDENTSKE KARTICE
                    @else
                        STUDENT CARD UPLOAD
                    @endif
                </h1>
            </div>
            <div class="col-12 col-md-8 offset-md-2 mt-4">
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <div class="card p-4">
                    <form method="POST" action="{{ route('registration.student-card.submit', $registration->key) }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="token" value="{{ request()->query('token') }}">
                        <div class="mb-3">
                            <label for="student_card" class="form-label">
                                @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                                    Studentska kartica
                                @else
                                    Student card
                                @endif
                            </label>
                            <input class="form-control" type="file" id="student_card" name="student_card" accept=".jpg,.jpeg,.png,.pdf">
                        </div>
                        <div class="mb-3">
                            <label for="student_card_2" class="form-label">
                                @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                                    Studentska kartica 2
                                @else
                                    Student card 2
                                @endif
                            </label>
                            <input class="form-control" type="file" id="student_card_2" name="student_card_2" accept=".jpg,.jpeg,.png,.pdf">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            @if ($registration->country == 'Serbia' || $registration->country == 'Srbija')
                                Završi
                            @else
                                Finish
                            @endif
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
