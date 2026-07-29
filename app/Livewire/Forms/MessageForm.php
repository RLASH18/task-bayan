<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class MessageForm extends Form
{
    #[Validate('required_without:attachment|nullable|string|max:3000')]
    public $message = '';

    #[Validate('nullable|image|max:10240')]
    public $attachment = null;

    public $conversation_id;
    public $attachment_url = null;

    public function toArray(): array
    {
        return [
            'conversation_id' => $this->conversation_id,
            'sender_id' => auth()->id(),
            'message' => trim($this->message),
            'attachment_url' => $this->attachment_url,
        ];
    }

    public function resetForm(): void
    {
        $this->reset(['message', 'attachment_url', 'attachment']);
    }
}
