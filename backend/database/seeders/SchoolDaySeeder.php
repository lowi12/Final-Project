<?php

namespace Database\Seeders;

use App\Models\SchoolDay;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SchoolDaySeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = '2024-2025';
        $start = Carbon::createFromDate(2024, 6, 3); // Start of SY
        $end = Carbon::createFromDate(2025, 3, 28);  // End of SY

        // Holidays and special days (no class or events)
        $holidays = [
            ['2024-06-12', 'holiday', 'Independence Day', 'National holiday'],
            ['2024-08-21', 'holiday', 'Ninoy Aquino Day', 'National holiday'],
            ['2024-08-26', 'event', 'Foundation Day', 'School foundation anniversary'],
            ['2024-09-01', 'event', 'Opening of Classes', 'First day of classes'],
            ['2024-11-01', 'holiday', 'All Saints\' Day', 'National holiday'],
            ['2024-11-30', 'holiday', 'Bonifacio Day', 'National holiday'],
            ['2024-12-25', 'holiday', 'Christmas Day', 'National holiday'],
            ['2024-12-30', 'holiday', 'Rizal Day', 'National holiday'],
            ['2024-12-31', 'holiday', 'New Year\'s Eve', 'Half day'],
            ['2025-01-01', 'holiday', 'New Year\'s Day', 'National holiday'],
            ['2025-02-25', 'holiday', 'EDSA Revolution Anniversary', 'National holiday'],
            ['2025-03-15', 'event', 'Semester Break Start', 'Start of break'],
            ['2025-03-22', 'event', 'Commencement Exercises', 'Graduation day'],
        ];

        foreach ($holidays as $h) {
            SchoolDay::firstOrCreate(
                ['date' => $h[0]],
                [
                    'day_type'               => $h[1],
                    'title'                   => $h[2],
                    'description'             => $h[3],
                    'academic_year'           => $academicYear,
                    'semester'                => $h[0] < '2025-01-01' ? 1 : 2,
                    'is_attendance_counted'   => $h[1] === 'class_day',
                ]
            );
        }

        // Class days for first semester (Jun 2024 - Oct 2024)
        for ($d = $start->copy(); $d->lte(Carbon::createFromDate(2024, 10, 31)); $d->addDay()) {
            if ($d->isWeekend()) {
                SchoolDay::firstOrCreate(
                    ['date' => $d->toDateString()],
                    [
                        'day_type'             => 'weekend',
                        'title'                 => null,
                        'academic_year'         => $academicYear,
                        'semester'              => 1,
                        'is_attendance_counted' => false,
                    ]
                );
                continue;
            }
            if (SchoolDay::where('date', $d->toDateString())->exists()) continue;
            SchoolDay::create([
                'date'                  => $d->toDateString(),
                'day_type'              => 'class_day',
                'title'                 => null,
                'academic_year'         => $academicYear,
                'semester'              => 1,
                'is_attendance_counted' => true,
            ]);
        }

        // Class days for second semester (Jan 2025 - Mar 2025)
        $startSem2 = Carbon::createFromDate(2025, 1, 6);
        for ($d = $startSem2->copy(); $d->lte($end); $d->addDay()) {
            if ($d->isWeekend()) {
                SchoolDay::firstOrCreate(
                    ['date' => $d->toDateString()],
                    [
                        'day_type'             => 'weekend',
                        'academic_year'         => $academicYear,
                        'semester'              => 2,
                        'is_attendance_counted' => false,
                    ]
                );
                continue;
            }
            if (SchoolDay::where('date', $d->toDateString())->exists()) continue;
            SchoolDay::create([
                'date'                  => $d->toDateString(),
                'day_type'              => 'class_day',
                'academic_year'         => $academicYear,
                'semester'              => 2,
                'is_attendance_counted' => true,
            ]);
        }
    }
}
