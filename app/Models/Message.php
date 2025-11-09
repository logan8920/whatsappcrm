<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillables = [
        'message',
        'file',
        'messageType',
        'number',
        'created_at',
        'updated_at',
    ];
}
