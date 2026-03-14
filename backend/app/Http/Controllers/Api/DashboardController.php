<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Models\SchoolDay;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        $studentsEnrolled = Student::where('enrollment_status', 'active')->count();
        $totalStudents = Student::count();
        $coursesCount = \App\Models\Course::count();

        $byProgram = Student::where('enrollment_status', 'active')
            ->select('program_code', DB::raw('count(*) as count'))
            ->groupBy('program_code')
            ->get()
            ->mapWithKeys(fn ($r) => [$r->program_code ?? 'Other' => $r->count]);

        $classDays = SchoolDay::where('day_type', 'class_day')
            ->where('is_attendance_counted', true)
            ->whereBetween('date', [now()->subDays(14), now()])
            ->orderBy('date')
            ->get();

        $attendanceRates = $classDays->map(function ($day) {
            $total = AttendanceRecord::where('school_day_id', $day->id)->count();
            $present = AttendanceRecord::where('school_day_id', $day->id)->where('status', 'present')->count();
            return [
                'date'   => $day->date->toDateString(),
                'label'  => $day->date->format('D j'),
                'rate'   => $total > 0 ? round(100 * $present / $total, 1) : 0,
                'total'  => $total,
                'present'=> $present,
            ];
        });

        return response()->json([
            'students_enrolled' => $studentsEnrolled,
            'total_students'     => $totalStudents,
            'courses_count'      => $coursesCount,
            'by_program'         => $byProgram,
            'attendance_by_day'  => $attendanceRates->values(),
        ]);
    }
}
