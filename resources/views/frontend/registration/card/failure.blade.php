@extends('frontend.layout.layout')

@section('page')
    <div class="container px-3" style="min-height:450px">
        <div class="row">
            <div class="col-12 text-center">
                <img src="/assets/images/banner.png" class="mb-5" alt="">
                <h1 class="text-center fw-bold text-danger">ONLINE REGISTRATION CARD PAYMENT FAIL</h1>
                <p class="text-center">
                    If you have problem contact us on email: <a
                        href="mailto:prijava@congrexpo.co.rs">prijava@congrexpo.co.rs</a>
                </p>
            </div>

            <div class="col-md-12">
                <table>
                    <tr>
                        <td style="width:40%">Registration ID:</td>
                        <td>{{ $registration->key }}</td>
                    </tr>
                    <tr>
                        <td style="width:40%">Title:</td>
                        <td>{{ getFieldValue('title', $registration->id) }}</td>
                    </tr>
                    <tr>
                        <td style="width:40%">Name:</td>
                        <td>{{ getFieldValue('first_name', $registration->id) }}
                            {{ getFieldValue('last_name', $registration->id) }}</td>
                    </tr>
                    <tr>
                        <td style="width:40%">Country:</td>
                        <td>{{ getFieldValue('country', $registration->id) }}</td>
                    </tr>
                    <tr>
                        <td style="width:40%">City:</td>
                        <td>{{ getFieldValue('city', $registration->id) }}</td>
                    </tr>
                    <tr>
                        <td style="width:40%">Postal:</td>
                        <td>{{ getFieldValue('zip', $registration->id) }}</td>
                    </tr>
                    <tr>
                        <td style="width:40%">Address:</td>
                        <td>{{ getFieldValue('address', $registration->id) }} </td>
                    </tr>
                    <tr>
                        <td style="width:40%">Email:</td>
                        <td> {{ getFieldValue('email', $registration->id) }} </td>
                    </tr>
                    <tr>
                        <td style="width:40%">Institution:</td>
                        <td> {{ getFieldValue('institution', $registration->id) }} </td>
                    </tr>
                    <tr>
                        <td style="width:40%">Order ID:</td>
                        <td>{{ $transaction['customerId'] }}</td>
                    </tr>
                    <tr>
                        <td style="width:40%">Description:</td>
                        <td>{{ $registration->payment_text }}</td>
                    </tr>

                    <tr>
                        <td style="width:40%">Amount:</td>
                        <td>{{ number_format($registration->price_rsd, 2) }} {{ get_option('price_rsd_sign') }}</td>
                    </tr>
                    <tr>
                        <td style="width:40%">Transaction Status:</td>
                        <td>{{ $transaction['responseMsg'] }}</td>
                    </tr>
                    <tr>
                        <td style="width:40%">Transaction Status Code:</td>
                        <td>{{ $transaction['responseCode'] }}</td>
                    </tr>
                    <tr>
                        <td style="width:40%">Company:</td>
                        <td>CONGREXPO d.o.o.</td>
                    </tr>
                    <tr>
                        <td style="width:40%">TIN:</td>
                        <td>TIN: RS103454345</td>
                    </tr>
                    <tr>
                        <td style="width:40%">Address:</td>
                        <td>Svetozara Markovica 81/5, 11000 Belgrade,Serbia</td>
                    </tr>
                </table>
            </div>

            <div class="col-12 text-center mt-3">
                <a href="{{ get_option('app_return_url', '#') }}"> Back to {{ get_option('app_name') }}</a>
            </div>
        </div>
    </div>
@endsection
