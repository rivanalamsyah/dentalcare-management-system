<?php

namespace App\Http\Resources\Json;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'doctor' => $this->doctor->user->name,
            'service' => $this->service->name,
            'scheduled_at' => $this->scheduled_at,
            'status' => $this->status,
        ];
    }
}
