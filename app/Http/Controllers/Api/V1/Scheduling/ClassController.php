<?php

namespace App\Http\Controllers\Api\V1\Scheduling;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Scheduling\StoreClassroomRequest;
use App\Http\Requests\Api\V1\Scheduling\UpdateClassroomRequest;
use App\Models\ClassRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClassController extends Controller
{
    public function getActiveClasses()
    {
        $activeclass = ClassRoom::with('building')->get();

        return $this->success('Active classrooms retrieved successfully!', $activeclass, 200);
    }

    public function index(Request $request)
    {
        $query = ClassRoom::query()->with('building');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('room_number', 'like', "%{$search}%")
                    ->orWhere('room_type', 'like', "%{$search}%")
                    ->orWhereHas('building', function ($b) use ($search) {
                        $b->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('buildings_id') && $request->buildings_id !== 'all') {
            $query->where('buildings_id', $request->buildings_id);
        }

        if ($request->filled('room_type') && $request->room_type !== 'all') {
            $query->where('room_type', $request->room_type);
        }

        $classrooms = $query->paginate($request->get('per_page', 8));

        $roomTypes = ClassRoom::whereNotNull('room_type')->distinct()->pluck('room_type');
        $rooms = ClassRoom::select('id', 'room_number')->get();

        return response()->json([
            'success' => true,
            'data' => $classrooms,
            'room_types' => $roomTypes,
            'rooms' => $rooms,
        ]);
    }

    public function store(StoreClassroomRequest $request)
    {
        try {
            $classroom = ClassRoom::create($request->validated());
            $classroom->load('building');

            return $this->success('Classroom created successfully!', $classroom, 201);
        } catch (\Exception $e) {
            Log::error('ClassController@store: ' . $e->getMessage());

            return $this->error('Failed to create classroom', null, 500);
        }
    }

    public function show($id)
    {
        $classroom = ClassRoom::with('building')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $classroom,
        ]);
    }

    public function update(UpdateClassroomRequest $request, string $id)
    {
        try {
            $class = ClassRoom::find($id);

            if (!$class) {
                return $this->error('Classroom not found', null, 404);
            }

            $class->update($request->validated());
            $class->load('building');

            return $this->success('Classroom updated successfully!', $class, 200);
        } catch (\Exception $e) {
            Log::error('ClassController@update: ' . $e->getMessage());

            return $this->error('Failed to update classroom', null, 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $class = ClassRoom::find($id);

            if (!$class) {
                return $this->error('Classroom not found', null, 404);
            }

            $class->delete();

            return $this->success('Classroom deleted successfully!', null, 200);
        } catch (\Exception $e) {
            Log::error('ClassController@destroy: ' . $e->getMessage());

            return $this->error('Failed to delete classroom', null, 500);
        }
    }
}
