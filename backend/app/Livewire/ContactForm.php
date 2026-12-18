<?php

namespace App\Livewire;

use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class ContactForm extends Component
{
    public string $name = '';

    public string $email = '';

    public string $subject = '';

    public string $message = '';

    public string $website = '';

    public bool $sent = false;

    public function submit(): void
    {
        $rateLimitKey = 'contact-form:'.sha1(mb_strtolower(trim($this->email)).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            $this->addError('message', 'Has enviado demasiados mensajes. Inténtalo de nuevo en '.$seconds.' segundos.');

            return;
        }

        if (filled($this->website)) {
            $this->resetForm();
            $this->sent = true;

            return;
        }

        $this->validate();

        RateLimiter::hit($rateLimitKey, 60);

        ContactMessage::query()->create([
            'name' => trim($this->name),
            'email' => trim($this->email),
            'subject' => filled($this->subject) ? trim($this->subject) : null,
            'message' => trim($this->message),
        ]);

        $this->resetForm();
        $this->sent = true;
    }

    public function sendAnother(): void
    {
        $this->sent = false;
        $this->resetValidation();
    }

    public function render(): View
    {
        return view('livewire.contact-form');
    }

    /**
     * @return array<string, string>
     */
    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|min:10|max:3000',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'name.required' => 'Escribe tu nombre.',
            'email.required' => 'Escribe tu correo electrónico.',
            'email.email' => 'Introduce un correo electrónico válido.',
            'message.required' => 'Escribe tu mensaje.',
            'message.min' => 'El mensaje debe tener al menos 10 caracteres.',
            'message.max' => 'El mensaje no puede superar los 3000 caracteres.',
        ];
    }

    private function resetForm(): void
    {
        $this->reset('name', 'email', 'subject', 'message', 'website');
        $this->resetValidation();
    }
}
