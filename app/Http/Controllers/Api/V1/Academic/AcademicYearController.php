<?php

namespace App\Http\Controllers\Api\V1\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Academic\StoreAcademicYearRequest;
use App\Http\Requests\Api\V1\Academic\UpdateAcademicYearRequest;
use App\Models\Academic_years;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class AcademicYearController extends Controller
{
   public function index(): JsonResponse
{
    try {
        $academicYears = Academic_years::orderBy('start_date', 'desc')->paginate(10);

        return response()->json([
            'status'  => 'success',
            'message' => 'Academic years retrieved successfully!',
            'data'    => $academicYears
        ], 200);

    } catch (Exception $e) {
        Log::error('Failed to fetch academic years: ' . $e->getMessage());

        return response()->json([
            'status'  => 'error',
            'message' => 'Failed to retrieve academic years. Please try again later.',
        ], 500);
    }
}
    public function store(StoreAcademicYearRequest $request)
    {
        $validated = $request->validated();

        if (!empty($validated['is_current'])) {
            Academic_years::where('is_current', true)->update(['is_current' => false]);
        }
        $academicYear = Academic_years::create([
            'name'       => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date'   => $validated['end_date'],
            'is_current' => $validated['is_current'] ?? false,
        ]);
        return response()->json([
            'message' => 'Academic year created successfully!',
            'data'    => $academicYear
        ], 201);
    }

    /**
     * Display the specified academic year.
     */
    public function show(string $id)
    {
        $academicYear = Academic_years::find($id);

        if (!$academicYear) {
            return response()->json(['message' => 'Academic year not found!'], 404);
        }

        return response()->json([
            'message' => 'Academic year retrieved successfully!',
            'data'    => $academicYear
        ], 200);
    }

    /**
     * Update the specified academic year.
     */
    public function update(UpdateAcademicYearRequest $request, string $id)
    {
        $academicYear = Academic_years::find($id);

        if (!$academicYear) {
            return response()->json(['message' => 'Academic year not found!'], 404);
        }

        $validated = $request->validated();

        if (!empty($validated['is_current'])) {
            Academic_years::where('is_current', true)->update(['is_current' => false]);
        }

        $academicYear->update([
            'name'       => $validated['name'] ?? $academicYear->name,
            'start_date' => $validated['start_date'] ?? $academicYear->start_date,
            'end_date'   => $validated['end_date'] ?? $academicYear->end_date,
            'is_current' => array_key_exists('is_current', $validated) ? $validated['is_current'] : $academicYear->is_current,
        ]);

        return response()->json([
            'message' => 'Academic year updated successfully!',
            'data'    => $academicYear
        ], 200);
    }

    /**
     * Remove the specified academic year.
     */
    public function destroy(string $id)
    {
        $academicYear = Academic_years::find($id);

        if (!$academicYear) {
            return response()->json(['message' => 'Academic year not found!'], 404);
        }

        $academicYear->delete();

        return response()->json([
            'message' => 'Academic year deleted successfully!'
        ], 200);
    }
}
