<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_code',
        'full_name',
        'email',
        'phone',
        'gender',
        'birth_date',
        'address',
        'identity_number',
        'concert_name',
        'ticket_type',
        'price',
        'status',
        'checked_in_at',
    ];
}
