<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatLog extends Model
{
    protected $fillable = ['session_id', 'visitor_message', 'ai_reply', 'detected_topic', 'mode', 'ip_address'];
}
