<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolDay;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SchoolDayController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = SchoolDay::query();

        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }
        if ($request->filled('semester')) {
            $query->where('semester', (int) $request->semester);
        }
        if ($request->filled('day_type')) {
            $query->where('day_type', $request->day_type);
        }
        if ($request->filled('from')) {
            $query->where('date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->where('date', '<=', $request->to);
        }

        $perPage = min((int) $request->get('per_page', 50), 200);
        $days = $query->orderBy('date')->paginate($perPage);

        return response()->json($days);
    }

    public function show(SchoolDay $schoolDay): JsonResponse
    {
        return response()->json($schoolDay);
    }

    /** Calendar view: holidays and events for a date range */
    public function calendar(Request $request): JsonResponse
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to = $request->get('to', now()->endOfMonth()->toDateString());

        $days = SchoolDay::whereBetween('date', [$from, $to])
            ->orderBy('date')
            ->get();

        return response()->json(['data' => $days]);
    }
}
