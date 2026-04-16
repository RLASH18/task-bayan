<?php

namespace App\Livewire\Forms\Freelancer;

use Livewire\Attributes\Validate;
use Livewire\Form;

class TaskApplicationForm extends Form
{
    #[Validate('required|numeric|min:1')]
    public $proposed_amount = '';

    #[Validate('required|integer|min:1')]
    public $proposed_duration_days = '';

    #[Validate('required|string|min:20')]
    public $cover_letter = '';

    public function toArray(): array
    {
        return [
            'proposed_amount' => $this->proposed_amount,
            'proposed_duration_days' => $this->proposed_duration_days,
            'cover_letter' => $this->cover_letter,
        ];
    }

    public function resetForm()
    {
        $this->reset(['proposed_amount', 'proposed_duration_days', 'cover_letter']);
    }
}
