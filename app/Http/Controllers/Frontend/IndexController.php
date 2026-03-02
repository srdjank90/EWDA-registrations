<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\PaymentMethod;
use App\Models\Registration;
use App\Models\RegistrationFee;
use App\Models\RegistrationSection;
use App\Models\RegistrationSectionField;
use App\Models\RegistrationSectionFieldValue;
use App\Modules\PaytenCardPayment\PaytenCardPaymentService;
use App\Notifications\Membership\BankMembershipInvoiceNotification;
use App\Notifications\Membership\BankMembershipNotification;
use App\Notifications\Registration\BankRegistrationInvoiceNotification;
use App\Notifications\Registration\BankRegistrationNotification;
use App\Notifications\Registration\FreeRegistrationNotification;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class IndexController extends FrontendController
{
    public function index()
    {
        $sections = RegistrationSection::with(['fields' => function ($query) {
            $query->where('for_fees', false)
                ->where('active', true)
                ->where('display_registration_view', true);
        }])->orderBy('position', 'asc')->get();
        $registrationFees = RegistrationFee::all();
        return view('frontend.index', compact(['sections', 'registrationFees']));
    }

    public function membership()
    {
        return view('membership::frontend.membership');
    }

    public function membershipReview($key)
    {
        $membership = Membership::where('key', $key)->first();
        return view('membership::frontend.membership.review', compact('membership'));
    }

    public function membershipSubmit(Request $request)
    {
        $data = $request->except('_token');

        $lastId = DB::table('memberships')->latest('id')->value('id');
        $mKey = get_option('registration_key_prefix', 'SK') . 'M-' . str_pad(($lastId + 1), 6, '0', STR_PAD_LEFT);

        $membership = Membership::create([
            'key' => $mKey,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'institution' => $data['institution'],
            'pib' => $data['pib'],
            'register_number' => $data['register_number'],
            'address' => $data['address'],
            'city' => $data['city'],
            'country' => $data['country'],
            'postal_code' => $data['postal_code'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'status' => 'Submitted',
            'payment_method' => $data['payment_method'],
            'price' => $data['price'],
        ]);

        return redirect()->route('membership.review', $mKey);
    }

    /**
     * Cancel Membership
     * When user is on review screen he has an option to cancel membership
     * Membership then will be removed from Database
     */
    public function cancelMembership($key)
    {
        $membership = Membership::where('key', $key)->first();
        $membership->delete();
        return redirect()->route('membership.index');
    }

    /**
     * Confirm Membership
     * When user is on review screen he has an option to confirm membership
     */
    public function confirmMembership($key)
    {
        $membership = Membership::where('key', $key)->first();
        $membership->status = 'Pending';
        // Send notification for registration
        $membership->save();
        $emails = [$membership->email, get_option('email_copy', 'srdjank90@gmail.com')];

        Notification::route('mail', $emails)->notify(new BankMembershipNotification($membership->id));
        // Send notification with Invoice instructions
        Notification::route('mail', $emails)->notify(new BankMembershipInvoiceNotification($membership->id));

        return view('membership::frontend.membership.bank.success', compact('membership'));
    }

    public function registrationSubmit(Request $request)
    {
        $eventDateValue = get_option('event_date');
        if ($eventDateValue) {
            $eventDate = Carbon::parse($eventDateValue)->startOfDay();
            if (Carbon::today()->gt($eventDate)) {
                return redirect()->route('index')->withErrors(['Registration period is closed.']);
            }
        }

        $data = $request->except(array_keys($request->files->all()));

        // Go trough all request data and check is value array, if it's array convert it to commaseparated string
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = implode(',', $value);
            }
        }

        $selectedFeeId = (string) ($data['registration_fee_id'] ?? '');
        $selectedCountry = (string) ($data['country'] ?? '');
        if ($selectedFeeId !== '' && !$this->isRegistrationFeeAllowedForCountry($selectedFeeId, $selectedCountry)) {
            return redirect()
                ->route('index')
                ->withInput()
                ->withErrors(['registration_fee_id' => 'Selected registration fee is not available for the selected country.']);
        }

        // Prepare data for registration and store registration
        $paymentMethod = PaymentMethod::find($request->payment_method_id);
        $paymentTextRaw = (string) ($data['price_text_reg'] ?? '');
        $paymentTextDecoded = html_entity_decode($paymentTextRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // Handle doubly-encoded entities like "&amp;euro;".
        $paymentText = html_entity_decode($paymentTextDecoded, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $registration = Registration::create([
            'key' => 'TEMP-' . Str::uuid(),
            'status' => 'Submitted',
            'price' => $data['total_price_reg'] ?? 0,
            'payment_text' => $paymentText,
            'payment_method_id' => $paymentMethod ? $paymentMethod->id : null,
            'payment_method_type' => $paymentMethod ? $paymentMethod->type : 'free'
        ]);
        $uKey = get_option('registration_key_prefix', 'SK') . '-' . str_pad($registration->id, 6, '0', STR_PAD_LEFT);
        $registration->update(['key' => $uKey]);

        unset($data['total_price_reg']);
        unset($data['price_text_reg']);
        unset($data['payment_method_id']);
        unset($data['payment_method_type']);

        // Store all registration fields from request to Database
        foreach ($data as $k => $value) {
            if ($k != '_token' && $value != '') {
                $field = RegistrationSectionField::where('name', $k)->first();
                $registration->fields()->create([
                    'name' => $k,
                    'value' => $value,
                    'registration_id' => $registration->id,
                    'registration_section_field_id' => $field->id,
                ]);
            }
        }

        // Get all uploaded files
        $files = $request->allFiles();
        foreach ($files as $fieldName => $file) {
            $field = RegistrationSectionField::where('name', $fieldName)->first();
            $request->validate([
                $fieldName => 'required|file|mimes:jpg,jpeg,png|max:2048', // Maksimalna veličina fajla 2MB
            ]);

            $extension = $file->getClientOriginalExtension();
            $fileName = $fieldName . '_' . $registration->id . '.' . $extension;

            // Čuvanje fajla u `public/uploads`
            $filePath = $file->storeAs('uploads', $fileName, 'public');


            $registration->fields()->create([
                'name' => $fieldName,
                'value' => url('/') . '/storage/' . $filePath,
                'registration_id' => $registration->id,
                'registration_section_field_id' => $field->id,
            ]);
        }


        return redirect()->route('registration.review', $uKey);
    }

    private function isRegistrationFeeAllowedForCountry(string $feeId, string $country): bool
    {
        $fee = RegistrationFee::find($feeId);
        if (!$fee) {
            return false;
        }

        if (!$this->isRegionalLowerIncomeCountry($country)) {
            return true;
        }

        $feeName = mb_strtolower(registration_primary_text((string) $fee->name));
        $allowedFragments = [
            'participant from regional lower income countries',
            'virtual participant',
            'virtual student',
            'accompanying person',
            'keynote speaker',
            'invited speaker',
            'official guest',
            'local organizing committee',
        ];

        foreach ($allowedFragments as $fragment) {
            if (str_contains($feeName, $fragment)) {
                return true;
            }
        }

        return false;
    }

    private function isRegionalLowerIncomeCountry(string $country): bool
    {
        $normalized = mb_strtolower(trim(str_replace('*', '', $country)));

        return in_array($normalized, [
            'albania',
            'bosnia and herzegovina',
            'kosovo',
            'montenegro',
            'north macedonia',
            'serbia',
            'srbija',
        ], true);
    }

    public function review($key)
    {
        $registration = Registration::with(['fields'])->where('key', $key)->first();
        $dynamicAttributes = $registration->getDynamicAttributes();
        foreach ($dynamicAttributes as $key => $value) {
            $registration->{$key} = $value;
        }

        $paymentMethod = PaymentMethod::find($registration->payment_method_id);

        $registrationFee = null;
        $registrationFeeValue = RegistrationSectionFieldValue::where('name', 'registration_fee_id')->where('registration_id', $registration->id)->first();
        if (isset($registrationFeeValue->value)) {
            $registrationFee = RegistrationFee::findOrFail($registrationFeeValue->value);
        }

        $fieldValues = RegistrationSectionFieldValue::with('baseField')->where('registration_id', $registration->id)->get();
        $sectionIds = $fieldValues
            ->map(fn($value) => optional($value->baseField)->registration_section_id)
            ->filter()
            ->unique()
            ->values();
        $sectionNames = RegistrationSection::whereIn('id', $sectionIds)->pluck('name', 'id');

        return view('frontend.review', compact('registration', 'paymentMethod', 'registrationFee', 'fieldValues', 'sectionNames'));
    }

    public function studentCardForm(Request $request, $key)
    {
        $registration = Registration::where('key', $key)->firstOrFail();
        $registration->country = getFieldValue('country', $registration->id);
        $token = $request->query('token');
        if (!$token || $registration->student_card_upload_token !== $token) {
            return response('Invalid or expired link.', 403);
        }
        return view('frontend.registration.student-card', compact('registration'));
    }

    public function studentCardSubmit(Request $request, $key)
    {
        $registration = Registration::where('key', $key)->firstOrFail();
        $registration->country = getFieldValue('country', $registration->id);
        $token = $request->input('token');
        if (!$token || $registration->student_card_upload_token !== $token) {
            return response('Invalid or expired link.', 403);
        }

        $request->validate([
            'student_card' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'student_card_2' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $files = $request->allFiles();
        foreach ($files as $fieldName => $file) {
            if (!$file) {
                continue;
            }

            $field = RegistrationSectionField::where('name', $fieldName)->first();
            if (!$field) {
                return redirect()->back()->with('error', 'Upload field is not configured.');
            }

            $extension = $file->getClientOriginalExtension();
            $fileName = $fieldName . '_' . $registration->id . '.' . $extension;
            $filePath = $file->storeAs('uploads', $fileName, 'public');
            $value = url('/') . '/storage/' . $filePath;

            RegistrationSectionFieldValue::updateOrCreate(
                [
                    'name' => $fieldName,
                    'registration_id' => $registration->id,
                ],
                [
                    'value' => $value,
                    'registration_section_field_id' => $field->id,
                ]
            );
        }

        Registration::where('id', $registration->id)->update(['student_card_upload_token' => null]);

        return view('frontend.registration.student-card-success', compact('registration'));
    }



    public function terms()
    {
        if (module_active('terms-and-conditions') && \Route::has('module.terms-and-conditions.page')) {
            return redirect()->route('module.terms-and-conditions.page');
        }

        return view('frontend.terms');
    }

    /**
     * Confirm Registration
     */
    public function confirmRegistration($key)
    {
        $registration = Registration::where('key', $key)->firstOrFail();

        $feeIdField = RegistrationSectionFieldValue::where('registration_id', $registration->id)->where('name', 'registration_fee_id')->first();
        $emailField = RegistrationSectionFieldValue::where('registration_id', $registration->id)->where('name', 'email')->first();
        $registrationFee = null;
        if ($feeIdField) {
            $registrationFee = RegistrationFee::find($feeIdField->value);
        }

        if (!$emailField || trim((string) $emailField->value) === '') {
            return redirect()
                ->route('registration.review', $registration->key)
                ->with('error', 'Registration email is missing. Please contact support.');
        }

        $price = (float) $registration->price;
        $isFreePrice = $price <= 0.0;

        // Payment is FREE
        if ($isFreePrice) {
            $registration->status = 'Completed';
            // Send notification for registration to user
            $emails = [$emailField->value, get_option('email_copy', 'srdjank90@gmail.com')];
            Notification::route('mail', $emails)->notify(new FreeRegistrationNotification($registration->id));
            $registration->sent_confirmation_email = $registration->sent_confirmation_email + 1;
            $registration->save();

            $dynamicAttributes = $registration->getDynamicAttributes();
            foreach ($dynamicAttributes as $key => $value) {
                $registration->{$key} = $value;
            }

            return view('frontend.registration.free.success', compact('registration'));
        }

        $paymentMethod = PaymentMethod::find($registration->payment_method_id);
        if (!$paymentMethod || !$paymentMethod->is_active) {
            return redirect()
                ->route('registration.review', $registration->key)
                ->with('error', 'Selected payment method is currently unavailable.');
        }

        if ($paymentMethod->type === 'bank-transfer') {
            return redirect()->route('registration.payment.bank', $key);
        }

        if ($paymentMethod->type === 'card-transfer') {
            $paytenCardPaymentService = app(PaytenCardPaymentService::class);
            session(['card_payment_registration_key' => $registration->key]);
            $hppPage = $paytenCardPaymentService->createRegistrationPaymentSessionUrl($registration);
            $registration->status = 'Pending';
            $registration->save();

            return redirect($hppPage);
        }

        return redirect()
            ->route('registration.review', $registration->key)
            ->with('error', 'Selected payment method is not supported.');
    }

    // Bank payment
    public function paymentBank(Request $request, $key)
    {
        $registration = Registration::where('key', $key)->firstOrFail();
        $registration->update(['status' => 'Pending']);
        $dynamicAttributes = $registration->getDynamicAttributes();
        foreach ($dynamicAttributes as $key => $value) {
            $registration->{$key} = $value;
        }
        $registrationFields = RegistrationSectionFieldValue::all();
        $email = getFieldValue('email', $registration->id);
        $sponsorEmail = getFieldValue('sponsor_email', $registration->id);


        $emails = [$email, get_option('email_copy', 'srdjank90@gmail.com')];
        if ($sponsorEmail != '') {
            $emails = [$email, $sponsorEmail, get_option('email_copy', 'srdjank90@gmail.com')];
        }

        $hasSentConfirmationEmail = (bool) $registration->sent_confirmation_email;
        $hasSentInvoiceEmail = (bool) $registration->sent_invoice_email;

        if (!$hasSentConfirmationEmail) {
            Notification::route('mail', $emails)->notify(new BankRegistrationNotification($registration->id));
            $registration->sent_confirmation_email = 1;
        }

        if (!$hasSentInvoiceEmail) {
            // Send notification with invoice instructions only once per registration.
            Notification::route('mail', $emails)->notify(new BankRegistrationInvoiceNotification($registration->id));
            $registration->sent_invoice_email = 1;

            // Keep sponsor instruction email in the same one-time flow.
            if ($registration->other_email && $registration->other_email !== '') {
                Notification::route('mail', [$registration->other_email => $registration->first_name . "" . $registration->last_name])->notify(new BankPaymentInstructionNotification($registration));
            }
        }

        if ($registration->isDirty(['sent_confirmation_email', 'sent_invoice_email'])) {
            Registration::where('id', $registration->id)->update([
                'sent_confirmation_email' => (int) $registration->sent_confirmation_email,
                'sent_invoice_email' => (int) $registration->sent_invoice_email,
            ]);
        }

        return view('frontend.registration.bank.success', compact('registration'));
    }

    /**
     * Cancel Registration
     * When user is on review screen he has an option to cancel registration
     * Registration then will be removed from Database with all registration fields
     */
    public function cancelRegistration($key)
    {
        $registration = Registration::where('key', $key)->first();
        RegistrationSectionFieldValue::where('registration_id', $registration->id)->delete();
        $registration->delete();
        return redirect()->route('index');
    }

}
