<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Pending = 'pending';
    case Open = 'open';
    case Rejected = 'rejected';
    case InProgress = 'in_progress';
    case UnderReview = 'under_review';
    case RevisionRequested = 'revision_requested';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
