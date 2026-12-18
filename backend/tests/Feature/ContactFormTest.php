<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_a_valid_message(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Ana Pérez')
            ->set('email', 'ana@example.com')
            ->set('subject', 'Sugerencia')
            ->set('message', 'Me gustaría una herramienta para convertir monedas.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertSet('name', '')
            ->assertSee('¡Mensaje enviado!');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Ana Pérez',
            'email' => 'ana@example.com',
            'subject' => 'Sugerencia',
            'is_read' => false,
        ]);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        Livewire::test(ContactForm::class)
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_ignores_honeypot_submissions(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Bot')
            ->set('email', 'bot@example.com')
            ->set('message', 'Mensaje automático de spam.')
            ->set('website', 'https://spam.example')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            Livewire::test(ContactForm::class)
                ->set('name', 'Ana Pérez')
                ->set('email', 'ana@example.com')
                ->set('message', 'Mensaje válido número '.$i.' para la prueba.')
                ->call('submit')
                ->assertHasNoErrors();
        }

        Livewire::test(ContactForm::class)
            ->set('name', 'Ana Pérez')
            ->set('email', 'ana@example.com')
            ->set('message', 'Sexto mensaje que debe ser limitado.')
            ->call('submit')
            ->assertHasErrors('message');

        $this->assertDatabaseCount('contact_messages', 5);
    }
}
