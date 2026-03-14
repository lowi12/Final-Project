<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::where('enrollment_status', 'active')->limit(400)->pluck('id');
        $courses = Course::where('status', 'active')->pluck('id');
        $academicYear = '2024-2025';
        $semesters = [1, 2];

        foreach ($students as $studentId) {
            $numCourses = rand(4, 7);
            $selected = $courses->random(min($numCourses, $courses->count()));
            foreach ($selected as $courseId) {
                foreach ($semesters as $sem) {
                    if (rand(0, 1)) continue;
                    Enrollment::firstOrCreate(
                        [
                            'student_id'   => $studentId,
                            'course_id'    => $courseId,
                            'academic_year' => $academicYear,
                            'semester'     => $sem,
                        ],
                        ['status' => rand(0, 10) > 1 ? 'enrolled' : 'completed']
                    );
                }
            }
        }
    }
}
