<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationSectionFieldValue extends Model
{
    protected $fillable = ['name', 'registration_id', 'registration_section_field_id', 'value'];

    public function baseField()
    {
        return $this->hasOne(RegistrationSectionField::class, 'id', 'registration_section_field_id')/* ->where('registration_section_field_id', $this->id) */;
    }
}
