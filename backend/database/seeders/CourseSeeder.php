<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['CCS', 'IT101', 'Introduction to Programming', 'Fundamentals of programming using a high-level language.', 3, '1st', null, 'semester'],
            ['CCS', 'IT102', 'Data Structures and Algorithms', 'Study of data structures and algorithmic problem-solving.', 3, '2nd', null, 'semester'],
            ['CCS', 'CS201', 'Object-Oriented Programming', 'OOP principles using Java or C++.', 3, '1st', null, 'semester'],
            ['CCS', 'IT201', 'Web Development Fundamentals', 'HTML, CSS, and basic JavaScript.', 3, '1st', 'Summer', 'both'],
            ['CCS', 'IT301', 'Database Management Systems', 'Relational databases, SQL, and normalization.', 3, '1st', null, 'semester'],
            ['CCS', 'IT302', 'Software Engineering', 'Software development lifecycle and methodologies.', 3, '2nd', null, 'semester'],
            ['CCS', 'IS101', 'Introduction to Information Systems', 'Overview of information systems in organizations.', 3, '1st', null, 'semester'],
            ['CCS', 'CS101', 'Introduction to Computer Science', 'Core CS concepts and problem solving.', 3, '1st', null, 'semester'],
            ['CCS', 'CS202', 'Computer Networks', 'Network protocols and architecture.', 3, '2nd', null, 'semester'],
            ['CCS', 'IT401', 'Capstone Project', 'Final year project integrating learned concepts.', 6, '2nd', null, 'semester'],
            ['MATH', 'MATH101', 'College Algebra', 'Algebraic concepts for computing applications.', 3, '1st', null, 'semester'],
            ['MATH', 'MATH201', 'Calculus I', 'Limits, derivatives, and applications.', 3, '1st', null, 'semester'],
            ['MATH', 'MATH202', 'Calculus II', 'Integration and series.', 3, '2nd', null, 'semester'],
            ['MATH', 'STAT101', 'Statistics for IT', 'Descriptive and inferential statistics.', 3, '2nd', null, 'semester'],
            ['ENG', 'ENG101', 'English Communication', 'Technical writing and communication skills.', 3, '1st', null, 'semester'],
            ['ENG', 'ENG102', 'Academic Writing', 'Research and academic writing.', 3, '2nd', null, 'semester'],
            ['SCI', 'PHYS101', 'Physics for Computing', 'Mechanics and electricity fundamentals.', 3, '1st', null, 'semester'],
            ['PE', 'PE101', 'Physical Education 1', 'Fitness and wellness.', 2, '1st', null, 'semester'],
            ['PE', 'PE102', 'Physical Education 2', 'Sports and recreation.', 2, '2nd', null, 'semester'],
            ['BUS', 'ACC101', 'Fundamentals of Accounting', 'Basic accounting principles.', 3, '1st', null, 'semester'],
            ['BUS', 'MGT201', 'Principles of Management', 'Management and organizational behavior.', 3, '2nd', null, 'semester'],
            ['CCS', 'IT303', 'Mobile Application Development', 'Cross-platform mobile app development.', 3, '1st', null, 'semester'],
        ];

        foreach ($courses as $c) {
            $dept = Department::where('code', $c[0])->first();
            if (!$dept) continue;
            Course::firstOrCreate(
                ['code' => $c[1]],
                [
                    'department_id' => $dept->id,
                    'title'         => $c[2],
                    'description'   => $c[3],
                    'units'         => $c[4],
                    'semester'      => $c[5],
                    'term'          => $c[6],
                    'offered_in'    => $c[7],
                    'status'        => 'active',
                ]
            );
        }
    }
}
