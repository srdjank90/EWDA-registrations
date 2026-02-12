<?php

namespace App\Http\Controllers\Backend;

use App\Exports\RegistrationsExport;
use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\Registration;
use App\Models\RegistrationFee;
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

        $registrationFee = null;
        $registrationFeeValue = RegistrationSectionFieldValue::where('name', 'registration_fee_id')->where('registration_id', $id)->first();
        if (isset($registrationFeeValue->value)) {
            $registrationFee = RegistrationFee::findOrFail($registrationFeeValue->value);
        }

        $fieldValues = RegistrationSectionFieldValue::with('baseField')->where('registration_id', $id)->get();

        return view('backend.registrations.edit', compact('registration', 'paymentMethod', 'paymentMethods', 'registrationFee', 'fieldValues'));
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
        $filters = $request->only(['status', 'date_from', 'date_to', 'search']);
        $timestamp = Carbon::now()->format('d_m_Y_His');
        $fileName = "registrations_{$timestamp}.xlsx";
        return Excel::download(new RegistrationsExport($filters), $fileName);
    }

    public function settings()
    {
        $registrationSettings = get_options_by_prefix('registrations_');
        return view('backend.registrations.settings', compact('registrationSettings'));
    }

    public function settingsSave(Request $request)
    {
        $request->except('_token');
        foreach ($request->all() as $key => $value) {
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
