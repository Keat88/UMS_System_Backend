<?php

namespace App\Http\Controllers\Api\V1\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Academic\StoreSubjectRequest;
use App\Http\Requests\Api\V1\Academic\UpdateSubjectRequest;
use App\Http\Resources\Subject\SubjectResource;
use App\Models\Subjects;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->input('per_page', 10);
            $search = $request->input('search');
            $query = Subjects::query();
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('subject_name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            }
            $subjects = $query->paginate($perPage);

            return $this->success(
                'Subjects have been accessed successfully',
                SubjectResource::collection($subjects)->response()->getData(true)
            );
        } catch (\Throwable $e) {
            return $this->error('Something went wrong', $e->getMessage(), 500);
        }
    }

    public function store(StoreSubjectRequest $request)
    {
        try {
            $file = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image')->store('subject', 'public');
            }
            $subject = Subjects::create([
                'subject_name' => $request->subject_name,
                'code'         => $request->code,
                'image'        => $file,
            ]);
            return $this->success('Subject created successfully', new SubjectResource($subject), 201);
        } catch (\Exception $e) {
            return $this->error('Something went wrong while creating the subject', $e->getMessage(), 500);
        }
    }

    public function show($id)
    {
        try {
            $subject = Subjects::find($id);
            if (!$subject) {
                return $this->error('Subject not found', null, 404);
            }
            return $this->success('Subject have been found', new SubjectResource($subject));
        } catch (\Exception $e) {
            return $this->error('Something went wrong while fetching the subject', $e->getMessage(), 500);
        }
    }

    public function update(UpdateSubjectRequest $request, $id)
    {
        try {
            $subject = Subjects::find($id);
            if (!$subject) {
                return $this->error('Subject not found', null, 404);
            }

            $file = $subject->image;
            if ($request->hasFile('image')) {
                if (!empty($file) && Storage::disk('public')->exists($file)) {
                    Storage::disk('public')->delete($file);
                }
                $file = $request->file('image')->store('subject', 'public');
            }

            $subject->update([
                'subject_name' => $request->input('subject_name', $subject->subject_name),
                'code'         => $request->input('code', $subject->code),
                'image'        => $file
            ]);

            return $this->success('Subject update successfully', new SubjectResource($subject), 200);
        } catch (\Exception $e) {
            return $this->error('Something went wrong while updating the subject', $e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            $subject = Subjects::find($id);
            if (!$subject) {
                return $this->error('Subject not found', null, 404);
            }

            if (!empty($subject->image) && Storage::disk('public')->exists($subject->image)) {
                Storage::disk('public')->delete($subject->image);
            }

            $subject->delete();
            return $this->success('Subject delete succesfully', null, 200);
        } catch (\Exception $e) {
            return $this->error('Something went wrong while deleting the subject', $e->getMessage(), 500);
        }
    }
}
