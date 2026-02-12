<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationSection extends Model
{
    protected $fillable = [
        'selector',
        'name',
        'description',
        'settings',
        'is_initial_visible',
        'position',
        'show_name',
        'show_description',
        'conditions_js'
    ];

    public function fields()
    {
        return $this->hasMany(RegistrationSectionField::class)->orderBy('position', 'asc');
    }
}
