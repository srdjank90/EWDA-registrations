@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Registrations <span class="count">{{ $registrations->total() }} registrations</span>
                </div>
                <p class="page-desc">Here you can find all participant registrations.</p>
            </div>
            <div class="page-header-actions">
                <form action="{{ route('backend.registrations.export') }}" method="GET">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                    <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-default"><i class="fa-solid fa-file-csv"></i> Download
                        CSV</button>
                </form>
                <a href="{{ route('backend.registrations.settings') }}" class="btn btn-default"><i
                        class="fa-solid fa-gear"></i> Settings</a>
            </div>
        </div>

        <div class="content-box">
            <form method="GET" class="mb-4" action="{{ route('backend.registrations.index') }}">
                <div class="row">
                    <div class="form-group col-auto">
                        <!-- Status dropdown -->
                        <select class="" name="status" id="status">
                            <option value="">-- Choose --</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed
                            </option>
                            <option value="Canceled" {{ request('status') == 'Canceled' ? 'selected' : '' }}>Canceled
                            </option>
                            <option value="Submited" {{ request('status') == 'Submited' ? 'selected' : '' }}>Submited
                            </option>
                        </select>
                    </div>
                    <div class="form-group col-auto">
                        <input type="date" class="" name="date_from" value="{{ request('date_from') }}"
                            placeholder="Datum od">
                    </div>
                    <div class="form-group col-auto">
                        <input type="date" class="" name="date_to" value="{{ request('date_to') }}"
                            placeholder="Datum do">
                    </div>
                    <div class="form-group col-auto">
                        <div class="search-container">
                            <input type="text" class="search-input" value="{{ request('search') }}"
                                placeholder="Search registrations...">
                        </div>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-default"><i class="fa-solid fa-filter"></i>
                            Filtriraj</button>
                        <a href="{{ route('backend.registrations.index') }}" class="btn btn-default w-auto"><i
                                class="fa-solid fa-arrow-rotate-left"></i> Resetuj</a>

                    </div>

                </div>
            </form>

            @if ($registrations->isEmpty())
                <p>No registrations found.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th width="95">#</th>
                            <th>Participant</th>
                            <th>Country</th>
                            <th class="text-center" width="50">Method</th>
                            <th>Price</th>
                            <th width="30">Info</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="70"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registrations as $registration)
                            <tr>
                                <td><code class="code-text">{{ $registration->key }}</code></td>
                                <td>{{ $registration->first_name }} {{ $registration->last_name }}</td>
                                <td>{{ $registration->country }}</td>
                                <td class="text-center" style="font-size:25px">
                                    @if (isset($registration->paymentMethod->type) && $registration->paymentMethod->type == 'bank-transfer')
                                        <i class="fa-solid fa-building-columns" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Bank transfer"></i>
                                    @elseif (isset($registration->paymentMethod->type) && $registration->paymentMethod->type == 'card-transfer')
                                        <i class="fa-regular fa-credit-card" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Card transfer"></i>
                                    @else
                                        <i class="fa-regular fa-thumbs-up" data-bs-toggle="tooltip" data-bs-placement="top"
                                            title="Free registration"></i>
                                    @endif
                                </td>

                                <td>
                                    <span class="status success" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="{{ $registration->formatted_price_rsd }}">{{ $registration->formatted_price }}</span>

                                </td>
                                <td class="text-center" style="font-size:25px">
                                    <span><i class="fa-solid fa-receipt" data-bs-toggle="tooltip" data-bs-placement="left"
                                            title="{{ $registration->payment_text }}"></i></span>
                                </td>
                                <td>
                                    @if ($registration->status == 'Pending')
                                        <span class="status warning">{{ $registration->status }}</span>
                                    @endif
                                    @if ($registration->status == 'Completed')
                                        <span class="status success">{{ $registration->status }}</span>
                                    @endif
                                    @if ($registration->status == 'Canceled')
                                        <span class="status danger">{{ $registration->status }}</span>
                                    @endif
                                    @if ($registration->status == 'Submitted')
                                        <span class="status info">{{ $registration->status }}</span>
                                    @endif
                                </td>

                                <td>{{ $registration->created_at }}</td>
                                <td class="text-end float-end">
                                    <a class="btn btn-icon"
                                        href="{{ route('backend.registrations.edit', $registration->id) }}"><i
                                            class="fa-solid fa-pencil"></i></a>
                                    <form action="{{ route('backend.registrations.destroy', $registration) }}"
                                        method="POST" style="display:inline;">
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
                        {{ $registrations->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
