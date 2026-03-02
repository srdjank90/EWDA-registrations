<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationFee extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price_early',
        'text_early',
        'price_early_vat',
        'text_early_vat',
        'price_regular',
        'text_regular',
        'price_regular_vat',
        'text_regular_vat',
        'price_late',
        'text_late',
        'price_late_vat',
        'text_late_vat',
        'conditions_js',
        'has_payment'
    ];

    public function sectionFields()
    {
        return $this->belongsToMany(RegistrationSectionField::class, 'registration_fee_field', 'registration_fee_id', 'registration_field_id');
    }
}
