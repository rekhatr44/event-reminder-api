<?php
namespace App\DTOs\Events\Reminders;

use App\Enums\Status;
use Carbon\Carbon;

class ReminderDTO
{
    public function __construct(
        public ?int $event_id,
        public string $title,
        public ?string $description,
        public Carbon $reminder_time,
        public ?Status $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            event_id: $data['event_id'] ?? null,
            title: $data['title'],
            description: $data['description'] ?? null,
            reminder_time: Carbon::parse($data['reminder_time']),
            status: isset($data['status']) ? Status::from($data['status']) : null,
        );
    }

    public function toArray(): array
    {
        return [
            'event_id'      => $this->event_id,
            'title'         => $this->title,
            'description'   => $this->description,
            'reminder_time' => $this->reminder_time,
            'status'        => $this->status?->value ?? 'pending',
        ];
    }
}
