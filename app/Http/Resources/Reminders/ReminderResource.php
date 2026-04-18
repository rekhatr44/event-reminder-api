<?php
namespace App\Http\Resources\Reminders;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserResource;

class ReminderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,

            'status' => [
                'key' => $this->status,
                'label' => $this->status->label(),
            ],

            'reminder_time' => $this->reminder_time?->toDateTimeString(),

            'user' => new UserResource($this->whenLoaded('user')),

            'event' => $this->event ? [
                'id' => $this->event->id,
                'title' => $this->event->title,
            ] : null,
        ];
    }
}