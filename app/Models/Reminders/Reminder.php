<?php

namespace App\Models\Reminders;

use App\Enums\Status;
use App\Models\User;
use App\Models\Events\Event;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reminder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'event_id',
        'title',
        'description',
        'reminder_time',
        'status',
    ];

      protected $casts = [
        'reminder_time' => 'datetime',
        'status'        => Status::class,
    ];

     public function user()
    {
        return $this->belongsTo(User::class);
    }


     public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function isPending(): bool
    {
        return $this->status === Status::PENDING;
    }

    public function isDone(): bool
    {
        return $this->status === Status::DONE;
    }

    public function isCancelled(): bool
    {
        return $this->status === Status::CANCELLED;
    }
}