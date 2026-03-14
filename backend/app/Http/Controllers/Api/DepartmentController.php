<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\JsonResponse;

class DepartmentController extends Controller
{
    public function index(): JsonResponse
    {
        $departments = Department::withCount('courses')->orderBy('code')->get();
        return response()->json(['data' => $departments]);
    }

    public function show(Department $department): JsonResponse
    {
        $department->load('courses');
        return response()->json($department);
    }
}
