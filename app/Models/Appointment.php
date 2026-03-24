<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_name',
        'department',
        'appointment_time',
        'status',
        'contact_number',
        'email',
        'notes',
        'is_mobile',
        'source',
    ];
}