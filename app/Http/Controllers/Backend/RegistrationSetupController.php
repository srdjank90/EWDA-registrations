<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\RegistrationSection;
use App\Models\RegistrationSectionField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RegistrationSetupController extends Controller
{
    public function index()
    {
        $sections = RegistrationSection::with('fields')->orderBy('position', 'asc')->get();
        return view('backend.registrations.setup.index', compact('sections'));
    }

    public function createSection()
    {
        return view('backend.registrations.setup.sections.create');
    }

    public function storeSection(Request $request)
    {
        $request->validate(['name' => 'required|unique:registration_sections']);
        RegistrationSection::create([
            'selector' => $request->selector,
            'name' => $request->name,
            'description' => $request->description,
            'position' => $request->position,
            'conditions_js' => $request->conditions_js,
            'is_initial_visible' => $request->has('is_initial_visible') ? 1 : 0,
        ]);
        return redirect()->route('backend.registrations.setup.index')->with('success', __('Section created successfully.'));
    }

    public function editSection($id)
    {
        $section = RegistrationSection::findOrFail($id);
        return view('backend.registrations.setup.sections.edit', compact('section'));
    }

    public function updateSection(Request $request, $id)
    {
        $section = RegistrationSection::findOrFail($id);
        $request->validate(['name' => 'required|unique:registration_sections,name,' . $section->id]);
        $section->update([
            'selector' => $request->selector,
            'name' => $request->name,
            'description' => $request->description,
            'position' => $request->position,
            'conditions_js' => $request->conditions_js,
            'is_initial_visible' => $request->has('is_initial_visible') ? 1 : 0,
        ]);
        return redirect()->route('backend.registrations.setup.index')->with('success', __('Section updated successfully.'));
    }

    public function destroySection($id)
    {
        $section = RegistrationSection::findOrFail($id);
        $section->delete();
        return redirect()->route('backend.registrations.setup.index')->with('success', __('Section deleted successfully.'));
    }

    public function createSectionField($sectionId)
    {
        return view('backend.registrations.setup.sections.fields.create', compact('sectionId'));
    }

    public function storeSectionField(Request $request, $sectionId)
    {
        $request->validate(['name' => 'required|unique:registration_section_fields']);
        RegistrationSectionField::create([
            'name' => $request->name,
            'description' => $request->description,
            'has_payment' => $request->has('has_payment') ? 1 : 0,
            'price' => $request->price,
            'price_text' => $request->price_text,
            'price_vat' => $request->price_vat,
            'price_text_vat' => $request->price_text_vat,
            'input_type' => $request->input_type,
            'class' => $request->class,
            'placeholder' => $request->placeholder,
            'label' => $request->label,
            'options' => $request->options,
            'position' => $request->position,
            'required' => $request->has('required') ? 1 : 0,
            'registration_section_id' => $sectionId,
            'predefined_content' => $request->predefined_content,
            'conditions_js' => $request->conditions_js,
            'for_fees' => $request->has('for_fees') ? 1 : 0,
            'active' => $request->has('active') ? 1 : 0,
            'display_registration_view' => $request->has('display_registration_view') ? 1 : 0,
        ]);
        return redirect()->route('backend.registrations.setup.index')->with('success', __('Section field created successfully.'));
    }

    public function editSectionField($sectionId, $id)
    {
        $field = RegistrationSectionField::findOrFail($id);
        return view('backend.registrations.setup.sections.fields.edit', compact('field'));
    }

    public function updateSectionField(Request $request, $sectionId, $id)
    {
        $field = RegistrationSectionField::findOrFail($id);
        $request->validate(['name' => 'required|unique:registration_section_fields,name,' . $field->id]);
        $field->update([
            'name' => $request->name,
            'description' => $request->description,
            'has_payment' => $request->has('has_payment') ? 1 : 0,
            'price' => $request->price,
            'price_text' => $request->price_text,
            'price_vat' => $request->price_vat,
            'price_text_vat' => $request->price_text_vat,
            'input_type' => $request->input_type,
            'class' => $request->class,
            'placeholder' => $request->placeholder,
            'info' => $request->info,
            'label' => $request->label,
            'options' => $request->options,
            'position' => $request->position,
            'required' => $request->has('required') ? 1 : 0,
            'predefined_content' => $request->predefined_content,
            'conditions_js' => $request->conditions_js,
            'for_fees' => $request->has('for_fees') ? 1 : 0,
            'active' => $request->has('active') ? 1 : 0,
            'display_registration_view' => $request->has('display_registration_view') ? 1 : 0,
        ]);
        return redirect()->route('backend.registrations.setup.index')->with('success', __('Section field updated successfully.'));
    }

    public function destroySectionField($sectionId, $id)
    {
        $section = RegistrationSectionField::findOrFail($id);
        $section->delete();
        return redirect()->route('backend.registrations.setup.index')->with('success', __('Section field deleted successfully.'));
    }
}
