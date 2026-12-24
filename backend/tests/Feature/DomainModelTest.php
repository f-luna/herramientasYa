<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Tool;
use App\Models\ToolImage;
use App\Models\User;
use App\Support\ToolRegistry;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ToolSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DomainModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_and_tool_seeders_create_the_initial_catalog(): void
    {
        $this->seed([CategorySeeder::class, ToolSeeder::class]);

        $this->assertDatabaseCount('categories', 10);
        $this->assertDatabaseCount('tools', 62);
        $this->assertDatabaseHas('categories', [
            'slug' => 'productividad',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('categories', [
            'slug' => 'estudiantes',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('tools', [
            'slug' => 'calculadora-de-porcentajes',
            'component_key' => 'percentage-calculator',
            'status' => 'published',
        ]);
        $this->assertDatabaseHas('tools', [
            'slug' => 'probador-de-expresiones-regex',
            'component_key' => 'regex-tester',
            'status' => 'published',
        ]);
        $this->assertDatabaseHas('tools', [
            'slug' => 'calculadora-de-prestamos',
            'component_key' => 'loan-calculator',
            'status' => 'published',
        ]);
        $this->assertDatabaseHas('tools', [
            'slug' => 'calculadora-de-notas',
            'component_key' => 'grade-calculator',
            'status' => 'published',
        ]);
        $this->assertSame(62, Tool::query()->visible()->count());
        $this->assertSame(4, Tool::query()->visible()->featured()->count());

        $registry = app(ToolRegistry::class);

        foreach (Tool::query()->get() as $tool) {
            $this->assertArrayHasKey($tool->component_key, $registry->options());
        }
    }

    public function test_visible_scope_excludes_drafts_and_tools_from_inactive_categories(): void
    {
        $activeCategory = Category::factory()->create();
        $inactiveCategory = Category::factory()->inactive()->create();

        Tool::factory()->published()->for($activeCategory)->create();
        Tool::factory()->for($activeCategory)->create();
        Tool::factory()->published()->for($inactiveCategory)->create();

        $this->assertSame(1, Tool::query()->visible()->count());
    }

    public function test_deleting_a_tool_removes_its_images_and_files(): void
    {
        Storage::fake('public');

        $tool = Tool::factory()->create();
        Storage::disk('public')->put('tools/test.jpg', 'fake-image');

        $image = ToolImage::factory()->for($tool)->create([
            'path' => 'tools/test.jpg',
        ]);

        $tool->delete();

        Storage::disk('public')->assertMissing('tools/test.jpg');
        $this->assertDatabaseMissing('tools', ['id' => $tool->id]);
        $this->assertDatabaseMissing('tool_images', ['id' => $image->id]);
    }

    public function test_only_one_cover_image_is_kept_per_tool(): void
    {
        $tool = Tool::factory()->create();

        $firstCover = ToolImage::factory()->for($tool)->cover()->create();
        $secondCover = ToolImage::factory()->for($tool)->cover()->create();

        $this->assertFalse($firstCover->fresh()->is_cover);
        $this->assertTrue($secondCover->fresh()->is_cover);
    }

    public function test_contact_message_can_be_marked_as_read(): void
    {
        $message = ContactMessage::factory()->create();

        $this->assertFalse($message->is_read);
        $this->assertNull($message->read_at);

        $message->markAsRead();

        $this->assertTrue($message->fresh()->is_read);
        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_only_admin_users_are_authorized_by_policies(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->assertTrue($admin->is_admin);
        $this->assertTrue($admin->canAccessPanel(Filament::getPanel('admin')));
        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', Category::class));
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', Tool::class));
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', ContactMessage::class));
        $this->assertFalse(Gate::forUser($admin)->allows('create', ContactMessage::class));

        $this->assertFalse(Gate::forUser($user)->allows('viewAny', Category::class));
        $this->assertFalse(Gate::forUser($user)->allows('viewAny', Tool::class));
        $this->assertFalse(Gate::forUser($user)->allows('viewAny', ContactMessage::class));

        $categoryWithTools = Category::factory()->create();
        Tool::factory()->for($categoryWithTools)->create();
        $emptyCategory = Category::factory()->create();

        $this->assertFalse(Gate::forUser($admin)->allows('delete', $categoryWithTools));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $emptyCategory));
    }
}
