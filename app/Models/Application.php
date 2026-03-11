<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'job_listing_id', 'first_name', 'last_name', 'email',
        'phone', 'message', 'cv_path', 'status'
    ];

    public function job()
    {
        return $this->belongsTo(JobListing::class, 'job_listing_id');
    }
}
