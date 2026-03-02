<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'description',
        'version',
        'logo',
        'folder',
        'is_active',
        'installed_at',
        'last_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'installed_at' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }
}

