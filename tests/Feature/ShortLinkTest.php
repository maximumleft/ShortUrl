<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_visiting_short_link_redirects_and_records_click(): void
    {
        $link = Link::create([
            'user_id' => User::factory()->create()->id,
            'code' => 'ABC123',
            'original_url' => 'https://example.com/page',
        ]);

        $response = $this->get('/ABC123');

        $response->assertRedirect('https://example.com/page');

        $this->assertDatabaseCount('clicks', 1);
        $this->assertDatabaseHas('clicks', [
            'link_id' => $link->id,
            'ip_address' => '127.0.0.1',
        ]);
    }

    public function test_unknown_code_returns_404(): void
    {
        $this->get('/ZZZZZZ')->assertNotFound();
    }

    public function test_code_is_generated_when_missing(): void
    {
        $link = Link::create([
            'user_id' => User::factory()->create()->id,
            'original_url' => 'https://example.com',
        ]);

        $this->assertNotEmpty($link->code);
        $this->assertSame(6, strlen($link->code));
    }

    public function test_panel_pages_render_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $link = Link::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com',
        ]);
        $link->clicks()->create(['ip_address' => '127.0.0.1']);

        $this->actingAs($user);

        $this->get('/admin/links')->assertOk();
        $this->get('/admin/links/create')->assertOk();
        $this->get("/admin/links/{$link->id}")->assertOk();
    }

    public function test_user_only_sees_own_links(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $ownLink = Link::create(['user_id' => $owner->id, 'original_url' => 'https://a.test']);
        $foreignLink = Link::create(['user_id' => $other->id, 'original_url' => 'https://b.test']);

        $this->actingAs($owner);

        $this->get("/admin/links/{$foreignLink->id}")->assertNotFound();
        $this->get("/admin/links/{$ownLink->id}")->assertOk();
    }
}
