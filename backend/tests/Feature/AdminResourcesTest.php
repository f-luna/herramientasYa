<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Tool;
use App\Models\ToolImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminResourcesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_category_resource_pages_render(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin)->get('/admin/categories')->assertOk();
        $this->actingAs($this->admin)->get('/admin/categories/create')->assertOk();
        $this->actingAs($this->admin)->get("/admin/categories/{$category->getRouteKey()}/edit")->assertOk();
    }

    public function test_tool_resource_pages_render_with_images_relation_manager(): void
    {
        $tool = Tool::factory()->published()->create();
        ToolImage::factory()->for($tool)->cover()->create();

        $this->actingAs($this->admin)->get('/admin/tools')->assertOk();
        $this->actingAs($this->admin)->get('/admin/tools/create')->assertOk();
        $this->actingAs($this->admin)->get("/admin/tools/{$tool->getRouteKey()}/edit")->assertOk();
    }

    public function test_contact_message_resource_pages_render(): void
    {
        $message = ContactMessage::factory()->create();

        $this->actingAs($this->admin)->get('/admin/contact-messages')->assertOk();
        $this->actingAs($this->admin)->get("/admin/contact-messages/{$message->getKey()}")->assertOk();
        $this->actingAs($this->admin)->get('/admin/contact-messages/create')->assertNotFound();
    }

    public function test_non_admin_users_cannot_access_resource_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/categories')->assertForbidden();
        $this->actingAs($user)->get('/admin/tools')->assertForbidden();
        $this->actingAs($user)->get('/admin/contact-messages')->assertForbidden();
    }
}
