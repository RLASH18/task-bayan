<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'task_id',
    'category_id',
    'interaction_type',
    'interaction_weight',
])]
class UserInteraction extends Model
{
    use HasFactory;

    public const WEIGHT_VIEW = 1.0;
    public const WEIGHT_CLICK = 2.5;
    public const WEIGHT_SAVE = 3.0;
    public const WEIGHT_APPLY = 5.0;
    public const WEIGHT_SHARE = 1.5;

    public static function getWeightForType(string $type): float
    {
        return match ($type) {
            'click' => self::WEIGHT_CLICK,
            'save' => self::WEIGHT_SAVE,
            'apply' => self::WEIGHT_APPLY,
            'share' => self::WEIGHT_SHARE,
            default => self::WEIGHT_VIEW,
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
