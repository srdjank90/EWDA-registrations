<?php

namespace App\Notifications\Registration;

use App\Models\PaymentMethod;
use App\Models\Registration;
use App\Models\RegistrationFee;
use App\Models\RegistrationSectionFieldValue;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;

class BankRegistrationNotification extends Notification
{
    use Queueable;

    protected $registrationId;

    /**
     * Create a new notification instance.
     */
    public function __construct($registrationId)
    {
        $this->registrationId = $registrationId;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $registration = Registration::findOrFail($this->registrationId);
        $eventName = get_option('app_name', 'Event');
        $paymentMethod = PaymentMethod::find($registration->payment_method_id);
        $country = getFieldValue('country', $this->registrationId);

        $registrationFee = null;
        $registrationFeeValue = RegistrationSectionFieldValue::where('name', 'registration_fee_id')->where('registration_id', $this->registrationId)->first();
        if (isset($registrationFeeValue->value)) {
            $registrationFee = RegistrationFee::findOrFail($registrationFeeValue->value);
        }

        $fieldValues = RegistrationSectionFieldValue::with('baseField')->where('registration_id', $this->registrationId)->get();

        $summaryHtml = '';
        if ($country == 'Serbia' || $country == 'Srbija') {
            $summaryHtml .= '<h2>Rezime registracije</h2>';
        } else {
            $summaryHtml .= '<h2>Registration Summary</h2>';
        }

        // Print all registration populated fields
        $title = "";
        $name = "";
        $regularSummaryRows = [];
        $activitySummaryRows = [];
        // Print all registration populated fields
        foreach ($fieldValues as $value) {
            if ($value->name == 'title') {
                $title = $value->value;
            }
            if ($value->name == 'first_name') {
                $name .= $value->value;
            }
            if ($value->name == 'last_name') {
                $name .= ' ' . $value->value;
            }
            if ($value->name != 'payment_method' && $value->name != 'registration_fee_id') {
                $exp = array_map('trim', explode("/", (string) optional($value->baseField)->label));
                $engV = $exp[0] ?? (string) $value->name;
                $serV = $exp[1] ?? $engV;
                $expValue = explode("/", $value->value);
                if (count($expValue) == 2) {
                    $valueEng = $expValue[0];
                    $valueSrb = $expValue[1];
                } else {
                    $valueEng = $expValue[0];
                    $valueSrb = $expValue[0];
                }
                if (str_contains($value->value, 'https://',) || str_contains($value->value, 'http://')) {
                    $valueEng = '<a href="' . $value->value . '">' . $value->value . '</a>';
                    $valueSrb = '<a href="' . $value->value . '">' . $value->value . '</a>';
                }

                $isActivityField = optional($value->baseField)->input_type === 'activities'
                    || in_array($value->name, ['preconference_activities', 'inconference_activities', 'social_activities', 'other_activities'], true)
                    || str_contains($value->name, 'activity');

                $isSerbian = $country == 'Serbia' || $country == 'Srbija';
                if ($isActivityField) {
                    $activityItems = $this->resolveActivityItems($value, $isSerbian);
                    $activityLabel = $this->localizeSummaryLabel($isSerbian ? $serV : $engV, $isSerbian);
                    $singleValueFallback = $isSerbian ? $valueSrb : $valueEng;

                    if (count($activityItems) >= 1) {
                        $rowHtml = '<p><b>' . e($activityLabel) . '</b>:</p>' . $this->buildActivityListHtml($activityItems);
                    } else {
                        $activitySingleValue = $activityItems[0] ?? $singleValueFallback;
                        $rowHtml = '<p><b>' . e($activityLabel) . '</b>:</p>' . $this->buildActivityListHtml([$activitySingleValue]);
                    }
                } elseif ($isSerbian) {
                    $fieldLabel = $this->localizeSummaryLabel($serV, true);
                    $rowHtml = '<p><b>' . e($fieldLabel) . '</b>: ' . $valueSrb . '</p>';
                } else {
                    $fieldLabel = $this->localizeSummaryLabel($engV, false);
                    $rowHtml = '<p><b>' . e($fieldLabel) . '</b>: ' . $valueEng . '</p>';
                }

                if ($isActivityField) {
                    $activitySummaryRows[] = $rowHtml;
                } else {
                    $regularSummaryRows[] = $rowHtml;
                }
            }
        }

        if (!empty($regularSummaryRows)) {
            $summaryHtml .= implode('', $regularSummaryRows);
        }

        // Print registration summary and price
        if ($paymentMethod && $paymentMethod->name && $paymentMethod->name !== '') {
            if ($paymentMethod == '') {
                $paymentMethod = 'Free/Besplatno';
            }
            $patmentMethod = array_map('trim', explode("/", (string) $paymentMethod->name));
            $paymentMethodEng = $patmentMethod[0] ?? '';
            $paymentMethodSrb = $patmentMethod[1] ?? $paymentMethodEng;
            if ($country == 'Serbia' || $country == 'Srbija') {
                $summaryHtml .= '<p><b>Način plaćanja</b>: ' . $paymentMethodSrb . '</p>';
            } else {
                $summaryHtml .= '<p><b>Payment Method</b>: ' . $paymentMethodEng . '</p>';
            }
        }
        // Print registration fee
        if (isset($registrationFee) && $registrationFee->name && $registrationFee->name !== '') {
            $fee = array_map('trim', explode('|', (string) $registrationFee->name));
            $feeEng = $fee[0] ?? '';
            $feeSrb = $fee[1] ?? $feeEng;
            if ($country == 'Serbia' || $country == 'Srbija') {
                $summaryHtml .= '<p><b>Kotizacija</b>: ' . $feeSrb . '</p>';
            } else {
                $summaryHtml .= '<p><b>Registration Fee</b>: ' . $feeEng . '</p>';
            }
        }

        if (!empty($activitySummaryRows)) {
            $summaryHtml .= implode('', $activitySummaryRows);
        }

        // Print payment text
        if ($registration->payment_text && $registration->payment_text !== '') {
            $paymentSummaryHtml = registration_format_payment_summary_html((string) $registration->payment_text);
            if ($country == 'Serbia' || $country == 'Srbija') {
                $summaryHtml .= '<p><b>Rezime plaćanja</b>:</p><div style="margin: 0 0 12px 0;">' . $paymentSummaryHtml . '</div>';
            } else {
                $summaryHtml .= '<p><b>Payments summary</b>:</p><div style="margin: 0 0 12px 0;">' . $paymentSummaryHtml . '</div>';
            }
        }
        // Print price
        if ($registration->price && $registration->price !== '') {
            if ($country == 'Serbia' || $country == 'Srbija') {
                $summaryHtml .= '<p><b>Cena</b>: ' . number_format($registration->price_rsd, 2) . get_option('price_rsd_sign') . '</p>';
            } else {
                $summaryHtml .= '<p><b>Price</b>: ' . number_format($registration->price, 2) . get_option('price_eur_sign') . '</p>';
            }
        }

        $confirmationTemplate = '';
        if ($country == 'Serbia' || $country == 'Srbija') {
            $confirmationTemplate = get_option('bank_invoice_confirmation_rs_html', '');
        } else {
            $confirmationTemplate = get_option('bank_invoice_confirmation_html', '');
        }

        if (!empty($confirmationTemplate)) {
            $confirmationTemplate = str_replace(
                ['[$registration_summary]', '[$registration_id]', '[$full_name]', '[$title]', '[$name]'],
                [$summaryHtml, $registration->key, trim($title . ' ' . $name), $title, $name],
                $confirmationTemplate
            );

            if ($country == 'Serbia' || $country == 'Srbija') {
                return (new MailMessage)
                    ->subject($eventName . ' potvrda registracije')
                    ->greeting(' ')
                    ->salutation(new HtmlString(' '))
                    ->line(new HtmlString($confirmationTemplate));
            }

            return (new MailMessage)
                ->subject($eventName . ' registration confirmation')
                ->greeting(' ')
                ->salutation(new HtmlString(' '))
                ->line(new HtmlString($confirmationTemplate));
        }

        if ($country == 'Serbia' || $country == 'Srbija') {
            return (new MailMessage)
                ->subject($eventName . ' potvrda registracije')
                ->greeting($eventName . ' 2026 POTVRDA REGISTRACIJE')
                ->line('Poštovani/a ' . $title . " " . $name)
                ->line('Hvala Vam na registraciji!')
                ->line('Vaš ID kod registracije je: ' . $registration->key)
                ->line('Predračun sa podacima za plaćanje automatski je poslat na e-mail adresu koju ste uneli.')
                ->salutation(new HtmlString(
                    'Srdačan pozdrav, <br>
                ' . e($eventName) . ' 2026 tim
                '
                ))
                ->line(new HtmlString($summaryHtml));
        } else {
            return (new MailMessage)
                ->subject($eventName . ' registration confirmation')
                ->greeting($eventName . ' 2026 REGISTRATION CONFIRMATION')
                ->line('Dear ' . $title . " " . $name)
                ->line('Thank You for registering!')
                ->line('Your Registration ID code is: ' . $registration->key)
                ->line('A Proforma Invoice with payment details is automatically sent to the email address you provided.')
                ->salutation(new HtmlString(
                    'King regards, <br>
                ' . e($eventName) . ' 2026 team
                '
                ))
                ->line(new HtmlString($summaryHtml));
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }

    private function resolveActivityItems(RegistrationSectionFieldValue $fieldValue, bool $isSerbian): array
    {
        $rawValue = trim((string) $fieldValue->value, " \t\n\r\0\x0B\"'");

        $optionMap = [];
        $matrixOptions = registration_activity_options_matrix($fieldValue->baseField);
        if ($matrixOptions) {
            foreach ($matrixOptions['items'] as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $optionValue = trim((string) ($item['value'] ?? ''));
                if ($optionValue === '') {
                    continue;
                }

                $labelRaw = trim(strip_tags((string) ($item['label'] ?? $optionValue)));
                if ($labelRaw === '') {
                    $labelRaw = $optionValue;
                }
                $labelRaw = html_entity_decode(
                    html_entity_decode($labelRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                    ENT_QUOTES | ENT_HTML5,
                    'UTF-8'
                );

                $labelParts = array_map('trim', explode('/', $labelRaw, 2));
                $labelEn = $labelParts[0] ?? $labelRaw;
                $labelSr = $labelParts[1] ?? $labelEn;

                $optionMap[$optionValue] = [
                    'en' => $labelEn,
                    'sr' => $labelSr,
                ];
            }
        }

        if ($rawValue === '') {
            return [];
        }

        if (isset($optionMap[$rawValue])) {
            return [$isSerbian ? $optionMap[$rawValue]['sr'] : $optionMap[$rawValue]['en']];
        }

        $rawSelections = preg_split('/[\n\|]+/', $rawValue);
        $rawSelections = array_values(array_filter(array_map(
            fn($item) => trim((string) $item, " \t\n\r\0\x0B\"'"),
            $rawSelections ?: []
        ), fn($item) => $item !== ''));

        if (count($rawSelections) === 1 && str_contains($rawSelections[0], ',')) {
            $commaParts = array_values(array_filter(array_map(
                fn($item) => trim((string) $item, " \t\n\r\0\x0B\"'"),
                explode(',', $rawSelections[0])
            ), fn($item) => $item !== ''));

            $allPartsAreKnownOptions = !empty($commaParts) && !empty($optionMap)
                && count(array_filter($commaParts, fn($part) => isset($optionMap[$part]))) === count($commaParts);

            if ($allPartsAreKnownOptions) {
                $rawSelections = $commaParts;
            } else {
                $matchedLabels = $this->extractActivityLabelsFromRawText($rawSelections[0], $optionMap, $isSerbian);
                if (count($matchedLabels) > 1) {
                    return $matchedLabels;
                }
                $rawSelections = [$rawSelections[0]];
            }
        }

        $resolved = [];
        foreach ($rawSelections as $selection) {
            if (isset($optionMap[$selection])) {
                $resolved[] = $isSerbian ? $optionMap[$selection]['sr'] : $optionMap[$selection]['en'];
                continue;
            }

            $selectionParts = array_map('trim', explode('/', $selection, 2));
            $selectionEn = $selectionParts[0] ?? $selection;
            $selectionSr = $selectionParts[1] ?? $selectionEn;
            $resolved[] = $isSerbian ? $selectionSr : $selectionEn;
        }

        return array_values(array_filter(array_map('trim', $resolved), fn($item) => $item !== ''));
    }

    private function extractActivityLabelsFromRawText(string $rawText, array $optionMap, bool $isSerbian): array
    {
        $decodedRawText = html_entity_decode(
            html_entity_decode($rawText, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );
        $normalizedRawText = preg_replace('/\s+/u', ' ', trim($decodedRawText));
        if (!is_string($normalizedRawText) || $normalizedRawText === '') {
            return [];
        }

        $matches = [];
        foreach ($optionMap as $labels) {
            $label = trim((string) ($isSerbian ? ($labels['sr'] ?? '') : ($labels['en'] ?? '')));
            if ($label === '') {
                continue;
            }

            $decodedLabel = html_entity_decode(
                html_entity_decode($label, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            );
            $normalizedLabel = preg_replace('/\s+/u', ' ', trim($decodedLabel));
            if (!is_string($normalizedLabel) || $normalizedLabel === '') {
                continue;
            }

            $position = mb_stripos($normalizedRawText, $normalizedLabel, 0, 'UTF-8');
            if ($position === false) {
                continue;
            }

            $matches[] = [
                'label' => $decodedLabel,
                'pos' => (int) $position,
                'len' => mb_strlen($normalizedLabel, 'UTF-8'),
            ];
        }

        if (empty($matches)) {
            return [];
        }

        usort($matches, function ($a, $b) {
            if ($a['pos'] !== $b['pos']) {
                return $a['pos'] <=> $b['pos'];
            }

            return $b['len'] <=> $a['len'];
        });

        $orderedLabels = [];
        $lastEnd = -1;
        foreach ($matches as $match) {
            $label = $match['label'];
            $start = (int) $match['pos'];
            $end = $start + (int) $match['len'];

            if ($start < $lastEnd) {
                continue;
            }

            if (!in_array($label, $orderedLabels, true)) {
                $orderedLabels[] = $label;
                $lastEnd = $end;
            }
        }

        return $orderedLabels;
    }

    private function buildActivityListHtml(array $items): string
    {
        $listItems = array_map(
            fn($item) => '<li style="margin: 0 0 4px 0;">' . e((string) $item) . '</li>',
            $items
        );

        return '<ul style="margin: 6px 0 12px 22px; padding: 0;">' . implode('', $listItems) . '</ul>';
    }

    private function localizeSummaryLabel(string $label, bool $isSerbian): string
    {
        $label = trim($label);
        if ($label === '' || !$isSerbian) {
            return $label;
        }

        $map = [
            'title' => 'Titula',
            'first name' => 'Ime',
            'last name' => 'Prezime',
            'full name' => 'Ime i prezime',
            'name' => 'Ime i prezime',
            'email' => 'E-mail',
            'personal email address' => 'Lična e-mail adresa',
            'personal email address confirm' => 'Potvrda lične e-mail adrese',
            'phone' => 'Telefon',
            'mobile phone' => 'Mobilni telefon',
            'institution' => 'Institucija',
            'organization' => 'Organizacija',
            'country' => 'Država',
            'city' => 'Grad',
            'postal code' => 'Poštanski broj',
            'zip' => 'Poštanski broj',
            'address' => 'Adresa',
            'dietary requirements' => 'Posebni zahtevi u ishrani',
            'dietary requirements if applicable' => 'Posebni zahtevi u ishrani (ako postoje)',
            'letter of invitation' => 'Pozivno pismo',
            'invoice data' => 'Podaci za račun',
            'company' => 'Kompanija',
            'pib' => 'PIB',
            'payment type' => 'Način plaćanja',
            'pre-conference activities' => 'Predkonferencijske aktivnosti',
            'in-conference activities' => 'Konferencijske aktivnosti',
            'social activities' => 'Društvene aktivnosti',
            'other activities' => 'Ostale aktivnosti',
        ];

        $normalized = mb_strtolower(trim(preg_replace('/\s+/u', ' ', strip_tags($label))));
        $normalized = preg_replace('/\s*\(.*$/u', '', $normalized);
        $normalized = preg_replace('/[?]+/u', '', (string) $normalized);
        $normalized = trim((string) $normalized);

        return $map[$normalized] ?? $label;
    }
}
