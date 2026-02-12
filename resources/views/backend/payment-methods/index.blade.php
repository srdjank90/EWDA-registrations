@extends('backend.layout.layout')

@section('page')

    <div class="container-fluid page-container">

        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Payment Methods
                    <span class="count">{{ count($paymentMethods) }} methods</span>
                </div>
                <p class="page-desc">Here you can add, find and manage payment methods.</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('backend.paymentmethods.create') }}" class="btn btn-default">
                    <i class="fa-solid fa-circle-plus"></i>
                    Add Payment Method
                </a>
                <a href="{{ route('backend.paymentmethods.settings') }}" class="btn btn-default"><i
                        class="fa-solid fa-gear"></i> Settings</a>
            </div>
        </div>

        <div class="content-box">
            <form method="GET" class="mb-4" action="{{ route('backend.paymentmethods.index') }}">
                <div class="row">

                </div>
            </form>

            @if ($paymentMethods->isEmpty())
                <p>No payment methods found.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Info</th>
                            <th>mode</th>
                            <th width="70"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($paymentMethods as $method)
                            <tr>
                                <td>{{ $method->id }}</td>
                                <td>{{ $method->name }}</td>
                                <td>{{ $method->type }}</td>
                                <td>{{ $method->info }}</td>
                                <td>{{ $method->mode }}</td>
                                <td class="text-end">
                                    <a class="btn btn-icon" href="{{ route('backend.paymentmethods.edit', $method) }}"><i
                                            class="fa-solid fa-pencil"></i></a>
                                    <form action="{{ route('backend.paymentmethods.destroy', $method) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-icon"
                                            onclick="return confirm('Are you sure you want to delete this payment method?');"><i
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
