<?php
namespace App\Http\Resources\Events;

use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'status'      => [
                "key"   => $this->status,
                "label" => $this->status->label(),
            ],
            'timings'     => [
                'start' => $this->start_time?->toDateTimeString(),
                'end'   => $this->end_time?->toDateTimeString(),
            ],
            'reminders'   => $this->when($this->relationLoaded('reminders'), function () {
                return $this->reminders->map(function ($reminder) {
                    return [
                        'id'    => $reminder->id,
                        'title' => $reminder->title,
                    ];
                });
            }),

            'user'        => new UserResource($this->whenLoaded('user')),
        ];
    }
}
