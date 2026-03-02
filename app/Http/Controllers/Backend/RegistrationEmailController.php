<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RegistrationEmailController extends Controller
{
    public function index()
    {
        return redirect()->route('backend.registrations.settings', ['tab' => 'email-settings']);
    }

    public function save(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            update_option($key, $value);
        }

        return redirect()->route('backend.registrations.settings', ['tab' => 'email-settings'])
            ->with('success', 'Changes saved successfully.');
    }
}
