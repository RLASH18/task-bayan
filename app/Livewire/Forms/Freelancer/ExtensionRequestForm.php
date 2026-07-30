<?php

namespace App\Livewire\Forms\Freelancer;

use Livewire\Attributes\Validate;
use Livewire\Form;

class ExtensionRequestForm extends Form
{
    #[Validate('required|integer|min:1')]
    public int $days = 1;

    #[Validate('required|min:10')]
    public string $reason = '';

    public function resetForm(): void
    {
        $this->days = 1;
        $this->reason = '';
        $this->resetValidation();
    }
}
