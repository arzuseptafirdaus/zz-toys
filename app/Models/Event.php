<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
   protected $fillable = [
    'badge',
    'title',
    'description',
    'image',
    'button_text',
    'button_link',
    'is_active',
];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}