<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MembershipModuleSettingsController extends Controller
{
    public function index(): View
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);

        $membershipsSettings = get_options_by_prefix('memberships_');
        $membershipsEmails = get_options_by_prefix('email_template_membership');
        $membershipsEmailCopy = get_option('memberships_email_copy');
        $member = new Membership();
        $columns = Schema::getColumnListing($member->getTable());
        $appendedAttributes = $member->getAppends();
        $membershipAttributes = array_merge($columns, $appendedAttributes);

        return view('membership::backend.settings', compact(
            'membershipsSettings',
            'membershipsEmails',
            'membershipsEmailCopy',
            'membershipAttributes'
        ));
    }

    public function saveMain(): RedirectResponse
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);

        foreach (request()->except('_token') as $key => $value) {
            update_option($key, $value);
        }

        return redirect()
            ->route('module.membership.settings', ['tab' => 'main'])
            ->with('success', 'Membership module main settings saved.');
    }

    public function saveEmails(): RedirectResponse
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);

        foreach (request()->except('_token') as $key => $value) {
            update_option($key, $value);
        }

        return redirect()
            ->route('module.membership.settings', ['tab' => 'emails'])
            ->with('success', 'Membership module email settings saved.');
    }
}

