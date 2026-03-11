<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffBooking extends Model
{
    protected $fillable = [
        'company_name', 'contact_name', 'email', 'phone',
        'service_type', 'location', 'start_date', 'workers_needed',
        'requirements', 'status'
    ];

    protected $casts = [
        'start_date' => 'date',
    ];
}
