<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdiProfile extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'missions' => 'array',
            'great_values' => 'array',
            'governance_pillars' => 'array',
            'social_links' => 'array',
            'pmb_info' => 'array',
            'quick_links' => 'array',
        ];
    }
}