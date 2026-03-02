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
                    <input type="hidden" name="paid_from" value="{{ request('paid_from') }}">
                    <input type="hidden" name="paid_to" value="{{ request('paid_to') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-default"><i class="fa-solid fa-file-csv"></i> Download
                        CSV</button>
                </form>
            </div>
        </div>

        <div class="content-box">
            @include('backend.components.table-filters', [
                'action' => route('backend.registrations.index'),
                'resetUrl' => route('backend.registrations.index'),
                'idPrefix' => 'registrations-filters',
            ])

            @if ($registrations->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fa-regular fa-folder-open"></i>
                    </div>
                    <h3 class="empty-state-title">No registrations found</h3>
                    <p class="empty-state-text">There are no registrations for the selected filters yet.</p>
                    @if (request('status') || request('date_from') || request('date_to') || request('paid_from') || request('paid_to'))
                        <a href="{{ route('backend.registrations.index') }}" class="btn btn-default">
                            <i class="fa-solid fa-arrow-rotate-left"></i> Reset filters
                        </a>
                    @endif
                </div>
            @else
                <x-backend.table :rows="$registrations" :columns="[
                    ['label' => '#', 'width' => '95'],
                    ['label' => 'Participant'],
                    ['label' => 'Country'],
                    ['label' => 'Method', 'class' => 'text-center', 'width' => '50'],
                    ['label' => 'Price'],
                    ['label' => 'Info', 'width' => '30'],
                    ['label' => 'Status'],
                    ['label' => 'Date'],
                    ['label' => '', 'width' => '70'],
                ]">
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
                            <td class="text-end">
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
                </x-backend.table>
            @endif
        </div>
    </div>
@endsection
