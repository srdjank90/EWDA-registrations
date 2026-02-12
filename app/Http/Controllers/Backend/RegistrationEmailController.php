<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RegistrationEmailController extends Controller
{
    public function index()
    {
        $registrationEmails = get_options_by_prefix('bank_invoice', 'invoice');
        $emailCopy = get_option('email_copy');
        return view('backend.registrations.emails.index', compact('registrationEmails', 'emailCopy'));
    }

    public function save(Request $request)
    {
        $request->except('_token');
        foreach ($request->all() as $key => $value) {
            update_option($key, $value);
        }

        return redirect()->back()->with('success', 'Changes saved successfully.');
    }
}
