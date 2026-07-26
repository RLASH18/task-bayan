<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'task_id',
    'freelancer_id',
    'proposed_amount',
    'proposed_duration_days',
    'cover_letter',
    'status',
    'completion_note',
    'extension_days',
    'extension_reason'
])]
class TaskApplication extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'proposed_amount' => 'decimal:2',
            'proposed_duration_days' => 'integer',
            'extension_days' => 'integer',
        ];
    }

    /**
     * Get the task that the application belongs to.
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the freelancer who applied for the task.
     */
    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }
}
