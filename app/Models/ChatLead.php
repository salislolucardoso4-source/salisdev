<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatLead extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_name',
        'contact_info',
        'project_interest',
        'conversation_summary',
        'status',
    ];
}
