<?php
namespace App\Models\Events;

use App\Enums\Status;
use App\Models\Reminders\Reminder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Event extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
        'status'     => Status::class,
    ];

    /**
     * Relationship: Event belongs to a User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class)
            ->where('user_id', Auth::id());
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
