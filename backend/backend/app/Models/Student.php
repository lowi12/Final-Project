<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'student_number', 'first_name', 'last_name', 'middle_name', 'email',
        'date_of_birth', 'gender', 'address', 'city', 'region', 'postal_code',
        'phone', 'nationality', 'ethnicity', 'enrollment_status', 'year_level',
        'program_code', 'enrolled_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'enrolled_at'   => 'date',
        'year_level'    => 'integer',
    ];

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('academic_year', 'semester', 'status', 'grade')
            ->withTimestamps();
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
