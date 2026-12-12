<?php

namespace App\Http\Controllers\Api\V1\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Academic\StoreFacultyRequest;
use App\Http\Requests\Api\V1\Academic\UpdateFacultyRequest;
use App\Models\Faculty;

class FacultyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faculties = Faculty::with('building')->get();
        return $this->success('Faculties have been received successfully!', $faculties, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFacultyRequest $request)
    {
        $faculty = Faculty::create($request->validated());

        return $this->success('Faculty created successfully!', $faculty, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Faculty $faculty)
    {
        $faculty->load(['building', 'departments']);
        return $this->success('Faculty retrieved successfully!', $faculty, 200);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFacultyRequest $request, Faculty $faculty)
    {
        $faculty->update($request->validated());

        return $this->success('Faculty updated successfully!', $faculty, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
}