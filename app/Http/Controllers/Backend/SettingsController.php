<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    public function index()
    {
        $settingsArray = ['app_name', 'app_full_name', 'app_location', 'app_return_url', 'main_currency', 'eur_exchange', 'price_rsd_sign', 'price_eur_sign', 'registration_key_prefix'];
        $settings = array_combine($settingsArray, array_map('get_option', $settingsArray));
        return view('backend.settings.index', compact('settings'));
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
