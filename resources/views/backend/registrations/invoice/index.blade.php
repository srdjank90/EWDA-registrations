@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">
                    Registration {{ $registration->key }} 
                    <span class="count">Invoice</span>
                </div>
                <p class="page-desc">Add date and send invoice to registrant</p>
            </div>
            
        </div>
        
        <div class="content-box">
            <form method="POST" action="{{ route('backend.registration.invoice.send', $registration->id) }}">
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-4 col-xs-12">
                        
                        @csrf
                        <div class="form-group mb-2 mt-3">
                            <label for="payment-date">Date of issue</label>
                            <input type="date" value="{{$registration->paid_at !== null ? \Carbon\Carbon::parse($registration->paid_at)->format('Y-m-d') : '' }}" name="payment_date" id="payment-date" class="form-control" />
                        </div>
                        <div class="">
                            @if($registration->paid_at != null)
                                 You have already sent the invoice to this registrant.
                            @endif
                            <button type="submit" class="btn btn-default float-end mt-3">Send</button>
                           
                        </div>
                           

                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
