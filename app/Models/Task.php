<?php

namespace App\Models;

use App\Enums\AiModerationStatus;
use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'customer_id',
    'category_id',
    'title',
    'description',
    'budget_min',
    'budget_max',
    'duration_days',
    'deadline',
    'location',
    'status',
    'ai_moderation_status',
    'ai_moderation_notes',
    'rejection_reason',
])]
class Task extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
            'ai_moderation_status' => AiModerationStatus::class,
            'budget_min' => 'decimal:2',
            'budget_max' => 'decimal:2',
            'duration_days' => 'integer',
            'deadline' => 'datetime',
        ];
    }

    /**
     * Get the customer that owns the task.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the category of the task.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the applications for the task.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(TaskApplication::class);
    }
}
