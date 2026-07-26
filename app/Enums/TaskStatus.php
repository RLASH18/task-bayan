<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Pending = 'pending';
    case Open = 'open';
    case Rejected = 'rejected';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
