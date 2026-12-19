<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// A message sent by a visitor from the Contact form
class Message extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
    ];

    // Turn read_at into a date object
    protected $casts = [
        'read_at' => 'datetime',
    ];
}
