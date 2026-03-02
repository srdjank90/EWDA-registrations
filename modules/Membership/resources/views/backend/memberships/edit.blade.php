@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <div class="page-header">
            <div class="page-header-content">
                <div class="d-flex align-items-center gap-2">
                    <a href="javascript:void(0)" class="btn btn-default btn-icon back-circle-btn history-back-btn"
                        data-fallback="{{ route('backend.memberships.index') }}" aria-label="Back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="page-title">
                        Membership {{ $membership->key ?? '#' . $membership->id }}
                        <span class="count">{{ $membership->status }}</span>
                    </div>
                </div>
                <p class="page-desc">Edit membership details and send invoice.</p>
            </div>
            <div class="page-header-actions">
                @if ($membership->status == 'Pending')
                    <button type="button" class="btn btn-default" id="confirm-payment-btn">
                        <i class="fa-regular fa-calendar-check"></i> Confirm Payment
                    </button>
                @endif
                <form action="{{ route('backend.memberships.invoice.send', $membership->id) }}" method="POST"
                    class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-default"
                        onclick="return confirm('Send invoice email to this member?');">
                        <i class="fa-solid fa-envelope"></i> Send Invoice
                    </button>
                </form>
            </div>
        </div>

        <div class="content-box">
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="text-muted">ID</div>
                    <div><code class="code-text">{{ $membership->id }}</code></div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Created</div>
                    <div>{{ $membership->created_at ? $membership->created_at->format('d M Y H:i') : '-' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Paid at</div>
                    <div>
                        {{ $membership->paid_at ? \Carbon\Carbon::parse($membership->paid_at)->format('d M Y H:i') : '-' }}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Payment method</div>
                    <div>{{ $membership->payment_method }}</div>
                </div>
            </div>

            <form action="{{ route('backend.memberships.update', $membership->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="first_name">First name</label>
                        <input class="form-control" type="text" id="first_name" name="first_name"
                            value="{{ old('first_name', $membership->first_name) }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="last_name">Last name</label>
                        <input class="form-control" type="text" id="last_name" name="last_name"
                            value="{{ old('last_name', $membership->last_name) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="institution">Institution</label>
                        <input class="form-control" type="text" id="institution" name="institution"
                            value="{{ old('institution', $membership->institution) }}" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="pib">PIB</label>
                        <input class="form-control" type="text" id="pib" name="pib"
                            value="{{ old('pib', $membership->pib) }}" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="register_number">Register number</label>
                        <input class="form-control" type="text" id="register_number" name="register_number"
                            value="{{ old('register_number', $membership->register_number) }}">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="address">Address</label>
                        <input class="form-control" type="text" id="address" name="address"
                            value="{{ old('address', $membership->address) }}" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="city">City</label>
                        <input class="form-control" type="text" id="city" name="city"
                            value="{{ old('city', $membership->city) }}" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="postal_code">Postal code</label>
                        <input class="form-control" type="text" id="postal_code" name="postal_code"
                            value="{{ old('postal_code', $membership->postal_code) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="country">Country</label>
                        <input class="form-control" type="text" id="country" name="country"
                            value="{{ old('country', $membership->country) }}" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="phone">Phone</label>
                        <input class="form-control" type="text" id="phone" name="phone"
                            value="{{ old('phone', $membership->phone) }}" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="email">Email</label>
                        <input class="form-control" type="email" id="email" name="email"
                            value="{{ old('email', $membership->email) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-3">
                        <label for="payment_method">Payment method</label>
                        <input class="form-control" type="text" id="payment_method" name="payment_method"
                            value="{{ old('payment_method', $membership->payment_method) }}" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="price">Price (EUR)</label>
                        <input class="form-control" type="number" step="0.01" min="0" id="price" name="price"
                            value="{{ old('price', $membership->price) }}" required>
                        <small class="text-muted">Current RSD: {{ $membership->formatted_price_rsd }}</small>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="Submitted" {{ old('status', $membership->status) == 'Submitted' ? 'selected' : '' }}>
                                Submitted</option>
                            <option value="Pending" {{ old('status', $membership->status) == 'Pending' ? 'selected' : '' }}>
                                Pending</option>
                            <option value="Completed"
                                {{ old('status', $membership->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Canceled" {{ old('status', $membership->status) == 'Canceled' ? 'selected' : '' }}>
                                Canceled</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="paid_at">Paid at</label>
                        <input class="form-control" type="date" id="paid_at" name="paid_at"
                            value="{{ old('paid_at', $membership->paid_at ? \Carbon\Carbon::parse($membership->paid_at)->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-default"><i class="fa-solid fa-floppy-disk"></i> Save
                        changes</button>
                </div>
            </form>
        </div>
    </div>
    <div class="modal" id="confirmPaymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="confirmPaymentModalTitle" class="modal-title">Confirm payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="">
                        <input type="hidden" id="csrf_token" value="{{ csrf_token() }}">
                        <p>Select date when payment is received</p>
                        <div class="form-group">
                            <label for="paymentDate">Payment date</label>
                            <input type="date" class="form-control" id="paymentDate" name="paid_at"
                                value="{{ $membership->paid_at ? \Carbon\Carbon::parse($membership->paid_at)->format('Y-m-d') : '' }}">
                        </div>
                        <input type="hidden" id="membershipId" name="membershipId" value="{{ $membership->id }}">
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
        document.addEventListener("DOMContentLoaded", function() {
            const confirmBtn = document.getElementById("confirm-payment-btn");
            if (confirmBtn) {
                confirmBtn.addEventListener("click", function() {
                    var paymentModal = new bootstrap.Modal(document.getElementById("confirmPaymentModal"));
                    paymentModal.show();
                });
            }

            const savePaymentBtn = document.getElementById("savePayment");
            if (savePaymentBtn) {
                savePaymentBtn.addEventListener("click", function() {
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
                            let modal = bootstrap.Modal.getInstance(document.getElementById(
                                "confirmPaymentModal"));
                            modal.hide();
                            setTimeout(() => {
                                location.reload();
                            }, 300);
                        })
                        .catch(error => console.error("Greška:", error));
                });
            }
        });
    </script>
@endsection
