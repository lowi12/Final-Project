<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\SchoolDay;
use App\Models\Student;
use Illuminate\Database\Seeder;

class AttendanceRecordSeeder extends Seeder
{
    /** Seed sample attendance for the last 14 class days so dashboard stats show rates. */
    public function run(): void
    {
        $classDays = SchoolDay::where('day_type', 'class_day')
            ->where('is_attendance_counted', true)
            ->orderByDesc('date')
            ->limit(14)
            ->get();

        $studentIds = Student::where('enrollment_status', 'active')->limit(100)->pluck('id');

        foreach ($classDays as $day) {
            foreach ($studentIds as $studentId) {
                $status = rand(1, 100) <= 92 ? 'present' : (rand(1, 2) === 1 ? 'absent' : 'late');
                AttendanceRecord::firstOrCreate(
                    ['student_id' => $studentId, 'school_day_id' => $day->id],
                    ['status' => $status]
                );
            }
        }
    }
}
