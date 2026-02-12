<?php

namespace App\Exports;

use App\Models\Registration;
use App\Models\RegistrationFee;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RegistrationsExport implements FromQuery, WithHeadings, ShouldAutoSize, WithMapping
{
    protected $filters;

    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = Registration::query();

        // Apply filters as in your index method
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['date_from']) && !empty($this->filters['date_to'])) {
            $query->whereBetween('created_at', [$this->filters['date_from'] . ' 00:00:00', $this->filters['date_to'] . ' 23:59:59']);
        }

        if (!empty($this->filters['search'])) {
            $searchTerm = $this->filters['search'];
            $query->where(function ($query) use ($searchTerm) {
                $query->orWhere('key', 'like', '%' . $searchTerm . '%')
                    ->orWhereHas('sectionFieldValues', function ($subQuery) use ($searchTerm) {
                        $subQuery->where('field_value', 'like', '%' . $searchTerm . '%');
                    });
            });
        }

        return $query;
    }

    public function headings(): array
    {
        // Set the CSV header row
        return [
            'ID',
            'Key',
            'Price EUR',
            'Price RSD',
            'First Name',
            'Last Name',
            'License Number',
            'Email',
            'Registration Fee',
            'Student Card',
            'Student Card 2',
            'Daily Ticket 1',
            'Daily Ticket 2',
            'Payment Text',
            'Payment Method',
            'Institution',
            'Vat',
            'Address',
            'City',
            'Postal Code',
            'Country',
            'Phone',
            'Dietary Requirements',
            'Allergy Note',
            'Payment Type',
            'Sponsor Name',
            'Sponsor Vat',
            'Sponsor Address',
            'Sponsor City',
            'Sponsor Zip',
            'Sponsor Country',
            'Sponsor Phone',
            'Sponsor Email',
            'Payment Method',
            'Status',
            'Created At',
        ];
    }

    function splitIgnoringPlusInBrackets($text)
    {
        $result = [];
        $currentSegment = '';
        $bracketDepth = 0; // Praćenje nivoa zagrada

        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];

            // Praćenje otvaranja i zatvaranja zagrada
            if ($char === '(') {
                $bracketDepth++;
            } elseif ($char === ')') {
                $bracketDepth--;
            }

            // Proveri "+" samo ako nije unutar zagrada
            if ($char === '+' && $bracketDepth === 0) {
                $result[] = trim($currentSegment);
                $currentSegment = '';
            } else {
                $currentSegment .= $char;
            }
        }

        // Dodaj poslednji segment
        if (trim($currentSegment) !== '') {
            $result[] = trim($currentSegment);
        }

        return $result;
    }

    function checkStrings(array $strings, string $search, string $price): string
    {
        foreach ($strings as $string) {
            if (strpos($string, $search) !== false) {
                if (strpos($string, 'FREE') !== false) {
                    return 'FREE';
                }
                return $price;
            }
        }
        return '';
    }

    public function map($registration): array
    {
        $paymentItems = $this->splitIgnoringPlusInBrackets($registration->payment_text);

        // Add dynamic attributes to the registration
        $dynamicAttributes = $registration->getDynamicAttributes();

        foreach ($dynamicAttributes as $key => $value) {
            $registration->{$key} = $value;
        }

        $registrationFee = '';
        $regFee = RegistrationFee::find($registration->registration_fee_id);
        if ($regFee) {
            $registrationFee = $regFee->name;
        }

        // Map the data for each row in CSV
        return [
            $registration->id,
            $registration->key,
            $registration->formatted_price,
            $registration->formatted_price_rsd,
            $registration->first_name ?? '',
            $registration->last_name ?? '',
            $registration->registration_number ?? '',
            $registration->email ?? '',
            $registrationFee,
            $registration->student_card ?? '',
            $registration->student_card_2 ?? '',
            $registration->daily_ticket_1 ?? '',
            $registration->daily_ticket_2 ?? '',
            $registration->payment_text,
            $registration->payment_method_type,
            $registration->institution ?? '',
            $registration->vat ?? '',
            $registration->address ?? '',
            $registration->city ?? '',
            $registration->postal_code ?? '',
            $registration->country ?? '',
            $registration->phone ?? '',
            $registration->dietary_requirements ?? '',
            $registration->allergy_notes ?? '',
            $registration->payment_type ?? '',
            $registration->sponsor_name ?? '',
            $registration->sponsor_vat ?? '',
            $registration->sponsor_address ?? '',
            $registration->sponsor_city ?? '',
            $registration->sponsor_zip ?? '',
            $registration->sponsor_country ?? '',
            $registration->sponsor_phone ?? '',
            $registration->sponsor_email ?? '',
            $registration->payment_method ?? '',
            $registration->status,
            $registration->created_at,
        ];
    }
}
