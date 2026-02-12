<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class MembershipsEmailController extends Controller
{
    public function index()
    {
        $membershipsEmails = get_options_by_prefix('email_template_membership');
        $membershipsEmailCopy = get_option('memberships_email_copy');
        $member = new Membership();
        $columns = Schema::getColumnListing($member->getTable());
        $appendedAttributes = $member->getAppends();
        $membershipAttributes = array_merge($columns, $appendedAttributes);
        return view('backend.memberships.emails.index', compact('membershipsEmails', 'membershipsEmailCopy', 'membershipAttributes'));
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
