<?php

namespace App\Http\Controllers\Backend;

use App\Exports\RegistrationsExport;
use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\Registration;
use App\Models\RegistrationFee;
use App\Models\RegistrationSection;
use App\Models\RegistrationSectionField;
use App\Models\RegistrationSectionFieldValue;
use App\Notifications\Registration\BankRegistrationInvoiceNotification;
use App\Notifications\Registration\RegistrationInvoiceNotification;
use App\Notifications\Registration\StudentCardUploadLinkNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = get_option('registrations_per_page', 10);
        $query = Registration::query();

        // Status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Date range
        if ($request->has('date_from') && $request->has('date_to') && !empty($request->date_from) && !empty($request->date_to)) {
            $query->whereBetween('created_at', [$request->date_from . ' 00:00:00', $request->date_to . ' 23:59:59']);
        }
        if ($request->filled('date_from') && !$request->filled('date_to')) {
            $query->where('created_at', '>=', $request->date_from . ' 00:00:00');
        }
        if (!$request->filled('date_from') && $request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to . ' 23:59:59');
        }

        // Payment date range
        if ($request->filled('paid_from') && $request->filled('paid_to')) {
            $query->whereBetween('paid_at', [$request->paid_from . ' 00:00:00', $request->paid_to . ' 23:59:59']);
        }
        if ($request->filled('paid_from') && !$request->filled('paid_to')) {
            $query->where('paid_at', '>=', $request->paid_from . ' 00:00:00');
        }
        if (!$request->filled('paid_from') && $request->filled('paid_to')) {
            $query->where('paid_at', '<=', $request->paid_to . ' 23:59:59');
        }

        // Search: Include dynamic fields in search
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;

            $query->where(function ($query) use ($searchTerm) {
                // Search in the 'registrations' table fields (e.g., key)
                $query->orWhere('key', 'like', '%' . $searchTerm . '%');

                // Search in the related 'RegistrationSectionFieldValue' table
                $query->orWhereHas('fields', function ($subQuery) use ($searchTerm) {
                    $subQuery->where('value', 'like', '%' . $searchTerm . '%');
                });
            });
        }

        $query->orderBy('created_at', 'desc');

        $registrations = $query->paginate($perPage)->appends($request->all());

        $registrations->getCollection()->transform(function ($registration) {
            // Fetch dynamic attributes for each registration
            $dynamicAttributes = $registration->getDynamicAttributes();
            // Append dynamic attributes to the registration instance
            foreach ($dynamicAttributes as $key => $value) {
                $registration->{$key} = $value;
            }
            return $registration;
        });

        return view('backend.registrations.index', compact('registrations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $registration = Registration::with(['fields'])->findOrFail($id);
        $paymentMethod = PaymentMethod::find($registration->payment_method_id);
        $paymentMethods = PaymentMethod::all();
        $sections = RegistrationSection::with(['fields' => function ($query) {
            $query->orderBy('position', 'asc');
        }])->orderBy('position', 'asc')->get();

        $registrationFee = null;
        $registrationFeeValue = RegistrationSectionFieldValue::where('name', 'registration_fee_id')->where('registration_id', $id)->first();
        if (isset($registrationFeeValue->value)) {
            $registrationFee = RegistrationFee::findOrFail($registrationFeeValue->value);
        }

        $fieldValues = RegistrationSectionFieldValue::with('baseField')->where('registration_id', $id)->get();

        return view('backend.registrations.edit', compact('registration', 'paymentMethod', 'paymentMethods', 'registrationFee', 'fieldValues', 'sections'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $registration = Registration::findOrFail($id);

        $data = $request->validate([
            'status' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'payment_text' => 'nullable|string',
            'payment_method_id' => 'nullable|integer',
            'paid_at' => 'nullable|date',
            'fields' => 'array',
            'fields.*' => 'nullable|string',
            'fields_multi' => 'array',
            'fields_multi.*' => 'array',
        ]);

        $paymentMethod = null;
        if (!empty($data['payment_method_id'])) {
            $paymentMethod = PaymentMethod::find($data['payment_method_id']);
        }

        $registration->status = $data['status'];
        $registration->price = $data['price'];
        $registration->payment_text = $data['payment_text'] ?? '';
        $registration->payment_method_id = $paymentMethod ? $paymentMethod->id : null;
        $registration->payment_method_type = $paymentMethod ? $paymentMethod->type : 'free';
        $registration->paid_at = $data['paid_at'] ?? null;
        $registration->save();

        $fields = $request->input('fields', []);
        $fieldsMulti = $request->input('fields_multi', []);
        $fieldValues = RegistrationSectionFieldValue::with('baseField')->where('registration_id', $id)->get();

        foreach ($fieldValues as $fieldValue) {
            $inputType = $fieldValue->baseField ? $fieldValue->baseField->input_type : null;

            if ($inputType === 'checkbox-multi') {
                $values = $fieldsMulti[$fieldValue->id] ?? [];
                $fieldValue->value = $values ? implode(',', $values) : '';
                $fieldValue->save();
                continue;
            }

            if ($inputType === 'checkbox') {
                $fieldValue->value = $fields[$fieldValue->id] ?? '';
                $fieldValue->save();
                continue;
            }

            if (array_key_exists($fieldValue->id, $fields)) {
                $fieldValue->value = $fields[$fieldValue->id] ?? '';
                $fieldValue->save();
            }
        }

        return redirect()->back()->with('success', 'Registration updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $registration = Registration::where('id', $id)->first();
        RegistrationSectionFieldValue::where('registration_id', $registration->id)->delete();
        $registration->delete();
        return redirect()->back()->with(['success' => 'Registration successfully deleted!']);
    }

    public function export(Request $request)
    {
        $filters = $request->only(['status', 'date_from', 'date_to', 'paid_from', 'paid_to', 'search']);
        $timestamp = Carbon::now()->format('d_m_Y_His');
        $fileName = "registrations_{$timestamp}.xlsx";
        return Excel::download(new RegistrationsExport($filters), $fileName);
    }

    public function settings()
    {
        $defaultDeadlines = [
            'registrations_early_payment_deadline' => '2026-05-31',
            'registrations_regular_payment_deadline' => '2026-07-31',
            'registrations_late_payment_deadline' => '2026-09-15',
            'registrations_show_floating_total_card' => '1',
        ];

        foreach ($defaultDeadlines as $key => $value) {
            if (get_option($key) === null) {
                update_option($key, $value);
            }
        }

        $registrationSettings = get_options_by_prefix('registrations_');
        $registrationEmails = get_options_by_prefix('bank_invoice', 'invoice');
        $emailCopy = get_option('email_copy');

        $baseTemplateVariables = [
            ['code' => '[$first_name]', 'label' => 'Registrant first name'],
            ['code' => '[$last_name]', 'label' => 'Registrant last name'],
            ['code' => '[$title]', 'label' => 'Registrant title'],
            ['code' => '[$institution]', 'label' => 'Institution / company'],
            ['code' => '[$country]', 'label' => 'Country'],
            ['code' => '[$city]', 'label' => 'City'],
            ['code' => '[$postal_code]', 'label' => 'Postal code'],
            ['code' => '[$address]', 'label' => 'Address'],
            ['code' => '[$r-key]', 'label' => 'Registration key'],
            ['code' => '[$r-price]', 'label' => 'Total price (EUR)'],
            ['code' => '[$r-price_vat]', 'label' => 'Total price with VAT breakdown (EUR)'],
            ['code' => '[$r-price_rsd]', 'label' => 'Total price (RSD)'],
            ['code' => '[$r-price_rsd_vat]', 'label' => 'Total price with VAT breakdown (RSD)'],
            ['code' => '[$r-formatted_price]', 'label' => 'Formatted total price (EUR)'],
            ['code' => '[$r-formatted_price_rsd]', 'label' => 'Formatted total price (RSD)'],
            ['code' => '[$r-payment_text]', 'label' => 'Selected fee/activities text'],
            ['code' => '[$early-payment-deadline]', 'label' => 'Rok za uplatu rane kotizacije'],
            ['code' => '[$regular-payment-deadline]', 'label' => 'Rok za uplatu regularne kotizacije'],
            ['code' => '[$late-payment-deadline]', 'label' => 'Rok za uplatu kasne kotizacije'],
            ['code' => '[$payment-deadline]', 'label' => 'Automatski rok uplate za aktivni period (Early/Regular/Late) - SR (legacy)'],
            ['code' => '[$payment-deadline-sr]', 'label' => 'Automatski rok uplate za aktivni period (SR format: 31.05.2026.)'],
            ['code' => '[$payment-deadline-en]', 'label' => 'Automatic payment deadline for active period (EN format: May 31, 2026)'],
        ];

        $dynamicTemplateVariables = RegistrationSection::query()
            ->with(['fields' => function ($query) {
                $query->where('active', true)
                    ->where('display_registration_view', true)
                    ->orderBy('position', 'asc');
            }])
            ->orderBy('position', 'asc')
            ->get()
            ->flatMap(function (RegistrationSection $section) {
                return $section->fields->map(function (RegistrationSectionField $field) {
                    $label = trim((string) ($field->label ?: $field->name));
                    if (str_contains($label, '|')) {
                        $parts = array_values(array_filter(array_map('trim', explode('|', $label))));
                        $label = $parts[0] ?? $label;
                    }

                    return [
                        'code' => '[$' . $field->name . ']',
                        'label' => $label !== '' ? $label : $field->name,
                    ];
                });
            })
            ->values()
            ->all();

        // Keep form section order (Participant information first, then other sections by position).
        // Append system variables after section fields if they are not already present.
        $templateVariables = collect($dynamicTemplateVariables)
            ->concat($baseTemplateVariables)
            ->unique('code')
            ->values()
            ->all();

        return view('backend.registrations.settings', compact(
            'registrationSettings',
            'registrationEmails',
            'emailCopy',
            'templateVariables'
        ));
    }

    public function settingsSave(Request $request)
    {
        $data = $request->except('_token');
        $request->validate([
            'registrations_per_page' => 'nullable|integer|min:5|max:100',
            'registrations_early_start_date' => 'nullable|date',
            'registrations_early_end_date' => 'nullable|date',
            'registrations_regular_start_date' => 'nullable|date',
            'registrations_regular_end_date' => 'nullable|date',
            'registrations_late_start_date' => 'nullable|date',
            'registrations_late_end_date' => 'nullable|date',
            'registrations_early_payment_deadline' => 'nullable|date',
            'registrations_regular_payment_deadline' => 'nullable|date',
            'registrations_late_payment_deadline' => 'nullable|date',
        ]);
        $data['attach_pdf_proforma_invoice'] = $request->has('attach_pdf_proforma_invoice') ? 1 : 0;
        $data['attach_pdf_invoice_template'] = $request->has('attach_pdf_invoice_template') ? 1 : 0;
        $data['send_reminder_email'] = $request->has('send_reminder_email') ? 1 : 0;
        $data['registrations_show_floating_total_card'] = $request->has('registrations_show_floating_total_card') ? 1 : 0;

        $allowedReminderDays = [3, 5, 10, 15];
        $selectedReminderDays = (int) $request->input('reminder_days', 3);
        $data['reminder_days'] = in_array($selectedReminderDays, $allowedReminderDays, true) ? $selectedReminderDays : 3;

        $eventDateOption = get_option('event_date');
        $eventDate = $eventDateOption ? Carbon::parse($eventDateOption)->startOfDay() : null;
        $earlyStart = $request->filled('registrations_early_start_date') ? Carbon::parse($request->input('registrations_early_start_date'))->startOfDay() : null;
        $earlyEnd = $request->filled('registrations_early_end_date') ? Carbon::parse($request->input('registrations_early_end_date'))->startOfDay() : null;
        $regularStart = $request->filled('registrations_regular_start_date') ? Carbon::parse($request->input('registrations_regular_start_date'))->startOfDay() : null;
        $regularEnd = $request->filled('registrations_regular_end_date') ? Carbon::parse($request->input('registrations_regular_end_date'))->startOfDay() : null;
        $lateStart = $request->filled('registrations_late_start_date') ? Carbon::parse($request->input('registrations_late_start_date'))->startOfDay() : null;
        $lateEnd = $request->filled('registrations_late_end_date') ? Carbon::parse($request->input('registrations_late_end_date'))->startOfDay() : ($eventDate ?? null);

        if ($earlyStart && $earlyEnd && $earlyStart->gt($earlyEnd)) {
            return redirect()->back()->withInput()->with('error', 'Early start date must be before or equal to early end date.');
        }
        if ($regularStart && $regularEnd && $regularStart->gt($regularEnd)) {
            return redirect()->back()->withInput()->with('error', 'Regular start date must be before or equal to regular end date.');
        }
        if ($lateStart && $lateEnd && $lateStart->gt($lateEnd)) {
            return redirect()->back()->withInput()->with('error', 'Late start date must be before or equal to late end date.');
        }
        if ($earlyEnd && $regularStart && $earlyEnd->gt($regularStart)) {
            return redirect()->back()->withInput()->with('error', 'Early period must end before regular period starts.');
        }
        if ($regularEnd && $lateStart && $regularEnd->gt($lateStart)) {
            return redirect()->back()->withInput()->with('error', 'Regular period must end before late period starts.');
        }
        if ($eventDate && $lateEnd && $lateEnd->gt($eventDate)) {
            return redirect()->back()->withInput()->with('error', 'Late end date cannot be after Event Date.');
        }

        foreach ($data as $key => $value) {
            update_option($key, $value);
        }
        return redirect()->back()->with('success', 'Changes saved successfully.');
    }

    public function prepareRegistrationInvoiceEmail($registrationId)
    {
        $registration = Registration::findOrFail($registrationId);
        return view('backend.registrations.invoice.index', compact('registration'));
    }

    public function sendRegistrationInvoiceEmail(Request $request, $regId)
    {
        $registration = Registration::findOrFail($regId);
        $paymentDate = Carbon::parse($request->payment_date);
        $registration->paid_at = $paymentDate;
        $registration->status = 'Completed';
        $registration->save();
        
        $emailField = RegistrationSectionFieldValue::where('registration_id', $registration->id)->where('name', 'email')->first();
        
        $emails = [$emailField->value, get_option('email_copy', 'srdjank90@gmail.com')];
        
        #$emails = ['srdjank90@gmail.com', 'srdjan@hejdev.com'];
        
        Notification::route('mail', $emails)->notify(new RegistrationInvoiceNotification($regId));
        return redirect()->back()->with('success', 'Invoice email sent successfully.');
    }

    public function sendRegistrationInstructionsEmail($regId)
    {
        $registration = Registration::findOrFail($regId);
        $email = getFieldValue('email', $registration->id);
        $sponsorEmail = getFieldValue('sponsor_email', $registration->id);

        $emails = [$email, get_option('email_copy', 'srdjank90@gmail.com')];
        if ($sponsorEmail != '') {
            $emails = [$email, $sponsorEmail, get_option('email_copy', 'srdjank90@gmail.com')];
        }
        $emails = array_values(array_filter($emails));

        Notification::route('mail', $emails)->notify(new BankRegistrationInvoiceNotification($registration->id));

        return redirect()->back()->with('success', 'Instructions email sent successfully.');
    }

    public function sendStudentCardUploadEmail($regId)
    {
        $registration = Registration::findOrFail($regId);
        $email = getFieldValue('email', $registration->id);

        if (!$email) {
            return redirect()->back()->with('error', 'Registrant email not found.');
        }

        $registration->student_card_upload_token = Str::random(40);
        $registration->save();

        $emails = [$email, get_option('email_copy', 'srdjank90@gmail.com')];
        $emails = array_values(array_filter($emails));

        Notification::route('mail', $emails)->notify(new StudentCardUploadLinkNotification($registration->id));

        return redirect()->back()->with('success', 'Student card upload email sent successfully.');
    }
}
