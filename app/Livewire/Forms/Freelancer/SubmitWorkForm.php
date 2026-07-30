<?php

namespace App\Livewire\Forms\Freelancer;

use Livewire\Attributes\Validate;
use Livewire\Form;

class SubmitWorkForm extends Form
{
    #[Validate('required|min:10')]
    public string $notes = '';

    public $attachment = null;

    public ?string $link = '';

    public function resetForm(): void
    {
        $this->reset(['notes', 'attachment', 'link']);
        $this->resetValidation();
    }
}
