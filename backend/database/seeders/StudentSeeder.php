<?php

namespace Database\Seeders;

use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    private const PROGRAM_CODES = ['BSIT', 'BSCS', 'BSIS', 'DIT'];
    private const YEAR_LEVELS = [1, 2, 3, 4];
    private const GENDERS = ['Male', 'Female'];
    private const STATUSES = ['active', 'active', 'active', 'graduated', 'on_leave'];
    private const REGIONS = ['NCR', 'Region IV-A', 'Region III', 'Region VII', 'Region VI', 'Region XI'];
    private const NATIONALITIES = ['Filipino', 'Filipino', 'Filipino', 'Dual Citizen'];
    private const ETHNICITIES = ['Tagalog', 'Cebuano', 'Ilocano', 'Bicolano', 'Hiligaynon', 'Other'];

    private static array $firstNames = [
        'James', 'Maria', 'Juan', 'Ana', 'Carlos', 'Elena', 'Miguel', 'Sofia', 'David', 'Isabella',
        'John', 'Gabriela', 'Michael', 'Valentina', 'Daniel', 'Camila', 'Anthony', 'Lucia', 'Mark', 'Victoria',
        'Paul', 'Emilia', 'Steven', 'Martina', 'Andrew', 'Daniela', 'Joshua', 'Fernanda', 'Matthew', 'Andrea',
        'Joseph', 'Natalia', 'Christopher', 'Regina', 'Ryan', 'Patricia', 'Kevin', 'Angela', 'Brian', 'Maricel',
        'Ronald', 'Jasmine', 'Edward', 'Christine', 'Jason', 'Michelle', 'Jeffrey', 'Jennifer', 'Raymond', 'Karen',
    ];

    private static array $lastNames = [
        'Santos', 'Reyes', 'Cruz', 'Bautista', 'Garcia', 'Mendoza', 'Lopez', 'Gonzales', 'Dela Cruz', 'Ramos',
        'Aquino', 'Pascual', 'Villanueva', 'Castillo', 'Torres', 'Flores', 'Rivera', 'Morales', 'Ocampo', 'Santiago',
        'Fernandez', 'Romero', 'Chavez', 'Diaz', 'Mercado', 'Salazar', 'Castro', 'Vargas', 'Gutierrez', 'Herrera',
    ];

    public function run(): void
    {
        $year = (int) date('Y');
        $enrolledBase = $year - 4;

        for ($i = 1; $i <= 500; $i++) {
            $gender = self::GENDERS[array_rand(self::GENDERS)];
            $firstName = $gender === 'Female'
                ? self::$firstNames[array_rand(self::$firstNames)]
                : self::$firstNames[array_rand(self::$firstNames)];
            $lastName = self::$lastNames[array_rand(self::$lastNames)];
            $middleName = (string) \fake()->optional(0.7)->firstName();
            $studentNumber = 'STU-' . str_pad((string) $i, 6, '0', STR_PAD_LEFT);
            $email = strtolower($firstName[0] . $lastName . $i) . '@student.edu.ph';

            $dob = Carbon::today()->subYears(rand(18, 25))->subDays(rand(0, 364));
            $enrolledAt = Carbon::createFromDate($enrolledBase + rand(0, 3), rand(6, 8), rand(1, 28));

            Student::firstOrCreate(
                ['student_number' => $studentNumber],
                [
                    'first_name'         => $firstName,
                    'last_name'          => $lastName,
                    'middle_name'        => $middleName ?: null,
                    'email'              => $email,
                    'date_of_birth'      => $dob,
                    'gender'             => $gender,
                    'address'            => \fake()->optional(0.9)->streetAddress(),
                    'city'               => \fake()->optional(0.85)->city(),
                    'region'             => self::REGIONS[array_rand(self::REGIONS)],
                    'postal_code'        => \fake()->optional(0.6)->postcode(),
                    'phone'              => \fake()->optional(0.8)->numerify('09#########'),
                    'nationality'        => self::NATIONALITIES[array_rand(self::NATIONALITIES)],
                    'ethnicity'          => self::ETHNICITIES[array_rand(self::ETHNICITIES)],
                    'enrollment_status'  => self::STATUSES[array_rand(self::STATUSES)],
                    'year_level'         => self::YEAR_LEVELS[array_rand(self::YEAR_LEVELS)],
                    'program_code'       => self::PROGRAM_CODES[array_rand(self::PROGRAM_CODES)],
                    'enrolled_at'        => $enrolledAt,
                ]
            );
        }
    }
}
