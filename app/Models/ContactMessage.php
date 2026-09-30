<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'contact',
        'subject',
        'message',
        'status',
        'admin_note',
    ];

}