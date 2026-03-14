<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolDay extends Model
{
    protected $fillable = [
        'date', 'day_type', 'title', 'description',
        'academic_year', 'semester', 'is_attendance_counted',
    ];

    protected $casts = [
        'date'                  => 'date',
        'is_attendance_counted' => 'boolean',
        'semester'              => 'integer',
    ];

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
