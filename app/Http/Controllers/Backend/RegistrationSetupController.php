<?php

namespace App\Http\Controllers\Backend;

use App\Exports\RegistrationsExport;
use App\Http\Controllers\Controller;
use App\Models\RegistrationFee;
use App\Models\RegistrationSection;
use App\Models\RegistrationSectionField;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RegistrationSetupController extends Controller
{
    public function index()
    {
        $sections = RegistrationSection::with(['fields' => fn($query) => $query->orderBy('position', 'asc')])
            ->orderBy('position', 'asc')
            ->get();

        $exportColumns = RegistrationsExport::getColumnsForSetup();

        return view('backend.registrations.setup.index', compact('sections', 'exportColumns'));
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
        $registrationFees = RegistrationFee::orderBy('id')->get(['id', 'name']);
        return view('backend.registrations.setup.sections.fields.create', compact('sectionId', 'registrationFees'));
    }

    public function storeSectionField(Request $request, $sectionId)
    {
        $request->validate(['name' => 'required|unique:registration_section_fields']);
        $setupPayload = $this->resolveSetupPayload($request);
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
            'setup' => $setupPayload,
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
        $registrationFees = RegistrationFee::orderBy('id')->get(['id', 'name']);
        return view('backend.registrations.setup.sections.fields.edit', compact('field', 'registrationFees'));
    }

    public function updateSectionField(Request $request, $sectionId, $id)
    {
        $field = RegistrationSectionField::findOrFail($id);
        $request->validate(['name' => 'required|unique:registration_section_fields,name,' . $field->id]);
        $setupPayload = $this->resolveSetupPayload($request);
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
            'setup' => $setupPayload,
            'position' => $request->position,
            'required' => $request->has('required') ? 1 : 0,
            'predefined_content' => $request->predefined_content,
            'conditions_js' => $request->conditions_js,
            'for_fees' => $request->has('for_fees') ? 1 : 0,
            'active' => $request->has('active') ? 1 : 0,
            'display_registration_view' => $request->has('display_registration_view') ? 1 : 0,
        ]);
        return redirect()
            ->route('backend.registrations.setup.index')
            ->with('success', __('Section field updated successfully.'));
    }

    public function destroySectionField($sectionId, $id)
    {
        $section = RegistrationSectionField::findOrFail($id);
        $section->delete();
        return redirect()->route('backend.registrations.setup.index')->with('success', __('Section field deleted successfully.'));
    }

    public function storeSectionFromPalette()
    {
        $position = ((int) RegistrationSection::max('position')) + 1;
        $selectorBase = 'section_' . $position;
        $selector = $selectorBase;
        $counter = 1;
        while (RegistrationSection::where('selector', $selector)->exists()) {
            $counter++;
            $selector = $selectorBase . '_' . $counter;
        }

        $section = RegistrationSection::create([
            'selector' => $selector,
            'name' => 'Section ' . $position,
            'description' => null,
            'position' => $position,
            'is_initial_visible' => true,
            'conditions_js' => null,
        ]);

        return response()->json([
            'status' => 'ok',
            'section' => $section,
        ]);
    }

    public function updateSectionV2(Request $request, int $id)
    {
        $section = RegistrationSection::findOrFail($id);
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('registration_sections', 'name')->ignore($section->id)],
            'description' => ['nullable', 'string'],
        ]);

        $section->update([
            'name' => $request->string('name')->toString(),
            'description' => $request->input('description'),
        ]);

        return redirect()->route('backend.registrations.setup.index')->with('success', __('Section updated successfully.'));
    }

    public function storeFieldFromPalette(Request $request)
    {
        $request->validate([
            'section_id' => ['required', 'integer', 'exists:registration_sections,id'],
            'type' => ['required', Rule::in(['text', 'number', 'phone', 'countries', 'email', 'checkbox', 'radio', 'activities', 'payment-options', 'textarea', 'placeholder'])],
        ]);

        $sectionId = (int) $request->input('section_id');
        $type = $request->string('type')->toString();

        if ($type === 'payment-options' && RegistrationSectionField::where('input_type', 'payment-options')->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment Method field can be added only once.',
            ], 422);
        }

        $position = ((int) RegistrationSectionField::where('registration_section_id', $sectionId)->max('position')) + 1;
        $baseName = Str::snake($type . '_field');
        $candidate = $baseName;
        $counter = 1;
        while (RegistrationSectionField::where('name', $candidate)->exists()) {
            $counter++;
            $candidate = $baseName . '_' . $counter;
        }

        $defaultLabel = match ($type) {
            'phone' => 'Phone',
            'countries' => 'Country',
            'email' => 'Email',
            'checkbox' => 'Checkbox',
            'radio' => 'Radio Button',
            'activities' => 'Activities',
            'payment-options' => 'Payment Method',
            'textarea' => 'Textarea',
            'placeholder' => 'Placeholder',
            'number' => 'Number',
            default => 'Input',
        };

        $defaultName = match ($type) {
            'countries' => 'country',
            'payment-options' => 'payment_method_id',
            default => $candidate,
        };
        if (RegistrationSectionField::where('name', $defaultName)->exists()) {
            $defaultName = $candidate;
        }

        $field = RegistrationSectionField::create([
            'name' => $defaultName,
            'description' => null,
            'has_payment' => false,
            'price' => null,
            'price_text' => null,
            'price_vat' => null,
            'price_text_vat' => null,
            'input_type' => $type,
            'class' => $type === 'placeholder' ? 'col-12' : 'col-md-6',
            'placeholder' => null,
            'label' => $defaultLabel,
            'options' => null,
            'position' => $position,
            'required' => false,
            'registration_section_id' => $sectionId,
            'predefined_content' => null,
            'conditions_js' => null,
            'for_fees' => false,
            'active' => true,
            'display_registration_view' => true,
        ]);

        return response()->json([
            'status' => 'ok',
            'field' => $field,
        ]);
    }

    public function updateFieldV2(Request $request, int $id)
    {
        $field = RegistrationSectionField::findOrFail($id);
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('registration_section_fields', 'name')->ignore($field->id)],
            'label' => ['nullable', 'string'],
            'class' => ['required', 'string', 'max:100'],
            'placeholder' => ['nullable', 'string', 'max:255'],
            'info' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'options' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric'],
            'price_text' => ['nullable', 'string'],
            'price_vat' => ['nullable', 'numeric'],
            'price_text_vat' => ['nullable', 'string'],
            'conditions_js' => ['nullable', 'string'],
            'predefined_content' => ['nullable', 'string'],
        ]);

        $setupPayload = $this->resolveSetupPayload($request);

        $field->update([
            'name' => $request->string('name')->toString(),
            'label' => $request->input('label'),
            'class' => $request->string('class')->toString(),
            'placeholder' => $request->input('placeholder'),
            'info' => $request->input('info'),
            'description' => $request->input('description'),
            'options' => $request->input('options'),
            'setup' => $setupPayload,
            'has_payment' => $request->boolean('has_payment'),
            'price' => $request->input('price'),
            'price_text' => $request->input('price_text'),
            'price_vat' => $request->input('price_vat'),
            'price_text_vat' => $request->input('price_text_vat'),
            'required' => $request->boolean('required'),
            'for_fees' => $request->boolean('for_fees'),
            'display_registration_view' => $request->boolean('display_registration_view'),
            'active' => $request->boolean('active', true),
            'conditions_js' => $request->input('conditions_js'),
            'predefined_content' => $request->input('predefined_content'),
        ]);

        return redirect()->route('backend.registrations.setup.index')->with('success', __('Section field updated successfully.'));
    }

    public function reorderSections(Request $request)
    {
        $request->validate([
            'sections' => ['required', 'array'],
            'sections.*' => ['integer', 'exists:registration_sections,id'],
        ]);

        foreach ($request->input('sections') as $index => $sectionId) {
            RegistrationSection::whereKey($sectionId)->update(['position' => $index + 1]);
        }

        return response()->json(['status' => 'ok']);
    }

    public function reorderFields(Request $request)
    {
        $request->validate([
            'sections' => ['required', 'array'],
            'sections.*.section_id' => ['required', 'integer', 'exists:registration_sections,id'],
            'sections.*.field_ids' => ['present', 'array'],
            'sections.*.field_ids.*' => ['integer', 'exists:registration_section_fields,id'],
        ]);

        foreach ($request->input('sections') as $sectionData) {
            $sectionId = (int) $sectionData['section_id'];
            foreach ($sectionData['field_ids'] as $index => $fieldId) {
                RegistrationSectionField::whereKey($fieldId)->update([
                    'registration_section_id' => $sectionId,
                    'position' => $index + 1,
                ]);
            }
        }

        return response()->json(['status' => 'ok']);
    }

    public function saveExportColumns(Request $request)
    {
        $request->validate([
            'columns' => ['required', 'array', 'min:1'],
            'columns.*.key' => ['required', 'string'],
            'columns.*.selected' => ['required', 'boolean'],
            'columns.*.position' => ['required', 'integer', 'min:1'],
        ]);

        $columns = collect($request->input('columns'))
            ->map(function (array $column, int $index) {
                return [
                    'key' => $column['key'],
                    'selected' => (bool) $column['selected'],
                    'position' => isset($column['position']) ? (int) $column['position'] : ($index + 1),
                ];
            })
            ->sortBy('position')
            ->values()
            ->map(function (array $column, int $index) {
                $column['position'] = $index + 1;
                return $column;
            })
            ->all();

        if (!collect($columns)->contains(fn(array $column) => $column['selected'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'At least one column must be selected.',
            ], 422);
        }

        update_option(RegistrationsExport::OPTION_KEY, [
            'version' => 1,
            'columns' => $columns,
        ]);

        return response()->json(['status' => 'ok']);
    }

    private function resolveSetupPayload(Request $request): ?string
    {
        $activitiesSetup = $request->input('activities_setup');
        if (is_array($activitiesSetup) && !empty($activitiesSetup)) {
            $items = [];
            foreach ($activitiesSetup as $index => $item) {
                if (!is_array($item)) {
                    continue;
                }

                $value = trim((string) ($item['value'] ?? ''));
                $label = trim((string) ($item['label'] ?? $value));
                $shortLabel = trim((string) ($item['short_label'] ?? ''));
                $rawPrice = $item['price'] ?? null;
                $rawPosition = $item['position'] ?? ($index + 1);
                $displayOnRaw = $item['display_on'] ?? [];
                $displayOn = [];
                if (is_array($displayOnRaw)) {
                    foreach ($displayOnRaw as $feeId) {
                        $feeId = trim((string) $feeId);
                        if ($feeId !== '') {
                            $displayOn[] = $feeId;
                        }
                    }
                } elseif (is_string($displayOnRaw) && trim($displayOnRaw) !== '') {
                    $displayOn[] = trim($displayOnRaw);
                }

                if ($value === '' && $label !== '') {
                    $value = Str::of($label)->lower()->replaceMatches('/[^a-z0-9]+/', '_')->trim('_')->toString();
                }
                if ($value === '') {
                    continue;
                }

                $items[] = [
                    'value' => $value,
                    'label' => $label !== '' ? $label : $value,
                    'short_label' => $shortLabel,
                    'price' => ($rawPrice === '' || $rawPrice === null) ? null : (float) $rawPrice,
                    'position' => ($rawPosition === '' || $rawPosition === null) ? null : (int) $rawPosition,
                    'display_on' => array_values(array_unique($displayOn)),
                ];
            }

            if (!empty($items)) {
                return json_encode(['mode' => 'activities', 'items' => $items], JSON_UNESCAPED_UNICODE);
            }
        }

        $setupPayload = $request->input('setup_json');
        if ($setupPayload === null || $setupPayload === '') {
            $setupPayload = $request->input('setup');
        }
        if (is_array($setupPayload)) {
            $setupPayload = json_encode($setupPayload, JSON_UNESCAPED_UNICODE);
        }
        if (!is_string($setupPayload) || trim($setupPayload) === '') {
            return null;
        }

        $trimmedSetupPayload = trim($setupPayload);
        json_decode($trimmedSetupPayload);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $trimmedSetupPayload;
        }

        // JSON column requires valid JSON text; wrap plain input safely as JSON string.
        return json_encode($trimmedSetupPayload, JSON_UNESCAPED_UNICODE);
    }
}
