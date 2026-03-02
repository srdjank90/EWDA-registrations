<?php

namespace App\Http\Controllers\Backend;

use App\Exports\MembershipExport;
use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Notifications\Membership\MembershipInvoiceNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Maatwebsite\Excel\Facades\Excel;

class MembershipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = get_option('memberships_per_page', 10);
        $query = Membership::query();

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
            $query->where('id', 'like', '%' . $searchTerm . '%')
                ->orWhere('first_name', 'like',  '%' . $searchTerm . '%')
                ->orWhere('last_name', 'like',  '%' . $searchTerm . '%')
                ->orWhere('country', 'like',  '%' . $searchTerm . '%');
        }

        $query->orderBy('created_at', 'desc');

        $memberships = $query->paginate($perPage)->appends($request->all());

        return view('membership::backend.memberships.index', compact('memberships'));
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
        $membership = Membership::findOrFail($id);
        return view('membership::backend.memberships.edit', compact('membership'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $membership = Membership::findOrFail($id);

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'pib' => 'required|string|max:255',
            'register_number' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'payment_method' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'status' => 'required|string|max:255',
            'paid_at' => 'nullable|date',
        ]);

        $membership->fill($data);
        $membership->save();

        return redirect()->back()->with('success', 'Membership updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $membership = Membership::where('id', $id)->first();
        $membership->delete();
        return redirect()->back()->with(['success' => 'Membership successfully deleted!']);
    }

    public function export(Request $request)
    {
        $filters = $request->only(['status', 'date_from', 'date_to', 'paid_from', 'paid_to']);
        $timestamp = Carbon::now()->format('d_m_Y_His');
        $fileName = "memberships_{$timestamp}.xlsx";
        return Excel::download(new MembershipExport($filters), $fileName);
    }

    public function confirmPayment(Request $request, string $id)
    {
        $request->validate([
            'paid_at' => 'required|date',
        ]);

        $membership = Membership::findOrFail($id);
        $membership->paid_at = $request->input('paid_at');
        $membership->status = 'Completed';
        $membership->save();

        return response()->json(['message' => 'Paid at successfully updated!']);
    }

    public function settings()
    {
        return redirect()->route('module.membership.settings', ['tab' => 'main']);
    }

    public function settingsSave(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            update_option($key, $value);
        }
        return redirect()->route('module.membership.settings', ['tab' => 'main'])
            ->with('success', 'Membership module main settings saved.');
    }

    public function sendInvoice(string $id)
    {
        $membership = Membership::findOrFail($id);
        $emails = [$membership->email, get_option('memberships_email_copy', 'srdjank90@gmail.com')];

        Notification::route('mail', $emails)->notify(new MembershipInvoiceNotification($membership->id));

        return redirect()->back()->with('success', 'Invoice email sent successfully.');
    }
}
