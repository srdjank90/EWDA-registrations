<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\RegistrationFee;
use App\Models\RegistrationSectionField;
use Illuminate\Http\Request;

class RegistrationFeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $registrationFees = RegistrationFee::all();
        return view('backend.registrations.fees.index', compact('registrationFees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sectionFields = RegistrationSectionField::all();
        return view('backend.registrations.fees.create', compact('sectionFields'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:permissions']);
        $registrationFee = RegistrationFee::create([
            'name' => $request->name,
            'description' => $request->description,
            'price_early' => $request->price_early,
            'text_early' => $request->text_early,
            'price_early_vat' => $request->price_early_vat,
            'text_early_vat' => $request->text_early_vat,
            'price_regular' => $request->price_regular,
            'text_regular' => $request->text_regular,
            'price_regular_vat' => $request->price_regular_vat,
            'text_regular_vat' => $request->text_regular_vat,
            'price_late' => $request->price_late,
            'text_late' => $request->text_late,
            'price_late_vat' => $request->price_late_vat,
            'text_late_vat' => $request->text_late_vat,
            'conditions_js' => $request->conditions_js,
            'has_payment' => $request->has('has_payment') ? 1 : 0,
        ]);
        $registrationFee->sectionFields()->sync($request->section_fields);
        return redirect()->route('backend.registrations.fees.index')->with('success', __('Registration fee created successfully.'));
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
        $registrationFee = RegistrationFee::findOrFail($id);
        $sectionFields = RegistrationSectionField::all();
        return view('backend.registrations.fees.edit', compact('registrationFee', 'sectionFields'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $registrationFee = RegistrationFee::findOrFail($id);
        $request->validate(['name' => 'required|unique:registration_fees,name,' . $registrationFee->id]);
        $registrationFee->update([
            'name' => $request->name,
            'description' => $request->description,
            'price_early' => $request->price_early,
            'text_early' => $request->text_early,
            'price_early_vat' => $request->price_early_vat,
            'text_early_vat' => $request->text_early_vat,
            'price_regular' => $request->price_regular,
            'text_regular' => $request->text_regular,
            'price_regular_vat' => $request->price_regular_vat,
            'text_regular_vat' => $request->text_regular_vat,
            'price_late' => $request->price_late,
            'text_late' => $request->text_late,
            'price_late_vat' => $request->price_late_vat,
            'text_late_vat' => $request->text_late_vat,
            'conditions_js' => $request->conditions_js,
            'has_payment' => $request->has('has_payment') ? 1 : 0,
        ]);
        $registrationFee->sectionFields()->sync($request->section_fields);
        return redirect()->route('backend.registrations.fees.index')->with('success', __('Registration fee updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $registrationFee = RegistrationFee::findOrFail($id);
        $registrationFee->delete();
        return redirect()->route('backend.registrations.fees.index')->with('success', __('Registration fee deleted successfully.'));
    }

    public function settings()
    {
        $sectionFields = RegistrationSectionField::all();
        $settingsArray = ['registrations_fee_global_js'];
        $settings = array_combine($settingsArray, array_map('get_option', $settingsArray));
        return view('backend.registrations.fees.settings', compact('sectionFields', 'settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $request->except('_token');
        foreach ($request->all() as $key => $value) {
            update_option($key, $value);
        }

        return redirect()->back()->with('success', 'Changes saved successfully.');
    }
}
