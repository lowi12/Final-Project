<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Student::query();

        if ($request->filled('program_code')) {
            $query->where('program_code', $request->program_code);
        }
        if ($request->filled('year_level')) {
            $query->where('year_level', (int) $request->year_level);
        }
        if ($request->filled('status')) {
            $query->where('enrollment_status', $request->status);
        }
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qry) use ($q) {
                $qry->where('first_name', 'like', "%{$q}%")
                    ->orWhere('last_name', 'like', "%{$q}%")
                    ->orWhere('student_number', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $perPage = min((int) $request->get('per_page', 15), 100);
        $students = $query->orderBy('last_name')->orderBy('first_name')->paginate($perPage);

        return response()->json($students);
    }

    public function show(Student $student): JsonResponse
    {
        $student->load('courses');
        return response()->json($student);
    }
}
