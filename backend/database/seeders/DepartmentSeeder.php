<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['code' => 'CCS', 'name' => 'College of Computer Studies', 'description' => 'IT, CS, and Information Systems programs'],
            ['code' => 'MATH', 'name' => 'Mathematics Department', 'description' => 'Mathematics and statistics courses'],
            ['code' => 'ENG', 'name' => 'English Department', 'description' => 'Communication and literature'],
            ['code' => 'SCI', 'name' => 'Science Department', 'description' => 'Natural and physical sciences'],
            ['code' => 'PE', 'name' => 'Physical Education', 'description' => 'PE and wellness courses'],
            ['code' => 'BUS', 'name' => 'Business Department', 'description' => 'Business and management courses'],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(
                ['code' => $dept['code']],
                $dept
            );
        }
    }
}
