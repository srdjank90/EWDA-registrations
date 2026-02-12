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
        $required = $field->required ? 'required' : '';
        $requiredText = $field->required ? '' : '';
        $payment = '';
        $paymentLabel = '';
        if ($field->has_payment) {
            $payment = ' data-price="' . $field->price . '" data-price-vat="' . $field->price_vat . '" data-price-text="' . $field->label . ' - ' . $field->price_text . '" data-price-text-vat="' . $field->label . ' - ' . $field->price_text_vat . '" ';
            $paymentLabel = $field->price_text;
        }

        if ($field->input_type == 'text') {

            $html .= '<div class="mb-3">
                        <label class="form-label" for="' . $field->name . '">' . $field->label . ' ' . $requiredText . '</label>
                        <input  type="text" ' . $payment . ' ' . $required . ' class="form-control" name="' . $field->name . '" id="' . $field->name . $eid . '" />
                      </div>';
        }

        if ($field->input_type == 'hidden') {
            $html .= '<input type="hidden" ' . $payment . ' ' . $required . ' class="form-control" name="' . $field->name . '" id="' . $field->name . $eid . '" />';
        }

        if ($field->input_type == 'email') {
            $html .= '<div class="mb-3">
                        <label class="form-label" for="' . $field->name . '">' . $field->label . ' ' . $requiredText . '</label>
                        <input type="email" ' . $payment . ' ' . $required . ' class="form-control" name="' . $field->name . '" id="' . $field->name . $eid . '" />
                      </div>';
        }

        if ($field->input_type == 'dropdown') {
            $options = explode('|', $field->options);
            $html .= '<div class="mb-3">
                        <label class="form-label" for="' . $field->name . '">' . $field->label . ' ' . $requiredText . '</label>
                        <select class="form-select" ' . $payment . ' ' . $required . ' type="text" name="' . $field->name . '" id="' . $field->name . $eid . '">
                            <option value="">Select</option>';


            foreach ($options as $option) {
                $html .= '<option value="' . $option . '">' . $option . '</option>';
            }

            $html .=    '</select>
                      </div>';
        }

        if ($field->input_type == 'placeholder') {
            $html .= $field->predefined_content;
        }

        if ($field->input_type == 'file') {
            $html .= '<div class="mb-3">
                        <label for="' . $field->name . '" class="form-label">' . $field->label . ' ' . $requiredText . '</label>
                        <small>' . $field->predefined_content . '</small>
                        <input type="file" name="' . $field->name . '" ' . $required . ' id="' . $field->name . '" class="form-control">
                        <small class="text-danger">' . $field->description . '</small>
                    </div>';
        }

        if ($field->input_type == 'radio') {
            $options = explode(',', $field->options);
            $html .= '<div id="' . $field->name . '">
                        <label>' . $field->label . ' ' . $requiredText . ' ' . $field->price_text . ' </label>
                        <div id="' . $field->name . '-desc" style="font-size:14px">' . $field->description . '</div>';
            foreach ($options as $key => $option) {
                if ($option == 'No') {
                    $payment = '';
                }
                $html .= '  <div class="form-check">
                                <input class="form-check-input" ' . $payment . ' ' . $required . ' type="radio" value="' . $option . '" name="' . $field->name . '" id="' . $field->name . '-' . $key . $eid . '">
                                <label class="form-check-label" for="' . $field->name . '-' . $key . $eid . '">
                                    ' . $option . '
                                </label>
                            </div>';
            }
            $html .= '</div>';
        }


        if ($field->input_type == 'checkbox') {
            $html .= '  <div class="form-check">
                            <input class="form-check-input" ' . $payment . ' ' . $required . ' type="checkbox" value="On" name="' . $field->name . '" id="' . $field->name . $eid . '">
                            <label class="form-check-label" for="' . $field->name . $eid . '">
                                ' . $field->label . ' ' . $requiredText . ' ' . $paymentLabel . '  <br> ' . $field->description . '
                            </label>
                        </div>';
        }

        if ($field->input_type == 'radio-multi') {

            $options = explode('|', $field->options);
            foreach ($options as $key => $option) {
                $data = explode(":", $option);
                $oLabel = $data[0] ? $data[0] : $option;
                $oValue = $data[0] ? $data[0] : $option;
                if (count($data) > 1) {
                    $oLabel = $data[1];
                }
                $html .= '  <div class="form-check">
                            <input class="form-check-input" ' . $payment . ' ' . $required . ' type="radio" value="' . $oValue . '" name="' . $field->name . '" id="' . $field->name . '-' . $key . $eid . '">
                            <label class="form-check-label" for="' . $field->name . '-' . $key . $eid . '">
                                ' . $oLabel . '
                            </label>
                        </div>';
            }
        }

        if ($field->input_type == 'checkbox-multi') {
            $options = explode('|', $field->options);
            $html .= '<div id="' . $field->name . '">
                        <label>' . $field->label . ' ' . $requiredText . '</label>
                        <div style="font-size:14px">' . $field->description . '</div>';
            foreach ($options as $key => $option) {
                $data = explode(":", $option);
                $oLabel = $data[0] ? $data[0] : $option;
                $oValue = $data[0] ? $data[0] : $option;
                if (count($data) > 1) {
                    $oLabel = $data[1];
                }
                $html .= '  <div class="form-check">
                                <input class="form-check-input ch-multi" ' . $payment . ' ' . $required . ' type="checkbox" value="' . $oValue . '" name="' . $field->name . '" id="' . $field->name . '-' . $key . $eid . '">
                                <label class="form-check-label" for="' . $field->name . '-' . $key . $eid . '">
                                    ' . $oLabel . '
                                </label>
                            </div>';
            }
            $html .= '</div>';
        }

        if ($field->input_type == 'registration-fees-radio') {
            // Get all Registration Fees
            $registrationFees = RegistrationFee::all();
            // Print Label for all fees
            $html .= '<label>' . $field->label . ' ' . $requiredText . '</label>';
            foreach ($registrationFees as $key => $fee) {
                $registrationFieldsHtml = '';

                // Check is registration fee has additional fields in setup for them
                foreach ($fee->sectionFields as $f) {
                    $registrationFieldsHtml .= parseRegistrationFieldBootstrap($f->id, '-' . $fee->id);
                }
                $text = $fee->name . ' (Early) - ' . $fee->text_early;
                $dataText = $fee->name . ' (Early) - ' . $fee->text_early;
                $dataTextVat = $fee->name . ' (Early) - ' . $fee->text_early_vat;
                $price = $fee->price_early;
                $priceVat = $fee->price_early_vat;

                // Get the current date
                $currentDate = Carbon::now();
                // Define the date to compare against
                $lateDate = Carbon::create(get_option('registrations_late_start_date'));
                if ($currentDate->gt($lateDate)) {
                    $text = $fee->name . ' (Late) - ' . $fee->text_late;
                    $dataText = $fee->name . '(Late) - ' . $fee->text_late;
                    $dataTextVat = $fee->name . '(Late) - ' . $fee->text_late_vat;
                    $price = $fee->price_late;
                    $priceVat = $fee->price_late_vat;
                }
                if (!$fee->has_payment) {
                    $text = $fee->name;
                }

                // Check is fee has payment and if have print one element if not another
                if ($fee->has_payment && $fee->text_early != '') {
                    $html .= '<div class="form-check">
                                <input class="form-check-input" data-text="' . $dataText . '" data-text-vat="' . $dataTextVat . '" data-price-vat="' . $priceVat . '" data-price="' . $price . '" ' . $required . ' value="' . $fee->id . '" type="radio" name="' . $field->name . '" id="registrationFee-' . $fee->id . '">
                                <label class="form-check-label" for="registrationFee-' . $fee->id . '">
                                    ' . $text . '
                                </label>
                                <div id="registrationFeeFields-' . $fee->id . '" class="d-none">
                                    ' . $registrationFieldsHtml . '
                                </div>
                            </div>';
                } else {
                    $html .= ' <div class="form-check">
                                <input class="form-check-input" ' . $required . ' value="' . $fee->id . '" type="radio" name="' . $field->name . '" id="registrationFee-' . $fee->id . '">
                                <label class="form-check-label" for="registrationFee-' . $fee->id . '">
                                    ' . $text . '
                                </label>
                                <div id="registrationFeeFields-' . $fee->id . '" class="d-none">
                                    ' . $registrationFieldsHtml . '
                                </div>
                            </div>';
                }
            }
        }

        // Payment options - Get all payment options from Database and create radio buttons to choose
        if ($field->input_type == 'payment-options') {
            $paymentMethods = PaymentMethod::all();

            foreach ($paymentMethods as $key => $method) {
                $html .= '  <div class="form-check">
                                <input class="form-check-input" ' . $required . ' value="' . $method->id . '" type="radio" name="payment_method_id" id="paymentMethod-' . $method->id . '">
                                <label class="form-check-label" for="paymentMethod-' . $method->id . '">
                                    ' . $method->name . ': ' . $method->info . '
                                </label>
                                <div id="methodDescription-' . $method->id . '" class="d-none">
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

if (!function_exists('parseInvoiceTemplate')) {
    function parseInvoiceTemplate($html, $registrationId)
    {
        $registration = Registration::find($registrationId);
        return preg_replace_callback('/\[\$(\w+(-\w+)*)\]/', function ($matches) use ($registration) {
            $variable = $matches[1];

            if (strpos($variable, 'r-') === 0) {
                $attribute = substr($variable, 2);
                return $registration->$attribute ?? '';
            }

            return getFieldValue($variable, $registration->id);
        }, $html);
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
