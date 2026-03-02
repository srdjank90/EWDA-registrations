<?php

namespace App\Exports;

use App\Models\Membership;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MembershipExport implements FromQuery, WithHeadings, ShouldAutoSize, WithMapping
{
    protected $filters;

    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = Membership::query();

        // Apply filters as in your index method
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['date_from']) && !empty($this->filters['date_to'])) {
            $query->whereBetween('created_at', [$this->filters['date_from'] . ' 00:00:00', $this->filters['date_to'] . ' 23:59:59']);
        }
        if (!empty($this->filters['paid_from']) && !empty($this->filters['paid_to'])) {
            $query->whereBetween('paid_at', [$this->filters['paid_from'] . ' 00:00:00', $this->filters['paid_to'] . ' 23:59:59']);
        }

        if (!empty($this->filters['search'])) {
            $searchTerm = $this->filters['search'];
            $query->orWhere('key', 'like', '%' . $searchTerm . '%')
                ->orWhere('first_name', 'like', '%' . $searchTerm . '%')
                ->orWhere('last_name', 'like', '%' . $searchTerm . '%')
                ->orWhere('country', 'like', '%' . $searchTerm . '%');
        }

        return $query;
    }

    public function headings(): array
    {
        // Set the CSV header row
        return [
            'ID',
            'Price EUR',
            'Price RSD',
            'First Name',
            'Last Name',
            'Institution',
            'PIB',
            'License number',
            'Address',
            'City',
            'Postal Code',
            'Country',
            'Phone',
            'Email',
            'Status',
            'Paid At',
            'Created At',
        ];
    }

    public function map($registration): array
    {

        return [
            $registration->id,
            $registration->formatted_price,
            $registration->formatted_price_rsd,
            $registration->first_name ?? '',
            $registration->last_name ?? '',
            $registration->institution ?? '',
            $registration->pib ?? '',
            $registration->register_number ?? '',
            $registration->address,
            $registration->city,
            $registration->postal_code,
            $registration->country,
            $registration->phone,
            $registration->email,
            $registration->status,
            $registration->paid_at,
            $registration->created_at,
        ];
    }
}
