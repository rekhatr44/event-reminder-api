<?php
namespace App\Services\Events;

use App\DTOs\Events\EventDTO;
use App\Enums\Status;
use App\Models\Events\Event;
use Exception;
use Illuminate\Support\Facades\Auth;

class EventService
{
    public function list(array $validated)
    {
        $query = Event::query()
            ->with('user')
            ->whereBelongsTo(Auth::user());

        $filters = $validated['filters'] ?? [];

        if (! empty($filters['statuses'])) {
            $query->whereIn('status', $filters['statuses']);
        }

        if (! empty($filters['from_date']) && ! empty($filters['to_date'])) {
            $query->whereBetween('start_time', [
                $filters['from_date'],
                $filters['to_date'],
            ]);
        }

        if (($filters['type'] ?? null) === 'upcoming') {
            $query->where('start_time', '>', now());
        }

        if (($filters['type'] ?? null) === 'past') {
            $query->where('start_time', '<', now());
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $order  = $filters['order'] ?? 'desc';

        $query->orderBy($sortBy, $order);

        if ($validated['paginate']) {
            $perPage = $validated['per_page'] ?? 10;

            return $query->paginate($perPage);
        }

        return $query->get();
    }

    public function create(EventDTO $dto): Event
    {
        $exists = Event::where('user_id', Auth::id())
            ->where('title', $dto->title)
            ->where('start_time', $dto->start_time)
            ->exists();

        if ($exists) {
            throw new Exception("An event with the same title and start time already exists.");
        }

        return Event::create([
             ...$dto->toArray(),
            'user_id' => Auth::id(),
        ]);
    }

    public function update(Event $event, EventDTO $dto): Event
    {

        if ($event->status->isCancelled()) {
            throw new Exception("Cancelled event cannot be updated");
        }

        $exists = Event::where('user_id', Auth::id())
            ->where('title', $dto->title)
            ->where('start_time', $dto->start_time)
            ->where('id', '!=', $event->id)
            ->exists();

        if ($exists) {
            throw new Exception("An event with the same title and start time already exists.");
        }

        $event->update($dto->toArray());

        return $event;
    }

    public function delete(Event $event): void
    {

        $event->delete();
    }

    /**
     * Status Handling (Phase 3 core)
     */
    public function markDone(Event $event): Event
    {

        if ($event->status->isDone()) {
            throw new Exception("Event is already marked as done");
        }

        if ($event->status->isCancelled()) {
            throw new Exception("Cannot mark cancelled event as done");
        }

        if ($event->status->isPending() === false) {
            throw new Exception("Invalid state transition to done");
        }

        $event->update([
            'status' => Status::DONE,
        ]);

        return $event;
    }

    public function markPending(Event $event): Event
    {

        if ($event->status->isPending()) {
            throw new Exception("Event is already pending");
        }

        if ($event->status->isCancelled()) {
            throw new Exception("Cannot revert cancelled event");
        }

        $event->update([
            'status' => Status::PENDING,
        ]);

        return $event;
    }

    public function cancel(Event $event): Event
    {

        if ($event->status->isCancelled()) {
            throw new Exception("Event is already cancelled");
        }

        if ($event->status->isDone()) {
            throw new Exception("Cannot cancel completed event");
        }

        $event->update([
            'status' => Status::CANCELLED,
        ]);

        return $event;
    }

}
