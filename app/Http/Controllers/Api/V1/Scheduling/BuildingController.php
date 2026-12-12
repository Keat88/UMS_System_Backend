<?php

namespace App\Http\Controllers\Api\V1\Scheduling;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Scheduling\StoreBuildingRequest;
use App\Http\Requests\Api\V1\Scheduling\UpdateBuildingRequest;
use App\Models\Building;

class BuildingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buildings = Building::all();
        return $this->success('Buildings have been received successfully!', $buildings, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBuildingRequest $request)
    {
        $building = Building::create($request->validated());

        return $this->success('Building created successfully!', $building, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Building $building)
    {
        return $this->success('Building retrieved successfully!', $building, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBuildingRequest $request, Building $building)
    {
        $building->update($request->validated());

        return $this->success('Building updated successfully!', $building, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
}