<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'location', 'duration_start', 'duration_end',
        'experience', 'working_hours', 'schedule', 'sector',
        'staff_min', 'staff_max', 'employer_name', 'is_featured', 'is_active'
    ];

    protected $casts = [
        'duration_start' => 'date',
        'duration_end' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function getStaffRangeAttribute(): string
    {
        if ($this->staff_min === $this->staff_max) {
            return (string) $this->staff_min;
        }
        return $this->staff_min . ' - ' . $this->staff_max;
    }
}
