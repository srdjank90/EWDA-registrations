@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <form action="{{ route('backend.registrations.emails.save') }}" method="POST">
            @csrf

            <div class="page-header">
                <div>
                    <div class="page-title">Memberships Emails Settings
                        <span class="count">emails</span>
                    </div>
                    <p class="page-desc">Here you can manage memberships emails</p>
                </div>
                <div>

                </div>
            </div>

            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings"
                        type="button" role="tab" aria-controls="settings" aria-selected="true">Settings</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="membership-confirmation-eng-tab" data-bs-toggle="tab"
                        data-bs-target="#membership-confirmation-eng" type="button" role="tab"
                        aria-controls="membership-confirmation-eng" aria-selected="false">Mem Confirmation
                        (EN)</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="membership-confirmation-sr-tab" data-bs-toggle="tab"
                        data-bs-target="#membership-confirmation-sr" type="button" role="tab"
                        aria-controls="membership-confirmation-sr" aria-selected="false">Mem Confirmation
                        (SR)</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="membership-invoice-en-tab" data-bs-toggle="tab"
                        data-bs-target="#membership-invoice-en" type="button" role="tab"
                        aria-controls="membership-invoice-en" aria-selected="false">Mem Proforma Invoice (EN)</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="membership-invoice-sr-tab" data-bs-toggle="tab"
                        data-bs-target="#membership-invoice-sr" type="button" role="tab"
                        aria-controls="membership-confirmation-sr" aria-selected="false">Mem Proforma Invoice (SR)</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="membership-invoice-paid-en-tab" data-bs-toggle="tab"
                        data-bs-target="#membership-invoice-paid-en" type="button" role="tab"
                        aria-controls="membership-invoice-paid-en" aria-selected="false">Mem Invoice (EN)</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="membership-invoice-paid-sr-tab" data-bs-toggle="tab"
                        data-bs-target="#membership-invoice-paid-sr" type="button" role="tab"
                        aria-controls="membership-invoice-paid-sr" aria-selected="false">Mem Invoice (SR)</button>
                </li>
            </ul>
            <div class="tab-content" id="registrationEmailsTabContent">

                <div class="tab-pane fade show active" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label for="memberships_email_copy">Set email where you want each copy to go</label>
                            <input type="email" class="form-control" id="memberships_email_copy"
                                name="memberships_email_copy" value="{{ $membershipsEmailCopy ?? '' }}">
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="membership-confirmation-eng" role="tabpanel"
                    aria-labelledby="membership-confirmation-eng-tab">
                    <div class="content-box">
                        <div class="row">
                            <div class="col-md-10">
                                <div class="form-group">
                                    <label for="">Membership Confirmation (EN)</label>
                                    <x-tinymce name="email_template_membership_confirmation_en" :value="$membershipsEmails['email_template_membership_confirmation_en'] ?? ''" />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <p>Variables</p>
                                @foreach ($membershipAttributes as $attr)
                                    <code>{{ $attr }}</code><br>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="membership-confirmation-sr" role="tabpanel"
                    aria-labelledby="membership-confirmation-sr-tab">
                    <div class="content-box">
                        <div class="row">
                            <div class="col-md-10">
                                <div class="form-group">
                                    <label for="">Membership Confirmation (RS)</label>
                                    <x-tinymce name="email_template_membership_confirmation_sr" :value="$membershipsEmails['email_template_membership_confirmation_sr'] ?? ''" />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <p>Variables</p>
                                @foreach ($membershipAttributes as $attr)
                                    <code>{{ $attr }}</code><br>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="membership-invoice-en" role="tabpanel"
                    aria-labelledby="membership-invoice-en-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label">Membership Invoice (EN)</label>
                            <x-tinymce name="email_template_membership_invoice_en" :value="$membershipsEmails['email_template_membership_invoice_en'] ?? ''" />
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="membership-invoice-sr" role="tabpanel"
                    aria-labelledby="membership-invoice-sr-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label">Membership Invoice (SR)</label>
                            <x-tinymce name="email_template_membership_invoice_sr" :value="$membershipsEmails['email_template_membership_invoice_sr'] ?? ''" />
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="membership-invoice-paid-en" role="tabpanel"
                    aria-labelledby="membership-invoice-paid-en-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label">Membership Invoice Paid (EN)</label>
                            <x-tinymce name="email_template_membership_invoice_paid_en" :value="$membershipsEmails['email_template_membership_invoice_paid_en'] ?? ''" />
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="membership-invoice-paid-sr" role="tabpanel"
                    aria-labelledby="membership-invoice-paid-sr-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label">Membership Invoice Paid (SR)</label>
                            <x-tinymce name="email_template_membership_invoice_paid_sr" :value="$membershipsEmails['email_template_membership_invoice_paid_sr'] ?? ''" />
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-default"><i class="fa-regular fa-floppy-disk"></i> Save
                Changes</button>
        </form>
    </div>

    <script>
        // Update the URL on tab change
        const tabElements = document.querySelectorAll('button[data-bs-toggle="tab"]');

        tabElements.forEach(tab => {
            tab.addEventListener('shown.bs.tab', function(event) {
                const targetId = event.target.getAttribute('data-bs-target').substring(1);
                const newUrl = `${window.location.pathname}?tab=${targetId}`;
                history.pushState(null, '', newUrl);
            });
        });

        // Activate tab based on URL parameter
        window.addEventListener('load', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const activeTabId = urlParams.get('tab');
            if (activeTabId) {
                const targetTab = document.querySelector(`button[data-bs-target="#${activeTabId}"]`);
                if (targetTab) {
                    new bootstrap.Tab(targetTab).show();
                }
            }
        });
    </script>
@endsection
