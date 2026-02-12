@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <form action="{{ route('backend.registrations.emails.save') }}" method="POST">
            @csrf

            <div class="page-header">
                <div>
                    <div class="page-title">Registration Emails Settings
                        <span class="count">emails</span>
                    </div>
                    <p class="page-desc">Here you can manage registration emails</p>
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
                    <button class="nav-link" id="bank-invoice-eng-tab" data-bs-toggle="tab"
                        data-bs-target="#bank-invoice-eng" type="button" role="tab" aria-controls="bank-invoice-eng"
                        aria-selected="false">Proforma Invoice</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="bank-invoice-srb-tab" data-bs-toggle="tab"
                        data-bs-target="#bank-invoice-srb" type="button" role="tab" aria-controls="bank-invoice-srb"
                        aria-selected="false">Predračun</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="bank-invoice-sponsor-eng-tab" data-bs-toggle="tab"
                        data-bs-target="#bank-invoice-sponsor-eng" type="button" role="tab"
                        aria-controls="bank-invoice-sponsor-eng" aria-selected="false">Proforma Invoice Sponsor</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="bank-invoice-sponsor-srb-tab" data-bs-toggle="tab"
                        data-bs-target="#bank-invoice-sponsor-srb" type="button" role="tab"
                        aria-controls="bank-invoice-srb" aria-selected="false">Predračun Sponzor</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="invoice-eng-tab" data-bs-toggle="tab"
                        data-bs-target="#invoice-eng" type="button" role="tab"
                        aria-controls="invoice-eng" aria-selected="false">Invoice</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="invoice-srb-tab" data-bs-toggle="tab"
                        data-bs-target="#invoice-srb" type="button" role="tab"
                        aria-controls="invoice-srb" aria-selected="false">Račun</button>
                </li>
            </ul>
            <div class="tab-content" id="registrationEmailsTabContent">

                <div class="tab-pane fade show active" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label for="email_copy">Set email where you want each copy to go</label>
                            <input type="email" class="form-control" id="email_copy" name="email_copy"
                                value="{{ $emailCopy }}">
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="bank-invoice-eng" role="tabpanel" aria-labelledby="bank-invoice-eng-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label for="">Email Template for Bank Invoice (EN)</label>
                            <x-tinymce name="bank_invoice_notification_html" :value="$registrationEmails['bank_invoice_notification_html']" />
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="bank-invoice-srb" role="tabpanel" aria-labelledby="bank-invoice-srb-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label">Email Template for Bank Invoce (SR)</label>
                            <x-tinymce name="bank_invoice_notification_rs_html" :value="$registrationEmails['bank_invoice_notification_rs_html']" />
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="bank-invoice-sponsor-eng" role="tabpanel"
                    aria-labelledby="bank-invoice-sponsor-eng-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label">Email Template for Bank Invoice for Sponsor (EN)</label>
                            <x-tinymce name="bank_invoice_notification_sponsor_html" :value="$registrationEmails['bank_invoice_notification_sponsor_html']" />
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="bank-invoice-sponsor-srb" role="tabpanel"
                    aria-labelledby="bank-invoice-sponsor-srb-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label">Email Template for Bank Invoice for Sponsor (SR)</label>
                            <x-tinymce name="bank_invoice_notification_rs_sponsor_html" :value="$registrationEmails['bank_invoice_notification_rs_sponsor_html']" />
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="invoice-eng" role="tabpanel"
                    aria-labelledby="invoice-eng-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label">Email Template for Invoice</label>
                            <x-tinymce name="invoice_notification_html" :value="$registrationEmails['invoice_notification_html']??''" />
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="invoice-srb" role="tabpanel"
                    aria-labelledby="invoice-srb-tab">
                    <div class="content-box">
                        <div class="form-group">
                            <label class="form-label">Email templejt za račun</label>
                            <x-tinymce name="invoice_notification_rs_html" :value="$registrationEmails['invoice_notification_rs_html'] ?? ''" />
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
