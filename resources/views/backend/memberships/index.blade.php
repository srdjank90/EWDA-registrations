@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Memberships <span class="count">{{ $memberships->total() }} members</span>
                </div>
                <p class="page-desc">Here you can find all memberships.</p>
            </div>
            <div class="page-header-actions">
                <form action="{{ route('backend.memberships.export') }}" method="GET">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                    <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-default"><i class="fa-solid fa-file-csv"></i> Download
                        CSV</button>
                </form>
                <a href="{{ route('backend.memberships.settings') }}" class="btn btn-default"><i
                        class="fa-solid fa-gear"></i> Settings</a>
            </div>
        </div>

        <div class="content-box">
            <form method="GET" class="mb-4" action="{{ route('backend.memberships.index') }}">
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
                            <input type="text" class="search-input" name="search" value="{{ request('search') }}"
                                placeholder="Search memberships...">
                        </div>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-default"><i class="fa-solid fa-filter"></i>
                            Filtriraj</button>
                        <a href="{{ route('backend.memberships.index') }}" class="btn btn-default w-auto"><i
                                class="fa-solid fa-arrow-rotate-left"></i> Resetuj</a>

                    </div>

                </div>
            </form>

            @if ($memberships->isEmpty())
                <p>No memberships found.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th width="95">#</th>
                            <th>Participant</th>
                            <th>Country</th>
                            <th class="text-center" width="50">Method</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="175">Paid at</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($memberships as $membership)
                            <tr>
                                <td><code class="code-text">{{ $membership->id }}</code></td>
                                <td>{{ $membership->first_name }} {{ $membership->last_name }}</td>
                                <td>{{ $membership->country }}</td>
                                <td class="text-center" style="font-size:25px">
                                    <i class="fa-solid fa-building-columns" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Bank transfer"></i>
                                </td>

                                <td>
                                    <span class="status success" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="{{ $membership->formatted_price_rsd }}">{{ $membership->formatted_price }}</span>

                                </td>

                                <td>
                                    @if ($membership->status == 'Pending')
                                        <span class="status warning">{{ $membership->status }}</span>
                                    @endif
                                    @if ($membership->status == 'Completed')
                                        <span class="status success">{{ $membership->status }}</span>
                                    @endif
                                    @if ($membership->status == 'Canceled')
                                        <span class="status danger">{{ $membership->status }}</span>
                                    @endif
                                    @if ($membership->status == 'Submitted')
                                        <span class="status info">{{ $membership->status }}</span>
                                    @endif
                                </td>

                                <td>{{ $membership->created_at }}</td>
                                <td>{{ $membership->paid_at }}</td>
                                <td class="text-end">
                                    @if ($membership->status == 'Pending')
                                        <a class="btn btn-icon confirm-payment-btn" href="javascript:void(0)"
                                            data-id="{{ $membership->id }}"
                                            data-first-name="{{ $membership->first_name }}"
                                            data-last-name="{{ $membership->last_name }}" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Confirm Payment Date"><i
                                                class="fa-regular fa-calendar-check"></i></a>
                                    @endif
                                    <a class="btn btn-icon"
                                        href="{{ route('backend.memberships.edit', $membership->id) }}"><i
                                            class="fa-solid fa-pencil"></i></a>
                                    <form action="{{ route('backend.memberships.destroy', $membership) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-icon"
                                            onclick="return confirm('Are you sure you want to delete this membership?');"><i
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
                        {{ $memberships->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="modal" id="confirmPaymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="confirmPaymentModalTitle" class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="">
                        <input type="hidden" id="csrf_token" value="{{ csrf_token() }}">
                        <p>Select date when payment is received</p>
                        <div class="form-group">
                            <label for="paymentDate">Payment date</label>
                            <input type="date" class="form-control" id="paymentDate" name="paid_at">
                        </div>
                        <input type="hidden" id="membershipId" name="membershipId">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="savePayment">Update</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        document.querySelectorAll(".confirm-payment-btn").forEach(button => {
            button.addEventListener("click", function() {
                let id = this.getAttribute("data-id");
                let firstName = this.getAttribute("data-first-name");
                let lastName = this.getAttribute("data-last-name");
                var paymentModal = new bootstrap.Modal(document.getElementById("confirmPaymentModal"));
                paymentModal.show();

                document.getElementById("confirmPaymentModalTitle").innerHTML =
                    `Confirm payment for ${firstName} ${lastName}`;
                document.getElementById("membershipId").value = id;
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("savePayment").addEventListener("click", function() {
                let paymentDate = document.getElementById("paymentDate").value;
                let membershipId = document.getElementById("membershipId").value;
                let csrfToken = document.getElementById("csrf_token").value;
                if (!membershipId || !paymentDate) {
                    alert("Morate uneti datum plaćanja!");
                    return;
                }

                fetch(`/backend/memberships/confirm-payment/${membershipId}`, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify({
                            paid_at: paymentDate
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById("paymentDate").value = "";
                        let modal = bootstrap.Modal.getInstance(document.getElementById(
                            "confirmPaymentModal"));
                        modal.hide();
                        setTimeout(() => {
                            location.reload();
                        }, 500);
                    })
                    .catch(error => console.error("Greška:", error));
            });
        });
    </script>
@endsection
