<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
