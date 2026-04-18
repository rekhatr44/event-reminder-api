<?php
namespace App\Services\Reminders;

use App\DTOs\Events\Reminders\ReminderDTO;
use App\Enums\Status;
use App\Models\Reminders\Reminder;
use Exception;
use Illuminate\Support\Facades\Auth;

class ReminderService
{
    public function list(array $validated)
    {
        $query = Reminder::query()
            ->with(['user', 'event'])
            ->whereBelongsTo(Auth::user());

        $filters = $validated['filters'] ?? [];

        // 🔹 Status filter
        if (! empty($filters['statuses'])) {
            $query->whereIn('status', $filters['statuses']);
        }

        // 🔹 Date range filter
        if (! empty($filters['from_date']) && ! empty($filters['to_date'])) {
            $query->whereBetween('reminder_time', [
                $filters['from_date'],
                $filters['to_date'],
            ]);
        }

        // 🔹 Type filter
        if (($filters['type'] ?? null) === 'upcoming') {
            $query->where('reminder_time', '>', now());
        }

        if (($filters['type'] ?? null) === 'past') {
            $query->where('reminder_time', '<=', now());
        }

        // 🔹 Search
        if (! empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // 🔹 Optional filters
        if (! empty($filters['event_id'])) {
            $query->whereIn('event_id', $filters['event_id']);
        }

        // 🔹 Sorting
        $sortBy = $filters['sort_by'] ?? 'reminder_time';
        $order  = $filters['order'] ?? 'asc';

        $query->orderBy($sortBy, $order);

        // 🔹 Pagination
        if ($validated['paginate']) {
            $perPage = $validated['per_page'] ?? 10;
            return $query->paginate($perPage);
        }
        

        return $query->get();
    }

    public function create(ReminderDTO $dto): Reminder
    {
        $exists = Reminder::where('user_id', Auth::id())
            ->where('title', $dto->title)
            ->where('reminder_time', $dto->reminder_time)
            ->exists();

        if ($exists) {
            throw new Exception("A reminder with the same title and time already exists.");
        }

        return Reminder::create([
             ...$dto->toArray(),
            'user_id' => Auth::id(),
        ]);
    }

    public function update(Reminder $reminder, ReminderDTO $dto): Reminder
    {
        if ($reminder->status->isCancelled()) {
            throw new Exception("Cancelled reminder cannot be updated");
        }

        $exists = Reminder::where('user_id', Auth::id())
            ->where('title', $dto->title)
            ->where('reminder_time', $dto->reminder_time)
            ->where('id', '!=', $reminder->id)
            ->exists();

        if ($exists) {
            throw new Exception("A reminder with the same title and time already exists.");
        }

        $reminder->update($dto->toArray());

        return $reminder;
    }

    public function delete(Reminder $reminder): void
    {
        $reminder->delete();
    }

    /**
     * 🔔 Status Handling
     */
    public function markDone(Reminder $reminder): Reminder
    {
        if ($reminder->status->isDone()) {
            throw new Exception("Reminder already marked as done");
        }

        if ($reminder->status->isCancelled()) {
            throw new Exception("Cannot mark cancelled reminder as done");
        }

        if (! $reminder->status->isPending()) {
            throw new Exception("Invalid state transition to done");
        }

        $reminder->update([
            'status' => Status::DONE,
        ]);

        return $reminder;
    }

    public function markPending(Reminder $reminder): Reminder
    {
        if ($reminder->status->isPending()) {
            throw new Exception("Reminder already pending");
        }

        if ($reminder->status->isCancelled()) {
            throw new Exception("Cannot revert cancelled reminder");
        }

        $reminder->update([
            'status' => Status::PENDING,
        ]);

        return $reminder;
    }

    public function cancel(Reminder $reminder): Reminder
    {
        if ($reminder->status->isCancelled()) {
            throw new Exception("Reminder already cancelled");
        }

        if ($reminder->status->isDone()) {
            throw new Exception("Cannot cancel completed reminder");
        }

        $reminder->update([
            'status' => Status::CANCELLED,
        ]);

        return $reminder;
    }
}
