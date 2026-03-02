@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <div class="page-header">
            <div class="d-flex align-items-center gap-1">
                <a href="javascript:void(0)" class="btn btn-default btn-icon back-circle-btn history-back-btn"
                    data-fallback="{{ route('backend.modules.index') }}" aria-label="Back">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div class="page-header-content">
                    <div class="page-title">Membership Module <span class="count">settings</span></div>
                    <p class="page-desc">Configure module settings and email templates.</p>
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs mb-3" id="membershipModuleTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="module-settings-tab" data-bs-toggle="tab"
                    data-bs-target="#module-settings" type="button" role="tab" aria-controls="module-settings"
                    aria-selected="true">Settings</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="module-email-settings-tab" data-bs-toggle="tab"
                    data-bs-target="#module-email-settings" type="button" role="tab"
                    aria-controls="module-email-settings" aria-selected="false">Email Settings</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="module-confirmation-template-tab" data-bs-toggle="tab"
                    data-bs-target="#module-confirmation-template" type="button" role="tab"
                    aria-controls="module-confirmation-template" aria-selected="false">Confirmation Template</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="module-proforma-template-tab" data-bs-toggle="tab"
                    data-bs-target="#module-proforma-template" type="button" role="tab"
                    aria-controls="module-proforma-template" aria-selected="false">Proforma Invoice Template</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="module-invoice-template-tab" data-bs-toggle="tab"
                    data-bs-target="#module-invoice-template" type="button" role="tab"
                    aria-controls="module-invoice-template" aria-selected="false">Invoice Template</button>
            </li>
        </ul>

        <div class="tab-content" id="membershipModuleTabContent">
                <div class="tab-pane fade show active" id="module-settings" role="tabpanel"
                    aria-labelledby="module-settings-tab">
                    <div class="content-box">
                        <form action="{{ route('module.membership.settings.main.save') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Memberships Per Page</label>
                                        <input type="number" min="3" max="100" class="form-control"
                                            name="memberships_per_page"
                                            value="{{ $membershipsSettings['memberships_per_page'] ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-regular fa-floppy-disk"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="module-email-settings" role="tabpanel"
                    aria-labelledby="module-email-settings-tab">
                    <div class="content-box">
                        <form action="{{ route('module.membership.settings.emails.save') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="memberships_email_copy">Set email where you want each copy to go</label>
                                <input type="email" class="form-control" id="memberships_email_copy"
                                    name="memberships_email_copy" value="{{ $membershipsEmailCopy ?? '' }}">
                            </div>
                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-regular fa-floppy-disk"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="module-confirmation-template" role="tabpanel"
                    aria-labelledby="module-confirmation-template-tab">
                    <div class="content-box">
                        <form action="{{ route('module.membership.settings.emails.save') }}" method="POST">
                            @csrf
                            <ul class="nav nav-tabs mb-3" id="confirmationLangTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="confirmation-sr-tab" data-bs-toggle="tab"
                                    data-bs-target="#confirmation-sr" type="button" role="tab"
                                    aria-controls="confirmation-sr" aria-selected="true">Serbian</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="confirmation-en-tab" data-bs-toggle="tab"
                                    data-bs-target="#confirmation-en" type="button" role="tab"
                                    aria-controls="confirmation-en" aria-selected="false">English</button>
                            </li>
                        </ul>
                            <div class="tab-content" id="confirmationLangTabContent">
                            <div class="tab-pane fade show active" id="confirmation-sr" role="tabpanel"
                                aria-labelledby="confirmation-sr-tab">
                                <div class="form-group">
                                    <label class="form-label">Membership Confirmation (SR)</label>
                                    <x-tinymce name="email_template_membership_confirmation_sr" :value="$membershipsEmails['email_template_membership_confirmation_sr'] ?? ''" />
                                </div>
                            </div>
                            <div class="tab-pane fade" id="confirmation-en" role="tabpanel"
                                aria-labelledby="confirmation-en-tab">
                                <div class="form-group">
                                    <label class="form-label">Membership Confirmation (EN)</label>
                                    <x-tinymce name="email_template_membership_confirmation_en" :value="$membershipsEmails['email_template_membership_confirmation_en'] ?? ''" />
                                </div>
                            </div>
                            </div>
                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-regular fa-floppy-disk"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="module-proforma-template" role="tabpanel"
                    aria-labelledby="module-proforma-template-tab">
                    <div class="content-box">
                        <form action="{{ route('module.membership.settings.emails.save') }}" method="POST">
                            @csrf
                            <ul class="nav nav-tabs mb-3" id="proformaLangTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="proforma-sr-tab" data-bs-toggle="tab"
                                    data-bs-target="#proforma-sr" type="button" role="tab" aria-controls="proforma-sr"
                                    aria-selected="true">Serbian</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="proforma-en-tab" data-bs-toggle="tab"
                                    data-bs-target="#proforma-en" type="button" role="tab" aria-controls="proforma-en"
                                    aria-selected="false">English</button>
                            </li>
                        </ul>
                            <div class="tab-content" id="proformaLangTabContent">
                            <div class="tab-pane fade show active" id="proforma-sr" role="tabpanel"
                                aria-labelledby="proforma-sr-tab">
                                <div class="form-group">
                                    <label class="form-label">Membership Proforma Invoice (SR)</label>
                                    <x-tinymce name="email_template_membership_invoice_sr" :value="$membershipsEmails['email_template_membership_invoice_sr'] ?? ''" />
                                </div>
                            </div>
                            <div class="tab-pane fade" id="proforma-en" role="tabpanel"
                                aria-labelledby="proforma-en-tab">
                                <div class="form-group">
                                    <label class="form-label">Membership Proforma Invoice (EN)</label>
                                    <x-tinymce name="email_template_membership_invoice_en" :value="$membershipsEmails['email_template_membership_invoice_en'] ?? ''" />
                                </div>
                            </div>
                            </div>
                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-regular fa-floppy-disk"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="module-invoice-template" role="tabpanel"
                    aria-labelledby="module-invoice-template-tab">
                    <div class="content-box">
                        <form action="{{ route('module.membership.settings.emails.save') }}" method="POST">
                            @csrf
                            <ul class="nav nav-tabs mb-3" id="invoiceLangTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="invoice-sr-tab" data-bs-toggle="tab"
                                    data-bs-target="#invoice-sr" type="button" role="tab" aria-controls="invoice-sr"
                                    aria-selected="true">Serbian</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="invoice-en-tab" data-bs-toggle="tab"
                                    data-bs-target="#invoice-en" type="button" role="tab" aria-controls="invoice-en"
                                    aria-selected="false">English</button>
                            </li>
                        </ul>
                            <div class="tab-content" id="invoiceLangTabContent">
                            <div class="tab-pane fade show active" id="invoice-sr" role="tabpanel"
                                aria-labelledby="invoice-sr-tab">
                                <div class="form-group">
                                    <label class="form-label">Membership Invoice Paid (SR)</label>
                                    <x-tinymce name="email_template_membership_invoice_paid_sr" :value="$membershipsEmails['email_template_membership_invoice_paid_sr'] ?? ''" />
                                </div>
                            </div>
                            <div class="tab-pane fade" id="invoice-en" role="tabpanel"
                                aria-labelledby="invoice-en-tab">
                                <div class="form-group">
                                    <label class="form-label">Membership Invoice Paid (EN)</label>
                                    <x-tinymce name="email_template_membership_invoice_paid_en" :value="$membershipsEmails['email_template_membership_invoice_paid_en'] ?? ''" />
                                </div>
                            </div>
                            </div>
                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-regular fa-floppy-disk"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const requestedTab = urlParams.get('tab');

            const tabMap = {
                main: 'module-settings-tab',
                settings: 'module-settings-tab',
                emails: 'module-email-settings-tab',
                confirmation: 'module-confirmation-template-tab',
                proforma: 'module-proforma-template-tab',
                invoice: 'module-invoice-template-tab'
            };

            const targetTabId = tabMap[requestedTab] || 'module-settings-tab';
            const targetTab = document.getElementById(targetTabId);
            if (targetTab) {
                new bootstrap.Tab(targetTab).show();
            }
        });
    </script>
@endsection
