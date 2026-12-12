<?php

namespace App\Http\Controllers\Api\V1\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Academic\StoreDepartmentRequest;
use App\Http\Requests\Api\V1\Academic\UpdateDepartmentRequest;
use App\Models\Department;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::with('faculty')->get();
        return $this->success('Departments have been received successfully!', $departments, 200);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDepartmentRequest $request)
    {
        $department = Department::create($request->validated());

        return $this->success('Department created successfully!', $department, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        $department->load(['faculty']);
        return $this->success('Department retrieved successfully!', $department, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());

        return $this->success('Department updated successfully!', $department, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        $department->delete();
        return $this->success('Department deleted successfully!', null, 200);
    }
}