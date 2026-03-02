<?php

use App\Models\Membership;
use App\Models\PaymentMethod;
use App\Models\Registration;
use App\Models\RegistrationFee;
use App\Models\RegistrationSectionField;
use App\Models\RegistrationSectionFieldValue;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

if (!function_exists('parseRegistrationField')) {
    function parseRegistrationField($id)
    {
        $html = '';
        $field = RegistrationSectionField::findOrFail($id);

        if ($field->input_type == 'text') {
            $html .= '<div>
                        <label for="' . $field->name . '">' . $field->label . '</label>
                        <input type="text" name="' . $field->name . '" id="' . $field->name . '" />
                      </div>';
        }

        if ($field->input_type == 'email') {
            $html .= '<div>
                        <label for="' . $field->name . '">' . $field->label . '</label>
                        <input type="email" name="' . $field->name . '" id="' . $field->name . '" />
                      </div>';
        }

        if ($field->input_type == 'dropdown') {
            $options = explode('|', $field->options);
            $html .= '<div>
                        <label for="' . $field->name . '">' . $field->label . '</label>
                        <select type="text" name="' . $field->name . '" id="' . $field->name . '">
                            <option value="">Select</option>';

            foreach ($options as $option) {
                $html .= '<option value="' . $option . '">' . $option . '</option>';
            }

            $html .=    '</select>
                      </div>';
        }

        if ($field->input_type == 'registration-fees-radio') {
            $html .= '<div>Here</div>';
        }

        return $html;
    }
}

if (!function_exists('parseRegistrationFieldBootstrap')) {
    function parseRegistrationFieldBootstrap($id, $eid = '')
    {
        $html = '';
        $field = RegistrationSectionField::findOrFail($id);
        $fieldLabel = registration_primary_text($field->label);
        $required = $field->required ? 'required' : '';
        $requiredText = $field->required ? '<span class="text-danger">*</span>' : '';
        $payment = '';
        $paymentLabel = '';
        if ($field->has_payment) {
            $payment = ' data-price="' . $field->price . '" data-price-vat="' . $field->price_vat . '" data-price-text="' . $fieldLabel . ' - ' . $field->price_text . '" data-price-text-vat="' . $fieldLabel . ' - ' . $field->price_text_vat . '" ';
            $paymentLabel = $field->price_text;
        }

        if ($field->input_type == 'text') {

            $html .= '<div class="mb-3">
                        <label class="form-label" for="' . $field->name . '">' . $fieldLabel . ' ' . $requiredText . '</label>
                        <input  type="text" ' . $payment . ' ' . $required . ' class="form-control" name="' . $field->name . '" id="' . $field->name . $eid . '" />
                      </div>';
        }

        if ($field->input_type == 'number') {
            $html .= '<div class="mb-3">
                        <label class="form-label" for="' . $field->name . '">' . $fieldLabel . ' ' . $requiredText . '</label>
                        <input  type="number" ' . $payment . ' ' . $required . ' class="form-control" name="' . $field->name . '" id="' . $field->name . $eid . '" />
                      </div>';
        }

        if ($field->input_type == 'phone') {
            $html .= '<div class="mb-3">
                        <label class="form-label" for="' . $field->name . '">' . $fieldLabel . ' ' . $requiredText . '</label>
                        <input type="text" ' . $payment . ' ' . $required . ' class="form-control phone-mask-input" data-phone-mask="true" name="' . $field->name . '" id="' . $field->name . $eid . '" />
                      </div>';
        }

        if ($field->input_type == 'hidden') {
            $html .= '<input type="hidden" ' . $payment . ' ' . $required . ' class="form-control" name="' . $field->name . '" id="' . $field->name . $eid . '" />';
        }

        if ($field->input_type == 'email') {
            $html .= '<div class="mb-3">
                        <label class="form-label" for="' . $field->name . '">' . $fieldLabel . ' ' . $requiredText . '</label>
                        <input type="email" ' . $payment . ' ' . $required . ' class="form-control" name="' . $field->name . '" id="' . $field->name . $eid . '" />
                      </div>';
        }

        if ($field->input_type == 'dropdown') {
            $rawOptions = $field->getRawOriginal('options') ?: $field->options;
            $rawOptionsString = (string) $rawOptions;
            $decodedOptions = json_decode($rawOptionsString, true);
            if (is_string($decodedOptions)) {
                $rawOptionsString = $decodedOptions;
            }
            $options = array_filter(array_map('trim', explode('|', $rawOptionsString)), fn($option) => $option !== '');
            $html .= '<div class="mb-3">
                        <label class="form-label" for="' . $field->name . '">' . $fieldLabel . ' ' . $requiredText . '</label>
                        <select class="form-select" ' . $payment . ' ' . $required . ' type="text" name="' . $field->name . '" id="' . $field->name . $eid . '">
                            <option value="">Select</option>';


            foreach ($options as $option) {
                $optionPrimary = registration_primary_text($option);
                $html .= '<option value="' . e($optionPrimary) . '">' . e($optionPrimary) . '</option>';
            }

            $html .=    '</select>
                      </div>';
        }

        if ($field->input_type == 'countries') {
            $options = registration_countries();
            $excludedCountries = registration_excluded_countries($field->options);
            if (!empty($excludedCountries)) {
                $options = array_values(array_filter($options, function ($country) use ($excludedCountries) {
                    return !in_array(mb_strtolower($country), $excludedCountries, true);
                }));
            }
            $html .= '<div class="mb-3">
                        <label class="form-label" for="' . $field->name . '">' . $fieldLabel . ' ' . $requiredText . '</label>
                        <select class="form-select" ' . $payment . ' ' . $required . ' name="' . $field->name . '" id="' . $field->name . $eid . '">
                            <option value="">Select country</option>';

            foreach ($options as $option) {
                $optionValue = (string) $option;
                $optionLabel = $optionValue === 'Kosovo' ? 'Kosovo*' : $optionValue;
                $html .= '<option value="' . e($optionValue) . '">' . e($optionLabel) . '</option>';
            }

            $html .= '</select>
                      </div>';
        }

        if ($field->input_type == 'textarea') {
            $html .= '<div class="mb-3">
                        <label class="form-label" for="' . $field->name . '">' . $fieldLabel . ' ' . $requiredText . '</label>
                        <textarea ' . $payment . ' ' . $required . ' class="form-control" name="' . $field->name . '" id="' . $field->name . $eid . '" rows="4"></textarea>
                      </div>';
        }

        if ($field->input_type == 'placeholder') {
            $html .= $field->predefined_content;
        }

        if ($field->input_type == 'file') {
            $html .= '<div class="mb-3">
                        <label for="' . $field->name . '" class="form-label">' . $fieldLabel . ' ' . $requiredText . '</label>
                        <small>' . $field->predefined_content . '</small>
                        <input type="file" name="' . $field->name . '" ' . $required . ' id="' . $field->name . '" class="form-control">
                        <small class="text-danger">' . $field->description . '</small>
                    </div>';
        }

        if ($field->input_type == 'activities') {
            $matrixOptions = registration_activity_options_matrix($field);
            $options = [];
            if ($matrixOptions) {
                $options = array_map(function ($item) {
                    return [
                        'value' => $item['value'],
                        'label' => $item['label'],
                        'short_desc' => $item['short_desc'] ?? '',
                        'fee_prices' => $item['fee_prices'] ?? [],
                    ];
                }, $matrixOptions['items']);
            }

            $html .= '<div id="' . $field->name . '" data-activity-required="' . ($field->required ? '1' : '0') . '">
                        <label>' . $fieldLabel . ' ' . $requiredText . ' ' . $field->price_text . ' </label>
                        <div id="' . $field->name . '-desc" style="font-size:14px">' . $field->description . '</div>';
            foreach ($options as $key => $option) {
                $optionValue = trim((string) ($option['value'] ?? ''));
                $optionLabel = trim((string) ($option['label'] ?? $optionValue));
                $optionLabelHtml = strip_tags($optionLabel, '<p><br><strong><b><em><i><u><a><ul><ol><li><span>');
                $optionShortDesc = trim((string) ($option['short_desc'] ?? ''));
                $feePrices = $option['fee_prices'] ?? [];
                $feePricesJson = is_array($feePrices) ? json_encode($feePrices) : '{}';
                if ($optionValue === '') {
                    continue;
                }
                $html .= '  <div class="form-check">
                                <input class="form-check-input" data-option-value="' . e($optionValue) . '" data-option-label="' . e($optionLabelHtml) . '" data-option-label-plain="' . e(strip_tags($optionLabelHtml)) . '" data-option-short-desc="' . e($optionShortDesc) . '" data-fee-prices=\'' . e((string) $feePricesJson) . '\' ' . $payment . ' type="checkbox" value="' . e($optionValue) . '" name="' . $field->name . '[]" id="' . $field->name . '-' . $key . $eid . '">
                                <label class="form-check-label" for="' . $field->name . '-' . $key . $eid . '">
                                    <span class="activity-option-label-text">' . $optionLabelHtml . '</span>' . ($optionShortDesc !== '' ? '<small class="d-block text-muted activity-option-short-desc">' . e($optionShortDesc) . '</small>' : '') . '
                                </label>
                            </div>';
            }
            $html .= '</div>';
        }

        if ($field->input_type == 'radio') {
            $matrixOptions = registration_activity_options_matrix($field);
            $options = [];
            if ($matrixOptions) {
                $options = array_map(function ($item) {
                    return [
                        'value' => $item['value'],
                        'label' => $item['label'],
                        'fee_prices' => $item['fee_prices'] ?? [],
                    ];
                }, $matrixOptions['items']);
            } else {
                $rawOptions = $field->getRawOriginal('options') ?: $field->options;
                if (is_array($rawOptions)) {
                    $rawList = $rawOptions;
                } else {
                    $parts = preg_split('/[\n,\|]+/', (string) $rawOptions);
                    $rawList = array_filter(array_map('trim', $parts ?: []), fn($option) => $option !== '');
                }

                foreach ($rawList as $option) {
                    $optionValue = stripcslashes(trim((string) $option, " \t\n\r\0\x0B\"'"));
                    $optionLabel = $optionValue;
                    if (str_contains($optionValue, ':')) {
                        [$optionValue, $optionLabel] = array_pad(explode(':', $optionValue, 2), 2, '');
                        $optionValue = stripcslashes(trim((string) $optionValue, " \t\n\r\0\x0B\"'"));
                        $optionLabel = stripcslashes(trim((string) $optionLabel, " \t\n\r\0\x0B\"'")) ?: $optionValue;
                    }

                    $options[] = [
                        'value' => registration_primary_text($optionValue),
                        'label' => registration_primary_text($optionLabel),
                        'fee_prices' => [],
                    ];
                }
            }

            if (empty($options)) {
                $defaults = ewdaRegistrationActivityFieldDefaultOptions($field->name);
                foreach ($defaults as $option) {
                    $option = stripcslashes(trim((string) $option, " \t\n\r\0\x0B\"'"));
                    $parts = array_map(fn($token) => trim((string) $token, " \t\n\r\0\x0B\"'"), explode(':', $option, 2));
                    $value = registration_primary_text((string) ($parts[0] ?? $option));
                    $label = registration_primary_text((string) ($parts[1] ?? $value));
                    $options[] = ['value' => $value, 'label' => $label, 'fee_prices' => []];
                }
            }
            $html .= '<div id="' . $field->name . '">
                        <label>' . $fieldLabel . ' ' . $requiredText . ' ' . $field->price_text . ' </label>
                        <div id="' . $field->name . '-desc" style="font-size:14px">' . $field->description . '</div>';
            foreach ($options as $key => $option) {
                $optionValue = registration_primary_text((string) ($option['value'] ?? ''));
                $optionLabel = registration_primary_text((string) ($option['label'] ?? $optionValue));
                $feePrices = $option['fee_prices'] ?? [];
                $feePricesJson = is_array($feePrices) ? json_encode($feePrices) : '{}';
                if ($optionValue == 'No') {
                    $payment = '';
                }
                $html .= '  <div class="form-check">
                                <input class="form-check-input" data-option-value="' . e($optionValue) . '" data-option-label="' . e($optionLabel) . '" data-fee-prices=\'' . e((string) $feePricesJson) . '\' ' . $payment . ' ' . $required . ' type="radio" value="' . e($optionValue) . '" name="' . $field->name . '" id="' . $field->name . '-' . $key . $eid . '">
                                <label class="form-check-label" for="' . $field->name . '-' . $key . $eid . '">
                                    ' . e($optionLabel) . '
                                </label>
                            </div>';
            }
            $html .= '</div>';
        }


        if ($field->input_type == 'checkbox') {
            $html .= '  <div class="form-check">
                            <input class="form-check-input" ' . $payment . ' ' . $required . ' type="checkbox" value="On" name="' . $field->name . '" id="' . $field->name . $eid . '">
                            <label class="form-check-label" for="' . $field->name . $eid . '">
                                ' . $fieldLabel . ' ' . $requiredText . ' ' . $paymentLabel . '  <br> ' . $field->description . '
                            </label>
                        </div>';
        }

        if ($field->input_type == 'radio-multi') {
            $matrixOptions = registration_activity_options_matrix($field);
            $options = [];
            if ($matrixOptions) {
                $options = array_map(function ($item) {
                    return [
                        'value' => $item['value'],
                        'label' => $item['label'],
                        'fee_prices' => $item['fee_prices'] ?? [],
                    ];
                }, $matrixOptions['items']);
            } else {
                $rawOptions = $field->getRawOriginal('options') ?: $field->options;
                $rawOptionsString = (string) $rawOptions;
                $decodedOptions = json_decode($rawOptionsString, true);
                if (is_string($decodedOptions)) {
                    $rawOptionsString = $decodedOptions;
                }
                $rawList = array_filter(array_map('trim', explode('|', $rawOptionsString)), fn($option) => $option !== '');
                foreach ($rawList as $option) {
                    $option = stripcslashes(trim((string) $option, " \t\n\r\0\x0B\"'"));
                    $data = array_map(fn($token) => trim((string) $token, " \t\n\r\0\x0B\"'"), explode(":", $option));
                    $oLabel = $data[0] ? $data[0] : $option;
                    $oValue = $data[0] ? $data[0] : $option;
                    if (count($data) > 1) {
                        $oLabel = $data[1];
                    }
                    $options[] = [
                        'value' => registration_primary_text($oValue),
                        'label' => registration_primary_text($oLabel),
                        'fee_prices' => [],
                    ];
                }
            }

            if (empty($options)) {
                $defaults = ewdaRegistrationActivityFieldDefaultOptions($field->name);
                foreach ($defaults as $option) {
                    $option = stripcslashes(trim((string) $option, " \t\n\r\0\x0B\"'"));
                    $parts = array_map(fn($token) => trim((string) $token, " \t\n\r\0\x0B\"'"), explode(':', $option, 2));
                    $value = registration_primary_text((string) ($parts[0] ?? $option));
                    $label = registration_primary_text((string) ($parts[1] ?? $value));
                    $options[] = ['value' => $value, 'label' => $label, 'fee_prices' => []];
                }
            }

            foreach ($options as $key => $option) {
                $oLabel = registration_primary_text((string) ($option['label'] ?? ''));
                $oValue = registration_primary_text((string) ($option['value'] ?? $oLabel));
                $feePrices = $option['fee_prices'] ?? [];
                $feePricesJson = is_array($feePrices) ? json_encode($feePrices) : '{}';
                $html .= '  <div class="form-check">
                            <input class="form-check-input" data-option-value="' . e($oValue) . '" data-option-label="' . e($oLabel) . '" data-fee-prices=\'' . e((string) $feePricesJson) . '\' ' . $payment . ' ' . $required . ' type="radio" value="' . e($oValue) . '" name="' . $field->name . '" id="' . $field->name . '-' . $key . $eid . '">
                            <label class="form-check-label" for="' . $field->name . '-' . $key . $eid . '">
                                ' . e($oLabel) . '
                            </label>
                        </div>';
            }
        }

        if ($field->input_type == 'checkbox-multi') {
            $rawOptions = $field->getRawOriginal('options') ?: $field->options;
            $rawOptionsString = (string) $rawOptions;
            $decodedOptions = json_decode($rawOptionsString, true);
            if (is_string($decodedOptions)) {
                $rawOptionsString = $decodedOptions;
            }
            $options = array_filter(array_map('trim', explode('|', $rawOptionsString)), fn($option) => $option !== '');
            $html .= '<div id="' . $field->name . '">
                        <label>' . $fieldLabel . ' ' . $requiredText . '</label>
                        <div style="font-size:14px">' . $field->description . '</div>';
            foreach ($options as $key => $option) {
                $option = stripcslashes(trim((string) $option, " \t\n\r\0\x0B\"'"));
                $data = array_map(fn($token) => trim((string) $token, " \t\n\r\0\x0B\"'"), explode(":", $option));
                $oLabel = $data[0] ? $data[0] : $option;
                $oValue = $data[0] ? $data[0] : $option;
                if (count($data) > 1) {
                    $oLabel = $data[1];
                }
                $oLabel = registration_primary_text($oLabel);
                $oValue = registration_primary_text($oValue);
                $html .= '  <div class="form-check">
                                <input class="form-check-input ch-multi" ' . $payment . ' ' . $required . ' type="checkbox" value="' . e($oValue) . '" name="' . $field->name . '" id="' . $field->name . '-' . $key . $eid . '">
                                <label class="form-check-label" for="' . $field->name . '-' . $key . $eid . '">
                                    ' . e($oLabel) . '
                                </label>
                            </div>';
            }
            $html .= '</div>';
        }

        if ($field->input_type == 'registration-fees-radio') {
            // Get all Registration Fees
            $registrationFees = RegistrationFee::all();
            $activePeriod = getCurrentRegistrationFeePeriod();
            $activePeriodLabel = $activePeriod['label'];
            $activePeriodEndDate = $activePeriod['end'];
            // Print Label for all fees
            $html .= '<label>' . $field->label . ' ' . $requiredText . '</label>';
            if ($activePeriodEndDate) {
                $html .= '<div class="mb-2">' . e('Choose the relevant ' . $activePeriodLabel . ' Registration Fee until ' . $activePeriodEndDate->format('F j, Y')) . '</div>';
            }
            foreach ($registrationFees as $key => $fee) {
                $registrationFieldsHtml = '';

                // Check is registration fee has additional fields in setup for them
                $feeSectionFields = collect($fee->sectionFields)->sortBy('position');

                // Render non-activities first.
                foreach ($feeSectionFields as $f) {
                    if (!$f->active || !$f->display_registration_view) {
                        continue;
                    }
                    if ($f->input_type === 'activities') {
                        continue;
                    }
                    $registrationFieldsHtml .= parseRegistrationFieldBootstrap($f->id, '-' . $fee->id);
                }
                // Render activities fields at the end.
                foreach ($feeSectionFields as $f) {
                    if (!$f->active || !$f->display_registration_view) {
                        continue;
                    }
                    if ($f->input_type !== 'activities') {
                        continue;
                    }
                    $registrationFieldsHtml .= parseRegistrationFieldBootstrap($f->id, '-' . $fee->id);
                }
                $periodLabel = $activePeriodLabel;
                $textValue = $fee->text_early;
                $textVatValue = $fee->text_early_vat;
                $price = $fee->price_early;
                $priceVat = $fee->price_early_vat;

                if ($activePeriodLabel === 'Late') {
                    $textValue = $fee->text_late;
                    $textVatValue = $fee->text_late_vat;
                    $price = $fee->price_late;
                    $priceVat = $fee->price_late_vat;
                } elseif ($activePeriodLabel === 'Regular') {
                    $textValue = $fee->text_regular;
                    $textVatValue = $fee->text_regular_vat;
                    $price = $fee->price_regular;
                    $priceVat = $fee->price_regular_vat;
                }

                $feeTitle = trim($fee->name . ' ' . $periodLabel . ' Registration Fee');
                $feeBaseName = registration_primary_text((string) $fee->name);
                $priceLine = formatRegistrationFeePriceLine((float) $price);
                $text = $feeTitle . ' - ' . $priceLine;
                $dataText = $text;
                $dataTextVat = $text;
                if (!$fee->has_payment) {
                    $text = $fee->name;
                }

                // Check is fee has payment and if have print one element if not another
                $subfieldsHtml = '';
                if (trim($registrationFieldsHtml) !== '') {
                    $subfieldsHtml = '<div id="registrationFeeFields-' . $fee->id . '" class="registration-fee-subfields d-none">
                                    ' . $registrationFieldsHtml . '
                                </div>';
                }

                if ($fee->has_payment && $textValue != '') {
                    $feeDescriptionHtml = $fee->description ? strip_tags((string) $fee->description, '<p><br><strong><b><em><i><u><a><ul><ol><li><span>') : '';
                    $html .= '<div class="form-check">
                                <input class="form-check-input" data-fee-base-name="' . e($feeBaseName) . '" data-text="' . e($dataText) . '" data-text-vat="' . e($dataTextVat) . '" data-price-vat="' . $priceVat . '" data-price="' . $price . '" ' . $required . ' value="' . $fee->id . '" type="radio" name="' . $field->name . '" id="registrationFee-' . $fee->id . '">
                                <label class="form-check-label" for="registrationFee-' . $fee->id . '">
                                    <div class="fw-bold">' . e($feeTitle) . '</div>
                                    <div>' . e($priceLine) . '</div>
                                    ' . ($feeDescriptionHtml !== '' ? '<div class="small text-muted">' . $feeDescriptionHtml . '</div>' : '') . '
                                </label>
                                ' . $subfieldsHtml . '
                            </div>';
                } else {
                    $feeDescriptionHtml = $fee->description ? strip_tags((string) $fee->description, '<p><br><strong><b><em><i><u><a><ul><ol><li><span>') : '';
                    $html .= ' <div class="form-check">
                                <input class="form-check-input" data-fee-base-name="' . e($feeBaseName) . '" ' . $required . ' value="' . $fee->id . '" type="radio" name="' . $field->name . '" id="registrationFee-' . $fee->id . '">
                                <label class="form-check-label" for="registrationFee-' . $fee->id . '">
                                    <div class="fw-bold">' . e($fee->name) . '</div>
                                    ' . ($feeDescriptionHtml !== '' ? '<div class="small text-muted">' . $feeDescriptionHtml . '</div>' : '') . '
                                </label>
                                ' . $subfieldsHtml . '
                            </div>';
                }
            }
        }

        // Payment options - Get all payment options from Database and create radio buttons to choose
        if ($field->input_type == 'payment-options') {
            $query = PaymentMethod::query();
            if (Schema::hasColumn('payment_methods', 'is_active')) {
                $query->where('is_active', true);
            }

            $paymentMethods = $query->get()->filter(function ($method) {
                if (empty($method->module) || $method->module === 'core') {
                    return true;
                }

                return module_active($method->module);
            });

            foreach ($paymentMethods as $key => $method) {
                $methodLabel = registration_primary_text($method->name);
                if (!empty($method->info)) {
                    $methodLabel .= ' - ' . registration_primary_text($method->info);
                }

                $html .= '  <div class="form-check">
                                <input class="form-check-input" ' . $required . ' value="' . $method->id . '" type="radio" name="payment_method_id" id="paymentMethod-' . $method->id . '">
                                <label class="form-check-label" for="paymentMethod-' . $method->id . '">
                                    ' . $methodLabel . '
                                </label>
                                <div id="methodDescription-' . $method->id . '" style="padding-top: 5px; padding-left: 10px; margin-bottom: 5px; opacity: 0.9;">
                                    ' . $method->description . '
                                </div>
                            </div>';
            }
        }

        return $html;
    }
}

if (!function_exists('getFieldValue')) {
    function getFieldValue($name, $registrationId)
    {
        $fieldValue = RegistrationSectionFieldValue::where('name', $name)->where('registration_id', $registrationId)->first();
        if ($fieldValue) {
            return $fieldValue->value;
        } else {
            return '';
        }
    }
}

if (!function_exists('registration_countries')) {
    function registration_countries()
    {
        return [
            'Afghanistan',
            'Albania',
            'Algeria',
            'Andorra',
            'Angola',
            'Antigua and Barbuda',
            'Argentina',
            'Armenia',
            'Australia',
            'Austria',
            'Azerbaijan',
            'Bahamas',
            'Bahrain',
            'Bangladesh',
            'Barbados',
            'Belarus',
            'Belgium',
            'Belize',
            'Benin',
            'Bhutan',
            'Bolivia',
            'Bosnia and Herzegovina',
            'Botswana',
            'Brazil',
            'Brunei',
            'Bulgaria',
            'Burkina Faso',
            'Burundi',
            'Cabo Verde',
            'Cambodia',
            'Cameroon',
            'Canada',
            'Central African Republic',
            'Chad',
            'Chile',
            'China',
            'Colombia',
            'Comoros',
            'Congo',
            'Costa Rica',
            'Croatia',
            'Cuba',
            'Cyprus',
            'Czech Republic',
            'Democratic Republic of the Congo',
            'Denmark',
            'Djibouti',
            'Dominica',
            'Dominican Republic',
            'Ecuador',
            'Egypt',
            'El Salvador',
            'Equatorial Guinea',
            'Eritrea',
            'Estonia',
            'Eswatini',
            'Ethiopia',
            'Fiji',
            'Finland',
            'France',
            'Gabon',
            'Gambia',
            'Georgia',
            'Germany',
            'Ghana',
            'Greece',
            'Grenada',
            'Guatemala',
            'Guinea',
            'Guinea-Bissau',
            'Guyana',
            'Haiti',
            'Honduras',
            'Hungary',
            'Iceland',
            'India',
            'Indonesia',
            'Iran',
            'Iraq',
            'Ireland',
            'Israel',
            'Italy',
            'Jamaica',
            'Japan',
            'Jordan',
            'Kazakhstan',
            'Kenya',
            'Kosovo',
            'Kiribati',
            'Kuwait',
            'Kyrgyzstan',
            'Laos',
            'Latvia',
            'Lebanon',
            'Lesotho',
            'Liberia',
            'Libya',
            'Liechtenstein',
            'Lithuania',
            'Luxembourg',
            'Madagascar',
            'Malawi',
            'Malaysia',
            'Maldives',
            'Mali',
            'Malta',
            'Marshall Islands',
            'Mauritania',
            'Mauritius',
            'Mexico',
            'Micronesia',
            'Moldova',
            'Monaco',
            'Mongolia',
            'Montenegro',
            'Morocco',
            'Mozambique',
            'Myanmar',
            'Namibia',
            'Nauru',
            'Nepal',
            'Netherlands',
            'New Zealand',
            'Nicaragua',
            'Niger',
            'Nigeria',
            'North Korea',
            'North Macedonia',
            'Norway',
            'Oman',
            'Pakistan',
            'Palau',
            'Palestine',
            'Panama',
            'Papua New Guinea',
            'Paraguay',
            'Peru',
            'Philippines',
            'Poland',
            'Portugal',
            'Qatar',
            'Romania',
            'Russia',
            'Rwanda',
            'Saint Kitts and Nevis',
            'Saint Lucia',
            'Saint Vincent and the Grenadines',
            'Samoa',
            'San Marino',
            'Sao Tome and Principe',
            'Saudi Arabia',
            'Senegal',
            'Serbia',
            'Seychelles',
            'Sierra Leone',
            'Singapore',
            'Slovakia',
            'Slovenia',
            'Solomon Islands',
            'Somalia',
            'South Africa',
            'South Korea',
            'South Sudan',
            'Spain',
            'Sri Lanka',
            'Sudan',
            'Suriname',
            'Sweden',
            'Switzerland',
            'Syria',
            'Taiwan',
            'Tajikistan',
            'Tanzania',
            'Thailand',
            'Timor-Leste',
            'Togo',
            'Tonga',
            'Trinidad and Tobago',
            'Tunisia',
            'Turkey',
            'Turkmenistan',
            'Tuvalu',
            'Uganda',
            'Ukraine',
            'United Arab Emirates',
            'United Kingdom',
            'United States',
            'Uruguay',
            'Uzbekistan',
            'Vanuatu',
            'Vatican City',
            'Venezuela',
            'Vietnam',
            'Yemen',
            'Zambia',
            'Zimbabwe',
        ];
    }
}

if (!function_exists('registration_excluded_countries')) {
    function registration_excluded_countries(?string $options): array
    {
        if (empty($options)) {
            return [];
        }

        $decoded = json_decode($options, true);
        if (is_array($decoded) && isset($decoded['excluded_countries']) && is_array($decoded['excluded_countries'])) {
            return array_values(array_unique(array_map(fn($country) => mb_strtolower(trim((string) $country)), $decoded['excluded_countries'])));
        }

        $parts = preg_split('/[\n,\|]+/', $options);
        if (!$parts) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map(fn($country) => mb_strtolower(trim((string) $country)), $parts))));
    }
}

if (!function_exists('formatRegistrationFeePriceLine')) {
    function formatRegistrationFeePriceLine(float $grossEur): string
    {
        $vatPercent = (float) get_option('registrations_vat_percent', 20);
        $exchangeRate = (float) get_option('eur_exchange', 120);
        $divider = 1 + ($vatPercent / 100);

        $netEur = $divider > 0 ? ($grossEur / $divider) : $grossEur;
        $vatEur = $grossEur - $netEur;

        $netRsd = $netEur * $exchangeRate;
        $vatRsd = $vatEur * $exchangeRate;
        $grossRsd = $grossEur * $exchangeRate;

        return number_format($netEur, 2, ',', '.') . ' €+VAT ' .
            number_format($vatEur, 2, ',', '.') . ' € = ' .
            number_format($grossEur, 2, ',', '.') . ' € (' .
            number_format($netRsd, 2, ',', '.') . ' RSD + PDV ' .
            number_format($vatRsd, 2, ',', '.') . ' RSD = ' .
            number_format($grossRsd, 2, ',', '.') . ' RSD)';
    }
}

if (!function_exists('ewdaRegistrationFeeActivityProfile')) {
    function ewdaRegistrationFeeActivityProfile(string $feeName): string
    {
        $normalized = mb_strtolower(trim($feeName));

        if (str_contains($normalized, 'local organizing committee')) {
            return 'local_organizing_committee';
        }

        if (str_contains($normalized, 'official guest')) {
            return 'official_guest';
        }

        if (str_contains($normalized, 'invited speaker')) {
            return 'invited_speaker';
        }

        if (str_contains($normalized, 'keynote speaker')) {
            return 'keynote_speaker';
        }

        if (str_contains($normalized, 'virtual student')) {
            return 'virtual_student';
        }

        if (str_contains($normalized, 'virtual participant')) {
            return 'virtual_participant';
        }

        if (str_contains($normalized, 'accompanying')) {
            return 'accompanying';
        }

        if (str_contains($normalized, 'student')) {
            return 'student_paid';
        }

        return 'participant_paid';
    }
}

if (!function_exists('ewdaRegistrationActivityProfilesByFeeId')) {
    function ewdaRegistrationActivityProfilesByFeeId(): array
    {
        return RegistrationFee::query()
            ->select('id', 'name')
            ->get()
            ->mapWithKeys(fn($fee) => [(string) $fee->id => ewdaRegistrationFeeActivityProfile($fee->name)])
            ->all();
    }
}

if (!function_exists('ewdaRegistrationActivityConfigurations')) {
    function ewdaRegistrationActivityConfigurations(): array
    {
        return [
            'participant_paid' => [
                'preconference_activities' => [
                    'network_workshop_participant' => ['label' => 'EWDA Network Workshop - Participant (35,00 EUR / 4.200,00 RSD)', 'price' => 35],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'inconference_activities' => [
                    'regional_workshop_participant' => ['label' => 'Regional Workshop for members from Regional Lower Income Countries - Participant (Included in Fee)', 'price' => 0],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'social_activities' => [
                    'welcome_reception' => ['label' => 'Welcome Reception in Garden Hall (Included in Fee)', 'price' => 0],
                    'gala_dinner' => ['label' => 'Gala Dinner (Included in Fee)', 'price' => 0],
                    'ewda_celebration' => ['label' => 'EWDA 40th Anniversary Celebration (Included in Fee)', 'price' => 0],
                    'dance_floorshow' => ['label' => 'Dance floor show and music in Lobby area (Included in Fee)', 'price' => 0],
                    'full_day_excursion_participant' => ['label' => 'Full Day Excursion - Participant (80,00 EUR / 9.600,00 RSD)', 'price' => 80],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
                'other_activities' => [
                    'mentor_program_interest' => ['label' => 'Mentor Program Interest', 'price' => 0],
                    'charity_auction_item' => ['label' => 'Charity Auction Item', 'price' => 0],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
            ],
            'student_paid' => [
                'preconference_activities' => [
                    'student_wildlife_workshop' => ['label' => 'Student Wildlife Workshop (30,00 EUR / 3.600,00 RSD)', 'price' => 30],
                    'network_workshop_student' => ['label' => 'EWDA Network Workshop - Student (24,00 EUR / 2.880,00 RSD)', 'price' => 24],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
                'inconference_activities' => [
                    'regional_workshop_student' => ['label' => 'Regional Workshop for members from Regional Lower Income Countries - Student (Included in Fee)', 'price' => 0],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'social_activities' => [
                    'welcome_reception' => ['label' => 'Welcome Reception in Garden Hall (Included in Fee)', 'price' => 0],
                    'gala_dinner' => ['label' => 'Gala Dinner (Included in Fee)', 'price' => 0],
                    'ewda_celebration' => ['label' => 'EWDA 40th Anniversary Celebration (Included in Fee)', 'price' => 0],
                    'dance_floorshow' => ['label' => 'Dance floor show and music in Lobby area (Included in Fee)', 'price' => 0],
                    'student_mentor_mixer' => ['label' => 'Student and Mentor Mixer (Included in Fee)', 'price' => 0],
                    'full_day_excursion_student' => ['label' => 'Full Day Excursion - Student (60,00 EUR / 7.200,00 RSD)', 'price' => 60],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
                'other_activities' => [
                    'charity_auction_item' => ['label' => 'Charity Auction Item', 'price' => 0],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
            ],
            'virtual_participant' => [
                'preconference_activities' => [
                    'network_workshop_participant_online' => ['label' => 'Network Workshop - Participant Online (20,00 EUR / 2.400,00 RSD)', 'price' => 20],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'inconference_activities' => [
                    'regional_workshop_participant_online' => ['label' => 'Regional Workshop for members from Regional Lower Income Countries - Participant Online (30,00 EUR / 3.600,00 RSD)', 'price' => 30],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'social_activities' => [],
                'other_activities' => [
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
            ],
            'virtual_student' => [
                'preconference_activities' => [
                    'student_wildlife_workshop_online' => ['label' => 'Student Wildlife Workshop Online (20,00 EUR / 2.400,00 RSD)', 'price' => 20],
                    'network_workshop_student_online' => ['label' => 'Network Workshop Student Online (15,00 EUR / 1.800,00 RSD)', 'price' => 15],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
                'inconference_activities' => [
                    'regional_workshop_student_online' => ['label' => 'Regional Workshop for members from Regional Lower Income Countries - Student Online (20,00 EUR / 2.400,00 RSD)', 'price' => 20],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'social_activities' => [],
                'other_activities' => [
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
            ],
            'accompanying' => [
                'preconference_activities' => [],
                'inconference_activities' => [],
                'social_activities' => [
                    'welcome_reception' => ['label' => 'Welcome Reception in Garden Hall (Included in Fee)', 'price' => 0],
                    'gala_dinner' => ['label' => 'Gala Dinner (Included in Fee)', 'price' => 0],
                    'ewda_celebration' => ['label' => 'EWDA 40th Anniversary Celebration (Included in Fee)', 'price' => 0],
                    'dance_floorshow' => ['label' => 'Dance floor show and music in Lobby area (Included in Fee)', 'price' => 0],
                    'full_day_excursion_participant' => ['label' => 'Full Day Excursion - Participant (80,00 EUR / 9.600,00 RSD)', 'price' => 80],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
                'other_activities' => [],
            ],
            'keynote_speaker' => [
                'preconference_activities' => [
                    'network_workshop_participant' => ['label' => 'EWDA Network Workshop - Participant (Free of Charge)', 'price' => 0],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'inconference_activities' => [
                    'regional_workshop_participant' => ['label' => 'Regional Workshop for members from Regional Lower Income Countries - Participant (Included in Fee)', 'price' => 0],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'social_activities' => [
                    'welcome_reception' => ['label' => 'Welcome Reception in Garden Hall (Free of Charge)', 'price' => 0],
                    'gala_dinner' => ['label' => 'Gala Dinner (Free of Charge)', 'price' => 0],
                    'ewda_celebration' => ['label' => 'EWDA 40th Anniversary Celebration (Free of Charge)', 'price' => 0],
                    'dance_floorshow' => ['label' => 'Dance floor show and music in Lobby area (Free of Charge)', 'price' => 0],
                    'full_day_excursion_participant' => ['label' => 'Full Day Excursion - Participant (80,00 EUR / 9.600,00 RSD)', 'price' => 80],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
                'other_activities' => [
                    'charity_auction_item' => ['label' => 'Charity Auction Item', 'price' => 0],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
            ],
            'invited_speaker' => [
                'preconference_activities' => [
                    'network_workshop_participant' => ['label' => 'EWDA Network Workshop - Participant (Free of Charge)', 'price' => 0],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'inconference_activities' => [
                    'regional_workshop_participant' => ['label' => 'Regional Workshop for members from Regional Lower Income Countries - Participant (Free of Charge)', 'price' => 0],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'social_activities' => [
                    'welcome_reception' => ['label' => 'Welcome Reception in Garden Hall (Free of Charge)', 'price' => 0],
                    'gala_dinner' => ['label' => 'Gala Dinner (Free of Charge)', 'price' => 0],
                    'ewda_celebration' => ['label' => 'EWDA 40th Anniversary Celebration (Free of Charge)', 'price' => 0],
                    'dance_floorshow' => ['label' => 'Dance floor show and music in Lobby area (Free of Charge)', 'price' => 0],
                    'full_day_excursion_participant' => ['label' => 'Full Day Excursion - Participant (80,00 EUR / 9.600,00 RSD)', 'price' => 80],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
                'other_activities' => [
                    'charity_auction_item' => ['label' => 'Charity Auction Item', 'price' => 0],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
            ],
            'official_guest' => [
                'preconference_activities' => [
                    'network_workshop_participant' => ['label' => 'EWDA Network Workshop - Participant (Free of Charge)', 'price' => 0],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'inconference_activities' => [
                    'regional_workshop_participant' => ['label' => 'Regional Workshop for members from Regional Lower Income Countries - Participant (Free of Charge)', 'price' => 0],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'social_activities' => [
                    'welcome_reception' => ['label' => 'Welcome Reception in Garden Hall (Free of Charge)', 'price' => 0],
                    'gala_dinner' => ['label' => 'Gala Dinner (Free of Charge)', 'price' => 0],
                    'ewda_celebration' => ['label' => 'EWDA 40th Anniversary Celebration (Free of Charge)', 'price' => 0],
                    'dance_floorshow' => ['label' => 'Dance floor show and music in Lobby area (Free of Charge)', 'price' => 0],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
                'other_activities' => [],
            ],
            'local_organizing_committee' => [
                'preconference_activities' => [
                    'network_workshop_participant' => ['label' => 'EWDA Network Workshop - Participant (Free of Charge)', 'price' => 0],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'inconference_activities' => [
                    'regional_workshop_participant' => ['label' => 'Regional Workshop for members from Regional Lower Income Countries - Participant (Free of Charge)', 'price' => 0],
                    'not_interested' => ['label' => 'Not interested', 'price' => 0],
                ],
                'social_activities' => [
                    'welcome_reception' => ['label' => 'Welcome Reception in Garden Hall (Free of Charge)', 'price' => 0],
                    'student_mentor_mixer' => ['label' => 'Student and Mentor Mixer (Free of Charge)', 'price' => 0],
                    'gala_dinner' => ['label' => 'Gala Dinner (Free of Charge)', 'price' => 0],
                    'ewda_celebration' => ['label' => 'EWDA 40th Anniversary Celebration (Free of Charge)', 'price' => 0],
                    'dance_floorshow' => ['label' => 'Dance floor show and music in Lobby area (Free of Charge)', 'price' => 0],
                    'full_day_excursion_participant' => ['label' => 'Full Day Excursion - Participant (Free of Charge)', 'price' => 0],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
                'other_activities' => [
                    'charity_auction_item' => ['label' => 'Charity Auction Item', 'price' => 0],
                    'none_of_above' => ['label' => 'None of above', 'price' => 0],
                ],
            ],
        ];
    }
}

if (!function_exists('ewdaRegistrationActivityFieldDefaultOptions')) {
    function ewdaRegistrationActivityFieldDefaultOptions(string $fieldName): array
    {
        $commonDefaults = [
            'letter_of_invitation' => ['Yes', 'No'],
            'letter_invitation' => ['Yes', 'No'],
            'invitation_letter' => ['Yes', 'No'],
            'dietary_requirements' => ['None', 'Vegan', 'Vegetarian', 'Allergies', 'Other'],
            'dietary_requirement' => ['None', 'Vegan', 'Vegetarian', 'Allergies', 'Other'],
            'dietary' => ['None', 'Vegan', 'Vegetarian', 'Allergies', 'Other'],
        ];

        if (isset($commonDefaults[$fieldName])) {
            return $commonDefaults[$fieldName];
        }

        if (!in_array($fieldName, ['preconference_activities', 'inconference_activities', 'social_activities', 'other_activities'], true)) {
            return [];
        }

        $configs = ewdaRegistrationActivityConfigurations();
        $options = [];

        foreach ($configs as $profileConfig) {
            foreach ($profileConfig[$fieldName] ?? [] as $value => $meta) {
                $label = trim((string) ($meta['label'] ?? $value));
                if (!isset($options[$value])) {
                    $options[$value] = $value . ':' . $label;
                }
            }
        }

        return array_values($options);
    }
}

if (!function_exists('registration_primary_text')) {
    function registration_primary_text(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        if (str_contains($value, '/')) {
            [$left] = explode('/', $value, 2);
            return trim((string) $left);
        }

        return $value;
    }
}

if (!function_exists('registration_activity_options_matrix')) {
    function registration_activity_options_matrix(?RegistrationSectionField $field): ?array
    {
        if (!$field) {
            return null;
        }

        $rawSetup = $field->getRawOriginal('setup') ?: $field->setup;
        $rawOptions = $field->getRawOriginal('options') ?: $field->options;

        $candidates = $field->input_type === 'activities' ? [$rawSetup] : [$rawSetup, $rawOptions];
        $decoded = null;

        foreach ($candidates as $candidate) {
            if (is_string($candidate)) {
                if (trim($candidate) === '') {
                    continue;
                }
                $tryDecoded = json_decode($candidate, true);
                if (is_string($tryDecoded)) {
                    $tryDecoded = json_decode($tryDecoded, true);
                }
                if (is_array($tryDecoded) && isset($tryDecoded['items']) && is_array($tryDecoded['items'])) {
                    $decoded = $tryDecoded;
                    break;
                }
            } elseif (is_array($candidate) && isset($candidate['items']) && is_array($candidate['items'])) {
                $decoded = $candidate;
                break;
            }
        }

        if (!is_array($decoded) || !isset($decoded['items']) || !is_array($decoded['items'])) {
            return null;
        }

        $itemsMap = [];
        foreach ($decoded['items'] as $item) {
            if (!is_array($item)) {
                continue;
            }

            $value = trim((string) ($item['value'] ?? ''));
            if ($value === '') {
                continue;
            }

            $label = trim((string) ($item['label'] ?? $value));
            $key = $value;
            $itemShortDesc = trim((string) ($item['short_desc'] ?? $item['shortDesc'] ?? $item['short_label'] ?? ''));
            $itemPositionRaw = $item['position'] ?? null;
            $itemPosition = ($itemPositionRaw === '' || $itemPositionRaw === null) ? null : (int) $itemPositionRaw;
            if (!isset($itemsMap[$key])) {
                $itemsMap[$key] = [
                    'value' => $value,
                    'label' => $label !== '' ? $label : $value,
                    'short_desc' => $itemShortDesc,
                    'position' => $itemPosition,
                    'fee_prices' => [],
                    'fee_positions' => [],
                ];
            }
            if ($itemsMap[$key]['short_desc'] === '') {
                $itemsMap[$key]['short_desc'] = $itemShortDesc;
            }
            if ($itemsMap[$key]['position'] === null && $itemPosition !== null) {
                $itemsMap[$key]['position'] = $itemPosition;
            } elseif ($itemsMap[$key]['position'] !== null && $itemPosition !== null) {
                $itemsMap[$key]['position'] = min((int) $itemsMap[$key]['position'], $itemPosition);
            }

            $feePricesRaw = $item['fee_prices'] ?? null;
            if (is_array($feePricesRaw)) {
                foreach ($feePricesRaw as $feeId => $priceValue) {
                    $feeKey = trim((string) $feeId);
                    if ($feeKey === '') {
                        continue;
                    }
                    $itemsMap[$key]['fee_prices'][$feeKey] = ($priceValue === '' || $priceValue === null) ? null : (float) $priceValue;
                    $positionValue = $item['fee_positions'][$feeKey] ?? $item['position'] ?? null;
                    $itemsMap[$key]['fee_positions'][$feeKey] = ($positionValue === '' || $positionValue === null) ? null : (int) $positionValue;
                }
                continue;
            }

            $displayOn = $item['display_on'] ?? [];
            if (is_array($displayOn) && !empty($displayOn)) {
                $priceValue = $item['price'] ?? null;
                $positionValue = $item['position'] ?? null;
                foreach ($displayOn as $displayFeeId) {
                    $feeId = trim((string) $displayFeeId);
                    if ($feeId === '') {
                        continue;
                    }
                    $itemsMap[$key]['fee_prices'][$feeId] = ($priceValue === '' || $priceValue === null) ? null : (float) $priceValue;
                    $itemsMap[$key]['fee_positions'][$feeId] = ($positionValue === '' || $positionValue === null) ? null : (int) $positionValue;
                }
                continue;
            }

            $feeId = $item['registration_fee_id'] ?? $item['registrationFeeId'] ?? null;
            $feeId = trim((string) $feeId);
            if ($feeId === '') {
                continue;
            }

            $priceValue = $item['price'] ?? null;
            $itemsMap[$key]['fee_prices'][$feeId] = ($priceValue === '' || $priceValue === null) ? null : (float) $priceValue;
            $positionValue = $item['position'] ?? null;
            $itemsMap[$key]['fee_positions'][$feeId] = ($positionValue === '' || $positionValue === null) ? null : (int) $positionValue;
        }

        $items = array_values($itemsMap);
        if (empty($items)) {
            return null;
        }

        usort($items, function (array $a, array $b): int {
            $aPos = isset($a['position']) && $a['position'] !== null ? (int) $a['position'] : PHP_INT_MAX;
            $bPos = isset($b['position']) && $b['position'] !== null ? (int) $b['position'] : PHP_INT_MAX;
            if ($aPos !== $bPos) {
                return $aPos <=> $bPos;
            }

            return strcmp((string) ($a['label'] ?? ''), (string) ($b['label'] ?? ''));
        });

        return ['items' => $items];
    }
}

if (!function_exists('registration_field_value_label')) {
    function registration_field_value_label(?RegistrationSectionField $field, ?string $storedValue): string
    {
        $storedValue = trim((string) $storedValue);
        if ($storedValue === '') {
            return '';
        }

        $rawOptions = null;
        if ($field) {
            $rawOptions = $field->getRawOriginal('options') ?: $field->options;
        }

        $optionsList = [];
        $matrixOptions = registration_activity_options_matrix($field);
        if ($matrixOptions) {
            foreach ($matrixOptions['items'] as $item) {
                $optionsList[] = $item['value'] . ':' . $item['label'];
            }
        }

        if (empty($optionsList) && $field && $field->input_type !== 'activities' && is_array($rawOptions)) {
            $optionsList = $rawOptions;
        } else if (empty($optionsList) && $field && $field->input_type !== 'activities') {
            $rawOptionsString = (string) $rawOptions;
            $decodedOptions = json_decode($rawOptionsString, true);
            if (is_array($decodedOptions)) {
                $optionsList = $decodedOptions;
            } elseif (is_string($decodedOptions)) {
                $rawOptionsString = $decodedOptions;
            }

            if (empty($optionsList) && $rawOptionsString !== '') {
                $parts = preg_split('/[\n,\|]+/', $rawOptionsString);
                $optionsList = array_filter(array_map('trim', $parts ?: []), fn($option) => $option !== '');
            }
        }

        if (empty($optionsList) && $field && $field->input_type !== 'activities') {
            $optionsList = ewdaRegistrationActivityFieldDefaultOptions($field->name);
        }

        $optionMap = [];
        if ($field && $field->input_type === 'activities' && $matrixOptions) {
            foreach ($matrixOptions['items'] as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $value = trim((string) ($item['value'] ?? ''));
                if ($value === '') {
                    continue;
                }
                $labelRaw = trim((string) ($item['label'] ?? $value));
                $label = trim(strip_tags($labelRaw));
                $optionMap[$value] = $label !== '' ? $label : $value;
            }
            $valueParts = preg_split('/[\n,\|]+/', $storedValue);
            $valueParts = array_filter(array_map(fn($item) => trim((string) $item, " \t\n\r\0\x0B\"'"), $valueParts ?: []), fn($item) => $item !== '');
        } else {
            foreach ($optionsList as $option) {
                $option = stripcslashes(trim((string) $option, " \t\n\r\0\x0B\"'"));
                if ($option === '') {
                    continue;
                }

                $value = $option;
                $label = $option;
                if (str_contains($option, ':')) {
                    [$value, $label] = array_pad(explode(':', $option, 2), 2, '');
                }

                $value = registration_primary_text(trim((string) $value));
                $label = registration_primary_text(trim((string) $label ?: (string) $value));
                if ($value !== '') {
                    $optionMap[$value] = $label;
                }
            }

            $valueParts = preg_split('/[\n,\|]+/', $storedValue);
            $valueParts = array_filter(array_map(fn($item) => registration_primary_text(trim((string) $item, " \t\n\r\0\x0B\"'")), $valueParts ?: []), fn($item) => $item !== '');
        }

        $resolvedLabels = array_map(function ($value) use ($optionMap) {
            return $optionMap[$value] ?? $value;
        }, $valueParts);

        return implode(', ', $resolvedLabels);
    }
}

if (!function_exists('registration_parse_field_options')) {
    function registration_parse_field_options(?RegistrationSectionField $field): array
    {
        if (!$field) {
            return [];
        }

        $rawOptions = $field->getRawOriginal('options') ?: $field->options;
        $optionsList = [];
        $matrixOptions = registration_activity_options_matrix($field);
        if ($matrixOptions) {
            foreach ($matrixOptions['items'] as $item) {
                $optionsList[] = $item['value'] . ':' . $item['label'];
            }
        }

        if (empty($optionsList) && $field->input_type !== 'activities' && is_array($rawOptions)) {
            $optionsList = $rawOptions;
        } else if (empty($optionsList) && $field->input_type !== 'activities') {
            $rawOptionsString = (string) $rawOptions;
            $decodedOptions = json_decode($rawOptionsString, true);

            if (is_array($decodedOptions)) {
                $optionsList = $decodedOptions;
            } elseif (is_string($decodedOptions)) {
                $rawOptionsString = $decodedOptions;
            }

            if (empty($optionsList) && $rawOptionsString !== '') {
                $parts = preg_split('/[\n,\|]+/', $rawOptionsString);
                $optionsList = array_filter(array_map('trim', $parts ?: []), fn($option) => $option !== '');
            }
        }

        if (empty($optionsList) && $field->input_type !== 'activities') {
            $optionsList = ewdaRegistrationActivityFieldDefaultOptions($field->name);
        }

        $parsed = [];
        foreach ($optionsList as $option) {
            $option = stripcslashes(trim((string) $option, " \t\n\r\0\x0B\"'"));
            if ($option === '') {
                continue;
            }

            $value = $option;
            $label = $option;
            if (str_contains($option, ':')) {
                [$value, $label] = array_pad(explode(':', $option, 2), 2, '');
            }

            $value = registration_primary_text(trim((string) $value, " \t\n\r\0\x0B\"'"));
            $label = registration_primary_text(trim((string) ($label ?: $value), " \t\n\r\0\x0B\"'"));

            if ($value === '') {
                continue;
            }

            $parsed[] = [
                'value' => $value,
                'label' => $label !== '' ? $label : $value,
            ];
        }

        return $parsed;
    }
}

if (!function_exists('getCurrentRegistrationFeePeriod')) {
    function getCurrentRegistrationFeePeriod(): array
    {
        $currentDate = Carbon::today();
        $earlyStartDate = get_option('registrations_early_start_date') ? Carbon::create(get_option('registrations_early_start_date'))->startOfDay() : null;
        $earlyEndDate = get_option('registrations_early_end_date') ? Carbon::create(get_option('registrations_early_end_date'))->startOfDay() : null;
        $regularStartDate = get_option('registrations_regular_start_date') ? Carbon::create(get_option('registrations_regular_start_date'))->startOfDay() : null;
        $regularEndDate = get_option('registrations_regular_end_date') ? Carbon::create(get_option('registrations_regular_end_date'))->startOfDay() : null;
        $lateStartDate = get_option('registrations_late_start_date') ? Carbon::create(get_option('registrations_late_start_date'))->startOfDay() : null;
        $lateEndDate = get_option('registrations_late_end_date') ? Carbon::create(get_option('registrations_late_end_date'))->startOfDay() : null;
        $eventDate = get_option('event_date') ? Carbon::create(get_option('event_date'))->startOfDay() : null;
        $effectiveLateEndDate = $lateEndDate ?: $eventDate;

        $isWithinRange = function (Carbon $date, ?Carbon $start, ?Carbon $end): bool {
            if (!$start && !$end) {
                return false;
            }
            if ($start && $date->lt($start)) {
                return false;
            }
            if ($end && $date->gt($end)) {
                return false;
            }
            return true;
        };

        if ($isWithinRange($currentDate, $lateStartDate, $effectiveLateEndDate)) {
            return ['label' => 'Late', 'end' => $effectiveLateEndDate];
        }

        if ($isWithinRange($currentDate, $regularStartDate, $regularEndDate)) {
            return ['label' => 'Regular', 'end' => $regularEndDate ?: ($lateStartDate ? $lateStartDate->copy()->subDay() : $effectiveLateEndDate)];
        }

        if ($isWithinRange($currentDate, $earlyStartDate, $earlyEndDate)) {
            return ['label' => 'Early', 'end' => $earlyEndDate];
        }

        // Fallback for setups with only start dates.
        if ($lateStartDate && $currentDate->gte($lateStartDate)) {
            return ['label' => 'Late', 'end' => $effectiveLateEndDate];
        }

        if ($regularStartDate && $currentDate->gte($regularStartDate)) {
            return ['label' => 'Regular', 'end' => $regularEndDate ?: ($lateStartDate ? $lateStartDate->copy()->subDay() : $effectiveLateEndDate)];
        }

        return ['label' => 'Early', 'end' => $earlyEndDate ?: ($regularStartDate ? $regularStartDate->copy()->subDay() : ($lateStartDate ? $lateStartDate->copy()->subDay() : $effectiveLateEndDate))];
    }
}

if (!function_exists('parseInvoiceTemplate')) {
    function parseInvoiceTemplate($html, $registrationId)
    {
        $registration = Registration::find($registrationId);
        return preg_replace_callback('/\[\$(\w+(-\w+)*)\]/', function ($matches) use ($registration) {
            $variable = $matches[1];
            $normalized = strtolower(str_replace('-', '_', $variable));
            $formatDeadline = static function ($deadline, string $locale = 'sr'): string {
                if (!$deadline) {
                    return '';
                }

                try {
                    $date = Carbon::parse($deadline);
                    return $locale === 'en' ? $date->format('F j,Y') : $date->format('d.m.Y.');
                } catch (\Throwable $e) {
                    return (string) $deadline;
                }
            };

            $periodDeadlineMap = [
                'early_payment_deadline' => get_option('registrations_early_payment_deadline', '2026-05-31'),
                'regular_payment_deadline' => get_option('registrations_regular_payment_deadline', '2026-07-31'),
                'late_payment_deadline' => get_option('registrations_late_payment_deadline', '2026-09-15'),
            ];

            if (in_array($normalized, ['payment_deadline_sr', 'current_payment_deadline_sr', 'payment_deadline_en', 'current_payment_deadline_en'], true)) {
                $currentPeriod = strtolower((string) (getCurrentRegistrationFeePeriod()['label'] ?? 'early'));
                $currentDeadline = $periodDeadlineMap[$currentPeriod . '_payment_deadline'] ?? null;
                $locale = str_ends_with($normalized, '_en') ? 'en' : 'sr';
                return $formatDeadline($currentDeadline, $locale);
            }

            if (in_array($normalized, ['payment_deadline', 'current_payment_deadline'], true)) {
                $currentPeriod = strtolower((string) (getCurrentRegistrationFeePeriod()['label'] ?? 'early'));
                $currentDeadline = $periodDeadlineMap[$currentPeriod . '_payment_deadline'] ?? null;
                return $formatDeadline($currentDeadline, 'sr');
            }

            if (array_key_exists($normalized, $periodDeadlineMap)) {
                $deadline = $periodDeadlineMap[$normalized];
                return $formatDeadline($deadline, 'sr');
            }

            if (strpos($variable, 'r-') === 0) {
                $attribute = str_replace('-', '_', substr($variable, 2));
                $value = (string) ($registration->$attribute ?? '');

                if ($attribute === 'payment_text') {
                    return registration_format_payment_summary_html($value);
                }

                return $value;
            }

            return getFieldValue($variable, $registration->id);
        }, $html);
    }
}

if (!function_exists('registration_split_payment_summary_lines')) {
    function registration_split_payment_summary_lines(string $text): array
    {
        $parts = [];
        $buffer = '';
        $depth = 0;
        $length = mb_strlen($text, 'UTF-8');

        for ($i = 0; $i < $length; $i++) {
            $char = mb_substr($text, $i, 1, 'UTF-8');

            if ($char === '(') {
                $depth++;
                $buffer .= $char;
                continue;
            }

            if ($char === ')') {
                $depth = max(0, $depth - 1);
                $buffer .= $char;
                continue;
            }

            $prevChar = $i > 0 ? mb_substr($text, $i - 1, 1, 'UTF-8') : '';
            $nextChar = $i < ($length - 1) ? mb_substr($text, $i + 1, 1, 'UTF-8') : '';
            $isSpacedPlus = $char === '+' && preg_match('/\s/u', $prevChar) && preg_match('/\s/u', $nextChar);
            $remainingText = $i < ($length - 1) ? trim((string) mb_substr($text, $i + 1, null, 'UTF-8')) : '';
            $startsWithVatPdv = preg_match('/^(VAT|PDV)\b/ui', $remainingText) === 1;

            if ($isSpacedPlus && $depth === 0 && !$startsWithVatPdv) {
                $part = trim($buffer);
                if ($part !== '') {
                    $parts[] = $part;
                }
                $buffer = '';
                continue;
            }

            $buffer .= $char;
        }

        $part = trim($buffer);
        if ($part !== '') {
            $parts[] = $part;
        }

        return !empty($parts) ? $parts : [trim($text)];
    }
}

if (!function_exists('registration_format_payment_summary_html')) {
    function registration_format_payment_summary_html(string $paymentSummary): string
    {
        $decoded = html_entity_decode(
            html_entity_decode($paymentSummary, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $lines = registration_split_payment_summary_lines($decoded);
        $escapedLines = array_map(fn($line) => '&bull; ' . e($line), $lines);

        return implode('<br>', $escapedLines);
    }
}

if (!function_exists('parseMembershipEmailTemplate')) {
    function parseMembershipEmailTemplate($html, $membershipId)
    {
        $membership = Membership::find($membershipId);
        return preg_replace_callback('/\[\$(\w+(-\w+)*)\]/', function ($matches) use ($membership) {
            $variable = $matches[1];
            $normalized = strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $variable));
            $normalized = str_replace('-', '_', $normalized);

            if (strpos($normalized, 'r_') === 0) {
                $attribute = substr($normalized, 2);
                return $membership->$attribute ?? '';
            }

            if ($membership->country == 'Serbia' || $membership->country == 'Srbija') {
                if ($normalized === 'payment_method' && $membership->payment_method == 'bank') {
                    return "Uplata na račun u banci";
                }
            } else {
                if ($normalized === 'payment_method' && $membership->payment_method == 'bank') {
                    return "Payment to bank account";
                }
            }

            if ($normalized === 'payment_date' || $normalized === 'paid_at') {
                return $membership->paid_at ? Carbon::parse($membership->paid_at)->format('d.m.Y') : '';
            }

            return $membership->$variable ?? $membership->$normalized ?? ''; // Dinamičan pristup atributu
        }, $html);
    }
}
