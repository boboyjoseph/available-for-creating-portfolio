<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_user_portfolio_can_be_viewed(): void
    {
        $user = User::factory()->create([
            'name' => 'Kai Santos',
            'username' => 'kai-santos',
            'is_active' => true,
        ]);

        $this->get('/portfolio/kai-santos')
            ->assertOk()
            ->assertSee('Kai Santos');
    }

    public function test_inactive_user_portfolio_returns_not_found(): void
    {
        User::factory()->create([
            'username' => 'hidden-user',
            'is_active' => false,
        ]);

        $this->get('/portfolio/hidden-user')->assertNotFound();
    }

    public function test_users_can_update_only_their_own_projects(): void
    {
        /** @var User $owner */
        $owner = User::factory()->create(['username' => 'project-owner']);
        /** @var User $otherUser */
        $otherUser = User::factory()->create(['username' => 'other-user']);

        $ownedProject = Project::create([
            'user_id' => $owner->id,
            'title' => 'Old title',
            'slug' => 'old-title',
        ]);
        $otherProject = Project::create([
            'user_id' => $otherUser->id,
            'title' => 'Private project',
            'slug' => 'private-project',
        ]);

        $this->actingAs($owner)
            ->put(route('portfolio.projects.update', $ownedProject), [
                'title' => 'Updated title',
                'tech_stack' => '',
                'sort_order' => 0,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', [
            'id' => $ownedProject->id,
            'title' => 'Updated title',
        ]);

        $this->actingAs($owner)
            ->put(route('portfolio.projects.update', $otherProject), [
                'title' => 'Unauthorized update',
                'sort_order' => 0,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('projects', [
            'id' => $otherProject->id,
            'title' => 'Private project',
        ]);
    }

    public function test_public_portfolio_message_is_owned_by_the_portfolio_user(): void
    {
        /** @var User $owner */
        $owner = User::factory()->create([
            'username' => 'message-owner',
            'is_active' => true,
        ]);

        $this->post(route('portfolio.messages.store', 'message-owner'), [
            'sender_name' => 'Ava Cruz',
            'sender_email' => 'ava@example.com',
            'subject' => 'Project inquiry',
            'body' => 'I would like to discuss a project.',
        ])
            ->assertRedirect()
            ->assertSessionHas('contact-status');

        $this->assertDatabaseHas('messages', [
            'user_id' => $owner->id,
            'sender_name' => 'Ava Cruz',
            'sender_email' => 'ava@example.com',
            'subject' => 'Project inquiry',
            'is_read' => false,
        ]);
    }

    public function test_users_cannot_read_or_delete_another_users_message(): void
    {
        /** @var User $owner */
        $owner = User::factory()->create(['username' => 'owner-account']);
        /** @var User $otherUser */
        $otherUser = User::factory()->create(['username' => 'other-account']);

        $message = Message::create([
            'user_id' => $owner->id,
            'sender_name' => 'Guest Sender',
            'sender_email' => 'guest@example.com',
            'subject' => 'Hello',
            'body' => 'Private inquiry',
        ]);

        $this->actingAs($otherUser)
            ->patch(route('messages.read', $message))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->delete(route('messages.destroy', $message))
            ->assertForbidden();

        $this->assertDatabaseHas('messages', [
            'id' => $message->id,
            'is_read' => false,
        ]);
    }

    public function test_portfolio_asset_route_serves_public_disk_files_without_a_storage_link(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/test-avatar.jpg', 'avatar-image-content');

        $this->get('/portfolio-assets/avatars/test-avatar.jpg')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->get('/portfolio-assets/avatars/missing.jpg')->assertNotFound();
    }
}
