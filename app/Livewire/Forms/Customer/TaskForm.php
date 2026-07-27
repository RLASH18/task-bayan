<?php

namespace App\Livewire\Forms\Customer;

use App\Enums\AiModerationStatus;
use App\Enums\TaskStatus;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TaskForm extends Form
{
    #[Validate('required|exists:categories,id')]
    public $category_id;

    #[Validate('required|max:255')]
    public $title = '';

    #[Validate('required|max:5000')]
    public $description = '';

    #[Validate('required|numeric|min:1|max:99999999.99')]
    public $budget_min;

    #[Validate('required|numeric|min:1|gte:budget_min|max:99999999.99')]
    public $budget_max;

    #[Validate('required|integer|min:1')]
    public $duration_days;

    #[Validate('required|date|after:today')]
    public $deadline;

    #[Validate('nullable|string|max:255')]
    public $location = '';

    public function toArray(): array
    {
        return [
            'category_id' => $this->category_id,
            'customer_id' => auth()->id(),
            'title' => $this->title,
            'description' => $this->description,
            'budget_min' => $this->budget_min,
            'budget_max' => $this->budget_max,
            'duration_days' => $this->duration_days,
            'deadline' => $this->deadline,
            'location' => $this->location,
            'status' => TaskStatus::Pending->value,
            'ai_moderation_status' => AiModerationStatus::Pending,
        ];
    }
}
