<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClassRoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'room_number'  => $this->room_number,
            'room_type'    => $this->room_type,
            'capacity'     => $this->capacity,
            'buildings_id' => $this->buildings_id,
            'building'     => $this->whenLoaded('building', function () {
                return [
                    'id'   => $this->building->id,
                    'name' => $this->building->name ?? $this->building->building_name ?? null,
                ];
            }),
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}