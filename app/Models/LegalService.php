<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalService extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'requirements',
        'schedule',
        'contact_info',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
