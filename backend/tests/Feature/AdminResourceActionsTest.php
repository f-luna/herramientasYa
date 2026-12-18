<?php

namespace Tests\Feature;

use App\Enums\ToolStatus;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\ContactMessages\Pages\ViewContactMessage;
use App\Filament\Resources\Tools\Pages\CreateTool;
use App\Filament\Resources\Tools\Pages\EditTool;
use App\Filament\Resources\Tools\RelationManagers\ImagesRelationManager;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Tool;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminResourceActionsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_create_a_category_from_the_filament_form(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => 'Finanzas',
                'slug' => 'finanzas',
                'description' => 'Calculadoras y utilidades financieras.',
                'icon' => 'calculator',
                'sort_order' => 6,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('categories', [
            'name' => 'Finanzas',
            'slug' => 'finanzas',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_create_a_published_tool_from_the_filament_form(): void
    {
        $this->actingAs($this->admin);

        $category = Category::factory()->create();

        Livewire::test(CreateTool::class)
            ->fillForm([
                'category_id' => $category->getKey(),
                'component_key' => 'percentage-calculator',
                'name' => 'Calculadora de prueba',
                'slug' => 'calculadora-de-prueba',
                'status' => ToolStatus::Published->value,
                'is_featured' => false,
                'sort_order' => 10,
                'short_description' => 'Una herramienta de prueba.',
                'description' => '<p>Descripción de prueba.</p>',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $tool = Tool::query()->where('slug', 'calculadora-de-prueba')->firstOrFail();

        $this->assertSame(ToolStatus::Published, $tool->status);
        $this->assertNotNull($tool->published_at);
        $this->assertSame($category->getKey(), $tool->category_id);
    }

    public function test_admin_can_upload_a_cover_image_from_the_tool_relation_manager(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $tool = Tool::factory()->create();

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $tool,
            'pageClass' => EditTool::class,
        ])
            ->callAction(TestAction::make('create')->table(), data: [
                'path' => UploadedFile::fake()->image('portada.jpg', 1200, 630),
                'alt_text' => 'Portada de la herramienta',
                'is_cover' => true,
                'sort_order' => 1,
            ])
            ->assertHasNoActionErrors();

        $image = $tool->images()->firstOrFail();

        $this->assertTrue($image->is_cover);
        $this->assertSame('Portada de la herramienta', $image->alt_text);
        Storage::disk('public')->assertExists($image->path);
    }

    public function test_admin_can_mark_a_contact_message_as_read_from_the_view_page(): void
    {
        $this->actingAs($this->admin);

        $message = ContactMessage::factory()->create();

        Livewire::test(ViewContactMessage::class, [
            'record' => $message->getRouteKey(),
        ])
            ->callAction('markAsRead')
            ->assertHasNoActionErrors();

        $message->refresh();

        $this->assertTrue($message->is_read);
        $this->assertNotNull($message->read_at);
    }
}
