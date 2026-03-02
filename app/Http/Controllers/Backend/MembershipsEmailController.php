<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MembershipsEmailController extends Controller
{
    public function index()
    {
        return redirect()->route('module.membership.settings', ['tab' => 'emails']);
    }

    public function save(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            update_option($key, $value);
        }
        return redirect()->route('module.membership.settings', ['tab' => 'emails'])
            ->with('success', 'Membership module email settings saved.');
    }
}
