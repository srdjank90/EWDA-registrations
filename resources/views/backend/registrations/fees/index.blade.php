@extends('backend.layout.layout')

@section('page')

    <div class="container-fluid page-container">

        <div class="page-header">
            <div>
                <div class="page-title">Registration Fees
                    <span class="count">{{ count($registrationFees) }} fees</span>
                </div>
                <p class="page-desc">Here you can add, find and manage all Registration Fees.</p>
            </div>
            <div>
                <a href="{{ route('backend.registrations.fees.create') }}" class="btn btn-default">
                    <i class="fa-solid fa-circle-plus"></i>
                    Add Registration Fee
                </a>
                <a href="{{ route('backend.registrations.fees.settings') }}" class="btn btn-default"><i
                        class="fa-solid fa-gear"></i> Settings</a>
            </div>
        </div>

        <div class="content-box">
            <form method="GET" class="mb-4" action="{{ route('backend.registrations.fees.index') }}">
                <div class="row">

                </div>
            </form>

            @if ($registrationFees->isEmpty())
                <p>No registration fees found.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Early</th>
                            <th>Regular</th>
                            <th>Late</th>
                            <th>Payment</th>
                            <th width="70"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registrationFees as $fee)
                            <tr>
                                <td>{{ $fee->id }}</td>
                                <td>{{ $fee->name }}</td>
                                <td> 
                                    <span>{{ $fee->text_early }} 
                                    @if ($fee->text_early_vat != '')
                                        <i class="fa-solid fa-hand-holding-dollar" data-bs-toggle="tooltip" data-bs-placement="top" title="With VAT: {{ $fee->text_early_vat }}"></i></span> 
                                    @endif
                                </td>
                                <td> 
                                    <span>{{ $fee->text_regular }} 
                                    @if ($fee->text_regular_vat != '')
                                        <i class="fa-solid fa-hand-holding-dollar" data-bs-toggle="tooltip" data-bs-placement="top" title="With VAT: {{ $fee->text_regular_vat }}"></i></span> 
                                    @endif
                                </td>
                                <td> 
                                    <span>{{ $fee->text_late }} 
                                    @if ($fee->text_late_vat != '')
                                        <i class="fa-solid fa-hand-holding-dollar" data-bs-toggle="tooltip" data-bs-placement="top" title="With VAT: {{ $fee->text_late_vat }}"></i></span> 
                                    @endif
                                </td>
                                <td>
                                    @if ($fee->has_payment)
                                        <span class="status success">Yes</span>
                                    @else
                                        <span class="status danger">No</span>
                                    @endif
                                </td>
                                <td class="text-end float-end">
                                    <a class="btn btn-icon" href="{{ route('backend.registrations.fees.edit', $fee) }}"><i
                                            class="fa-solid fa-pencil"></i></a>
                                    <form action="{{ route('backend.registrations.fees.destroy', $fee) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-icon"
                                            onclick="return confirm('Are you sure you want to delete this registration?');"><i
                                                class="fa-regular fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-between align-items-center">
                    <div>

                    </div>
                    <div>

                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection
