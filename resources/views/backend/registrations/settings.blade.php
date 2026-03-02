@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <form action="{{ route('backend.registrations.settings.save') }}" method="POST">
            @csrf

            <div class="page-header">
                <div>
                    <div class="page-title">Registrations Settings
                        <span class="count">settings</span>
                    </div>
                    <p class="page-desc">Here you can manage registrations</p>
                </div>
                <div>

                </div>
            </div>

            <ul class="nav nav-tabs" id="registrationsSettingsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="main-tab" data-bs-toggle="tab" data-bs-target="#main"
                        type="button" role="tab" aria-controls="main" aria-selected="true"
                        data-tab-info="Configure registration period windows and pagination for backend listing.">
                        <i class="fa-solid fa-sliders me-1"></i>Main
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="email-settings-tab" data-bs-toggle="tab"
                        data-bs-target="#email-settings" type="button" role="tab" aria-controls="email-settings"
                        aria-selected="false"
                        data-tab-info="Set CC email, reminder automation and PDF attachment behavior for outgoing registration emails.">
                        <i class="fa-regular fa-envelope me-1"></i>Email Settings
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="confirmation-proforma-tab" data-bs-toggle="tab"
                        data-bs-target="#confirmation-proforma" type="button" role="tab"
                        aria-controls="confirmation-proforma" aria-selected="false"
                        data-tab-info="Manage confirmation and confirmation-proforma email templates per language.">
                        <i class="fa-regular fa-circle-check me-1"></i>Confirmation Template
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="proforma-tab" data-bs-toggle="tab" data-bs-target="#proforma"
                        type="button" role="tab" aria-controls="proforma" aria-selected="false"
                        data-tab-info="Configure proforma templates for personal and sponsor payment flows, in both languages.">
                        <i class="fa-regular fa-file-lines me-1"></i>Proforma Invoice Template
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="invoice-tab" data-bs-toggle="tab" data-bs-target="#invoice"
                        type="button" role="tab" aria-controls="invoice" aria-selected="false"
                        data-tab-info="Update final invoice email templates (Serbian and English) used after payment processing.">
                        <i class="fa-regular fa-file-lines me-1"></i>Invoice Template
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="reminder-tab" data-bs-toggle="tab" data-bs-target="#reminder"
                        type="button" role="tab" aria-controls="reminder" aria-selected="false"
                        data-tab-info="Customize reminder message templates and keep tone/content consistent with invoice workflow.">
                        <i class="fa-regular fa-bell me-1"></i>Reminder Template
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="registrationsSettingsTabContent">
                <div class="tab-pane fade show active" id="main" role="tabpanel" aria-labelledby="main-tab">
                    <div class="content-box">
                        <div class="row g-3">
                            <div class="col-12 col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Registrations Per Page</label>
                                    <input type="number" min="5" max="100" class="form-control"
                                        name="registrations_per_page"
                                        value="{{ $registrationSettings['registrations_per_page'] }}">
                                    <small class="field-hint">Controls pagination size in backend registrations list.</small>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input" type="checkbox" id="registrations_show_floating_total_card"
                                        name="registrations_show_floating_total_card" value="1"
                                        {{ (int) ($registrationSettings['registrations_show_floating_total_card'] ?? 1) === 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="registrations_show_floating_total_card">
                                        Show fixed total price card on frontend
                                    </label>
                                    <div><small class="field-hint">Displays/hides the floating total price card in bottom-right corner.</small></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-9">
                                <div class="row g-3">
                                    <div class="col-12 col-lg-4">
                                        <div class="period-group">
                                            <label class="form-label period-label">Early</label>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <input type="date" class="form-control" name="registrations_early_start_date"
                                                        value="{{ $registrationSettings['registrations_early_start_date'] ?? '' }}">
                                                    <small class="field-hint">Start</small>
                                                </div>
                                                <div class="col-6">
                                                    <input type="date" class="form-control" name="registrations_early_end_date"
                                                        value="{{ $registrationSettings['registrations_early_end_date'] ?? '' }}">
                                                    <small class="field-hint">End</small>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label mb-0 small">Payment deadline</label>
                                                    <input type="date" class="form-control" name="registrations_early_payment_deadline"
                                                        value="{{ $registrationSettings['registrations_early_payment_deadline'] ?? '2026-05-31' }}">
                                                    <small class="field-hint">Used in templates via <code>[$early-payment-deadline]</code>.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-4">
                                        <div class="period-group">
                                            <label class="form-label period-label">Regular</label>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <input type="date" class="form-control" name="registrations_regular_start_date"
                                                        value="{{ $registrationSettings['registrations_regular_start_date'] ?? '' }}">
                                                    <small class="field-hint">Start</small>
                                                </div>
                                                <div class="col-6">
                                                    <input type="date" class="form-control" name="registrations_regular_end_date"
                                                        value="{{ $registrationSettings['registrations_regular_end_date'] ?? '' }}">
                                                    <small class="field-hint">End</small>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label mb-0 small">Payment deadline</label>
                                                    <input type="date" class="form-control" name="registrations_regular_payment_deadline"
                                                        value="{{ $registrationSettings['registrations_regular_payment_deadline'] ?? '2026-07-31' }}">
                                                    <small class="field-hint">Used in templates via <code>[$regular-payment-deadline]</code>.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-4">
                                        <div class="period-group">
                                            <label class="form-label period-label">Late</label>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <input type="date" class="form-control" name="registrations_late_start_date"
                                                        value="{{ $registrationSettings['registrations_late_start_date'] ?? '' }}">
                                                    <small class="field-hint">Start</small>
                                                </div>
                                                <div class="col-6">
                                                    <input type="date" class="form-control" name="registrations_late_end_date"
                                                        value="{{ $registrationSettings['registrations_late_end_date'] ?? '' }}">
                                                    <small class="field-hint">End</small>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label mb-0 small">Payment deadline</label>
                                                    <input type="date" class="form-control" name="registrations_late_payment_deadline"
                                                        value="{{ $registrationSettings['registrations_late_payment_deadline'] ?? '2026-09-15' }}">
                                                    <small class="field-hint">Used in templates via <code>[$late-payment-deadline]</code>.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="email-settings" role="tabpanel" aria-labelledby="email-settings-tab">
                    <div class="content-box">
                        <div class="row g-3 align-items-start">
                            <div class="col-lg-7">
                                <div class="form-group mb-3">
                                    <label for="email_copy">Set email where you want each copy to go</label>
                                    <input type="email" class="form-control" id="email_copy" name="email_copy"
                                        value="{{ $emailCopy }}">
                                    <small class="field-hint">All registration notification copies will also be sent here.</small>
                                </div>

                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="send_reminder_email"
                                        name="send_reminder_email" value="1"
                                        {{ get_option('send_reminder_email', 0) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="send_reminder_email">
                                        Send reminder email
                                    </label>
                                    <div><small class="field-hint">Enable automated reminder notifications for pending payments.</small></div>
                                </div>

                                <div id="reminder-days-wrapper" class="mt-2"
                                    style="{{ get_option('send_reminder_email', 0) ? '' : 'display: none;' }}">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-sm-6 col-md-5 col-lg-6 col-xl-5">
                                            <label for="reminder_days" class="mb-0">Send reminder after</label>
                                        </div>
                                        <div class="col-sm-6 col-md-4 col-lg-5 col-xl-4">
                                            <select class="form-select" id="reminder_days" name="reminder_days">
                                                @php($selectedReminderDays = (int) get_option('reminder_days', 3))
                                                <option value="3" {{ $selectedReminderDays === 3 ? 'selected' : '' }}>3 days</option>
                                                <option value="5" {{ $selectedReminderDays === 5 ? 'selected' : '' }}>5 days</option>
                                                <option value="10" {{ $selectedReminderDays === 10 ? 'selected' : '' }}>10 days</option>
                                                <option value="15" {{ $selectedReminderDays === 15 ? 'selected' : '' }}>15 days</option>
                                            </select>
                                            <small class="field-hint">Delay before the reminder is sent after registration submission.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="border rounded-4 p-3 h-100">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="attach_pdf_proforma_invoice"
                                            name="attach_pdf_proforma_invoice" value="1"
                                            {{ get_option('attach_pdf_proforma_invoice', 0) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="attach_pdf_proforma_invoice">
                                            Attach PDF for Proforma Invoice
                                        </label>
                                        <div><small class="field-hint">Attach generated Proforma PDF to confirmation emails.</small></div>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="attach_pdf_invoice_template"
                                            name="attach_pdf_invoice_template" value="1"
                                            {{ get_option('attach_pdf_invoice_template', 0) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="attach_pdf_invoice_template">
                                            Attach PDF for Invoice Template
                                        </label>
                                        <div><small class="field-hint">Attach generated Invoice PDF when sending final invoice emails.</small></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="confirmation-proforma" role="tabpanel"
                    aria-labelledby="confirmation-proforma-tab">
                    <div class="content-box">
                        <div class="row g-3">
                            <div class="col-12 col-xl-8">
                        <ul class="nav nav-tabs mb-3" id="confirmationProformaLangTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="confirmation-proforma-sr-tab" data-bs-toggle="tab"
                                    data-bs-target="#confirmation-proforma-sr" type="button" role="tab"
                                    aria-controls="confirmation-proforma-sr" aria-selected="true">Serbian</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="confirmation-proforma-en-tab" data-bs-toggle="tab"
                                    data-bs-target="#confirmation-proforma-en" type="button" role="tab"
                                    aria-controls="confirmation-proforma-en" aria-selected="false">English</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="confirmationProformaLangTabContent">
                            <div class="tab-pane fade show active" id="confirmation-proforma-sr" role="tabpanel"
                                aria-labelledby="confirmation-proforma-sr-tab">
                                <div class="form-group">
                                    <label class="form-label">Confirmation Template (SR)</label>
                                    <small class="field-hint d-block mb-1">Main Serbian confirmation message after successful registration.</small>
                                    <x-tinymce name="bank_invoice_confirmation_rs_html" :value="$registrationEmails['bank_invoice_confirmation_rs_html'] ?? ''" />
                                </div>
                            </div>
                            <div class="tab-pane fade" id="confirmation-proforma-en" role="tabpanel"
                                aria-labelledby="confirmation-proforma-en-tab">
                                <div class="form-group">
                                    <label class="form-label">Confirmation Template (EN)</label>
                                    <small class="field-hint d-block mb-1">Main English confirmation message after successful registration.</small>
                                    <x-tinymce name="bank_invoice_confirmation_html" :value="$registrationEmails['bank_invoice_confirmation_html'] ?? ''" />
                                </div>
                            </div>
                        </div>
                            </div>
                            <div class="col-12 col-xl-4">
                                <div class="variables-panel">
                                    <div class="variables-panel-title">
                                        <i class="fa-solid fa-code me-2"></i>Available Variables
                                    </div>
                                    <div class="variables-panel-subtitle">Use placeholders directly in templates.</div>
                                    <ul class="variables-list">
                                        @foreach ($templateVariables as $variable)
                                            <li>
                                                <div class="variable-row-top">
                                                    <code>{{ $variable['code'] }}</code>
                                                    <button type="button" class="variable-copy-btn"
                                                        data-variable-code="{{ $variable['code'] }}">
                                                        Copy
                                                    </button>
                                                </div>
                                                <span>{{ $variable['label'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="proforma" role="tabpanel" aria-labelledby="proforma-tab">
                    <div class="content-box">
                        <div class="row g-3">
                            <div class="col-12 col-xl-8">
                                <ul class="nav nav-tabs mb-3" id="proformaTypeTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="proforma-personal-tab" data-bs-toggle="tab"
                                            data-bs-target="#proforma-personal" type="button" role="tab"
                                            aria-controls="proforma-personal" aria-selected="true">Personal</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="proforma-sponsor-tab" data-bs-toggle="tab"
                                            data-bs-target="#proforma-sponsor" type="button" role="tab"
                                            aria-controls="proforma-sponsor" aria-selected="false">Sponsor</button>
                                    </li>
                                </ul>

                                <div class="tab-content" id="proformaTypeTabContent">
                                    <div class="tab-pane fade show active" id="proforma-personal" role="tabpanel"
                                        aria-labelledby="proforma-personal-tab">
                                        <ul class="nav nav-tabs mb-3" id="proformaPersonalLangTabs" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="proforma-personal-sr-tab" data-bs-toggle="tab"
                                                    data-bs-target="#proforma-personal-sr" type="button" role="tab"
                                                    aria-controls="proforma-personal-sr" aria-selected="true">Serbian</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="proforma-personal-en-tab" data-bs-toggle="tab"
                                                    data-bs-target="#proforma-personal-en" type="button" role="tab"
                                                    aria-controls="proforma-personal-en" aria-selected="false">English</button>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="proformaPersonalLangTabContent">
                                            <div class="tab-pane fade show active" id="proforma-personal-sr" role="tabpanel"
                                                aria-labelledby="proforma-personal-sr-tab">
                                                <div class="form-group">
                                                    <label class="form-label">Proforma Invoice Personal Template (SR)</label>
                                                    <small class="field-hint d-block mb-1">Serbian Proforma template for individual payer flow.</small>
                                                    <x-tinymce name="bank_invoice_notification_rs_html" :value="$registrationEmails['bank_invoice_notification_rs_html'] ?? ''" />
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="proforma-personal-en" role="tabpanel"
                                                aria-labelledby="proforma-personal-en-tab">
                                                <div class="form-group">
                                                    <label class="form-label">Proforma Invoice Personal Template (EN)</label>
                                                    <small class="field-hint d-block mb-1">English Proforma template for individual payer flow.</small>
                                                    <x-tinymce name="bank_invoice_notification_html" :value="$registrationEmails['bank_invoice_notification_html'] ?? ''" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="proforma-sponsor" role="tabpanel"
                                        aria-labelledby="proforma-sponsor-tab">
                                        <ul class="nav nav-tabs mb-3" id="proformaSponsorLangTabs" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="proforma-sponsor-sr-tab" data-bs-toggle="tab"
                                                    data-bs-target="#proforma-sponsor-sr" type="button" role="tab"
                                                    aria-controls="proforma-sponsor-sr" aria-selected="true">Serbian</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="proforma-sponsor-en-tab" data-bs-toggle="tab"
                                                    data-bs-target="#proforma-sponsor-en" type="button" role="tab"
                                                    aria-controls="proforma-sponsor-en" aria-selected="false">English</button>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="proformaSponsorLangTabContent">
                                            <div class="tab-pane fade show active" id="proforma-sponsor-sr" role="tabpanel"
                                                aria-labelledby="proforma-sponsor-sr-tab">
                                                <div class="form-group">
                                                    <label class="form-label">Proforma Sponsor Invoice Template (SR)</label>
                                                    <small class="field-hint d-block mb-1">Serbian Proforma template for sponsor payment flow.</small>
                                                    <x-tinymce name="bank_invoice_notification_rs_sponsor_html" :value="$registrationEmails['bank_invoice_notification_rs_sponsor_html'] ?? ''" />
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="proforma-sponsor-en" role="tabpanel"
                                                aria-labelledby="proforma-sponsor-en-tab">
                                                <div class="form-group">
                                                    <label class="form-label">Proforma Sponsor Invoice Template (EN)</label>
                                                    <small class="field-hint d-block mb-1">English Proforma template for sponsor payment flow.</small>
                                                    <x-tinymce name="bank_invoice_notification_sponsor_html" :value="$registrationEmails['bank_invoice_notification_sponsor_html'] ?? ''" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-4">
                                <div class="variables-panel">
                                    <div class="variables-panel-title">
                                        <i class="fa-solid fa-code me-2"></i>Available Variables
                                    </div>
                                    <div class="variables-panel-subtitle">Use placeholders directly in templates.</div>
                                    <ul class="variables-list">
                                        @foreach ($templateVariables as $variable)
                                            <li>
                                                <div class="variable-row-top">
                                                    <code>{{ $variable['code'] }}</code>
                                                    <button type="button" class="variable-copy-btn"
                                                        data-variable-code="{{ $variable['code'] }}">
                                                        Copy
                                                    </button>
                                                </div>
                                                <span>{{ $variable['label'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="invoice" role="tabpanel" aria-labelledby="invoice-tab">
                    <div class="content-box">
                        <div class="row g-3">
                            <div class="col-12 col-xl-8">
                        <ul class="nav nav-tabs mb-3" id="invoiceLangTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="invoice-sr-tab" data-bs-toggle="tab"
                                    data-bs-target="#invoice-sr" type="button" role="tab"
                                    aria-controls="invoice-sr" aria-selected="true">Serbian</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="invoice-en-tab" data-bs-toggle="tab"
                                    data-bs-target="#invoice-en" type="button" role="tab"
                                    aria-controls="invoice-en" aria-selected="false">English</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="invoiceLangTabContent">
                            <div class="tab-pane fade show active" id="invoice-sr" role="tabpanel"
                                aria-labelledby="invoice-sr-tab">
                                <div class="form-group">
                                    <label class="form-label">Invoice Template (SR)</label>
                                    <small class="field-hint d-block mb-1">Serbian final invoice email content.</small>
                                    <x-tinymce name="invoice_notification_rs_html" :value="$registrationEmails['invoice_notification_rs_html'] ?? ''" />
                                </div>
                            </div>
                            <div class="tab-pane fade" id="invoice-en" role="tabpanel"
                                aria-labelledby="invoice-en-tab">
                                <div class="form-group">
                                    <label class="form-label">Invoice Template (EN)</label>
                                    <small class="field-hint d-block mb-1">English final invoice email content.</small>
                                    <x-tinymce name="invoice_notification_html" :value="$registrationEmails['invoice_notification_html'] ?? ''" />
                                </div>
                            </div>
                        </div>
                            </div>
                            <div class="col-12 col-xl-4">
                                <div class="variables-panel">
                                    <div class="variables-panel-title">
                                        <i class="fa-solid fa-code me-2"></i>Available Variables
                                    </div>
                                    <div class="variables-panel-subtitle">Use placeholders directly in templates.</div>
                                    <ul class="variables-list">
                                        @foreach ($templateVariables as $variable)
                                            <li>
                                                <div class="variable-row-top">
                                                    <code>{{ $variable['code'] }}</code>
                                                    <button type="button" class="variable-copy-btn"
                                                        data-variable-code="{{ $variable['code'] }}">
                                                        Copy
                                                    </button>
                                                </div>
                                                <span>{{ $variable['label'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="reminder" role="tabpanel" aria-labelledby="reminder-tab">
                    <div class="content-box">
                        <div class="row g-3">
                            <div class="col-12 col-xl-8">
                        <ul class="nav nav-tabs mb-3" id="reminderLangTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="reminder-sr-tab" data-bs-toggle="tab"
                                    data-bs-target="#reminder-sr" type="button" role="tab"
                                    aria-controls="reminder-sr" aria-selected="true">Serbian</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="reminder-en-tab" data-bs-toggle="tab"
                                    data-bs-target="#reminder-en" type="button" role="tab"
                                    aria-controls="reminder-en" aria-selected="false">English</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="reminderLangTabContent">
                            <div class="tab-pane fade show active" id="reminder-sr" role="tabpanel"
                                aria-labelledby="reminder-sr-tab">
                                <div class="form-group">
                                    <label class="form-label">Reminder Template (SR)</label>
                                    <small class="field-hint d-block mb-1">Serbian reminder email for unpaid registrations.</small>
                                    <x-tinymce name="reminder_notification_rs_html" :value="get_option('reminder_notification_rs_html', '')" />
                                </div>
                            </div>
                            <div class="tab-pane fade" id="reminder-en" role="tabpanel"
                                aria-labelledby="reminder-en-tab">
                                <div class="form-group">
                                    <label class="form-label">Reminder Template (EN)</label>
                                    <small class="field-hint d-block mb-1">English reminder email for unpaid registrations.</small>
                                    <x-tinymce name="reminder_notification_html" :value="get_option('reminder_notification_html', '')" />
                                </div>
                            </div>
                        </div>
                            </div>
                            <div class="col-12 col-xl-4">
                                <div class="variables-panel">
                                    <div class="variables-panel-title">
                                        <i class="fa-solid fa-code me-2"></i>Available Variables
                                    </div>
                                    <div class="variables-panel-subtitle">Use placeholders directly in templates.</div>
                                    <ul class="variables-list">
                                        @foreach ($templateVariables as $variable)
                                            <li>
                                                <div class="variable-row-top">
                                                    <code>{{ $variable['code'] }}</code>
                                                    <button type="button" class="variable-copy-btn"
                                                        data-variable-code="{{ $variable['code'] }}">
                                                        Copy
                                                    </button>
                                                </div>
                                                <span>{{ $variable['label'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between settings-bottom-row mt-3">
                <div id="activeTabInfoText" class="active-tab-info-text"></div>
                <button type="submit" class="btn btn-default"><i class="fa-regular fa-floppy-disk"></i> Update
                </button>
            </div>

        </form>
    </div>

    <style>
        .field-hint {
            display: block;
            margin-top: 4px;
            font-size: 12px;
            color: #6f7a8a;
            line-height: 1.3;
        }

        .period-group {
            padding: 10px;
            border: 1px solid #e8ecf3;
            border-radius: 10px;
            background: #fafbfd;
            height: 100%;
        }

        .period-label {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .variables-panel {
            border: 1px solid #e5eaf2;
            border-radius: 12px;
            background: #f8fafd;
            padding: 12px 14px;
            position: sticky;
            top: 12px;
            max-height: 78vh;
            display: flex;
            flex-direction: column;
        }

        .variables-panel-title {
            font-weight: 700;
            margin-bottom: 4px;
            font-size: 14px;
        }

        .variables-panel-subtitle {
            color: #6f7a8a;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .variables-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 6px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .variables-list li {
            padding: 6px 8px;
            border: 1px solid #e5eaf2;
            border-radius: 8px;
            background: #fff;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .variable-row-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .variables-list li code {
            font-size: 12px;
        }

        .variable-copy-btn {
            border: 1px solid #d6deea;
            background: #f4f7fc;
            color: #334155;
            font-size: 11px;
            line-height: 1;
            border-radius: 6px;
            padding: 4px 8px;
            cursor: pointer;
        }

        .variable-copy-btn:hover {
            background: #e9eff8;
        }

        .variable-copy-btn.copied {
            background: #e8f8ef;
            border-color: #b8e5c9;
            color: #166534;
        }

        .variables-list li span {
            color: #6f7a8a;
            font-size: 12px;
            line-height: 1.25;
        }

        .active-tab-info-text {
            font-size: 13px;
            color: #5f6b7a;
            line-height: 1.35;
            background: #f4f8ff;
            border: 1px solid #dbe7fb;
            border-radius: 10px;
            padding: 8px 10px;
        }
    </style>

    <script>
        const tabElements = document.querySelectorAll('button[data-bs-toggle="tab"]');
        const activeTabInfoText = document.getElementById('activeTabInfoText');

        const updateActiveTabInfo = (targetId = null) => {
            const topLevelTabIds = ['main', 'email-settings', 'confirmation-proforma', 'proforma', 'invoice', 'reminder'];
            let activeButton = null;

            if (targetId && topLevelTabIds.includes(targetId)) {
                activeButton = document.querySelector(`button[data-bs-target="#${targetId}"]`);
            } else {
                activeButton = document.querySelector('#registrationsSettingsTabs .nav-link.active');
            }

            if (!activeTabInfoText) {
                return;
            }

            activeTabInfoText.textContent = activeButton?.dataset?.tabInfo || '';
        };

        tabElements.forEach(tab => {
            tab.addEventListener('shown.bs.tab', function(event) {
                const targetId = event.target.getAttribute('data-bs-target').substring(1);
                const topLevelTabIds = ['main', 'email-settings', 'confirmation-proforma', 'proforma',
                    'invoice', 'reminder'
                ];
                if (topLevelTabIds.includes(targetId)) {
                    const newUrl = `${window.location.pathname}?tab=${targetId}`;
                    history.pushState(null, '', newUrl);
                    updateActiveTabInfo(targetId);
                }
            });
        });

        window.addEventListener('load', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const activeTabId = urlParams.get('tab');
            if (activeTabId) {
                const targetTab = document.querySelector(`button[data-bs-target="#${activeTabId}"]`);
                if (targetTab) {
                    new bootstrap.Tab(targetTab).show();
                }
            }

            updateActiveTabInfo(activeTabId);
        });

        const sendReminderEmailCheckbox = document.getElementById('send_reminder_email');
        const reminderDaysWrapper = document.getElementById('reminder-days-wrapper');

        if (sendReminderEmailCheckbox && reminderDaysWrapper) {
            const toggleReminderDays = () => {
                reminderDaysWrapper.style.display = sendReminderEmailCheckbox.checked ? '' : 'none';
            };

            sendReminderEmailCheckbox.addEventListener('change', toggleReminderDays);
            toggleReminderDays();
        }

        const copyVariableToClipboard = async (value) => {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(value);
                return true;
            }

            const input = document.createElement('textarea');
            input.value = value;
            input.style.position = 'fixed';
            input.style.left = '-9999px';
            document.body.appendChild(input);
            input.focus();
            input.select();
            const copied = document.execCommand('copy');
            document.body.removeChild(input);
            return copied;
        };

        document.querySelectorAll('.variable-copy-btn').forEach((button) => {
            button.addEventListener('click', async () => {
                const code = button.dataset.variableCode || '';
                if (!code) {
                    return;
                }

                try {
                    const copied = await copyVariableToClipboard(code);
                    if (!copied) {
                        return;
                    }

                    const originalText = button.textContent;
                    button.textContent = 'Copied';
                    button.classList.add('copied');

                    setTimeout(() => {
                        button.textContent = originalText;
                        button.classList.remove('copied');
                    }, 1200);
                } catch (error) {
                    console.error('Copy failed', error);
                }
            });
        });

        updateActiveTabInfo();
    </script>
@endsection
