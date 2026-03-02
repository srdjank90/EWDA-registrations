<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationSectionField extends Model
{
    protected $fillable = [
        'registration_section_id',
        'name',
        'label',
        'placeholder',
        'info',
        'required',
        'description',
        'has_payment',
        'price',
        'price_text',
        'price_vat',
        'price_text_vat',
        'class',
        'input_type',
        'options',
        'setup',
        'predefined_content',
        'conditions_js',
        'position',
        'for_fees',
        'display_registration_view',
        'active'
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function fees()
    {
        return $this->belongsToMany(RegistrationFee::class, 'registration_fee_field');
    }

    public function fieldValues()
    {
        return $this->hasMany(RegistrationSectionFieldValue::class);
    }
}
