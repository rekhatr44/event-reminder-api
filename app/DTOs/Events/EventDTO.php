<?php

namespace App\DTOs\Events;

use App\Enums\Status;
use Carbon\Carbon;

class EventDTO
{
    public function __construct(
        public string $title,
        public ?string $description,
        public Carbon $start_time,
        public ?Carbon $end_time,
        public ?Status $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'] ?? null,
            start_time: Carbon::parse($data['start_time']),
            end_time: isset($data['end_time']) ? Carbon::parse($data['end_time']) : null,
            status: isset($data['status']) ? Status::from($data['status']) : null,
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'status' => $this->status?->value ?? Status::PENDING->value,
        ];
    }
}