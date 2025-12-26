<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Company;
use App\Models\ShortUrl;
use PHPUnit\Framework\Attributes\Test;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShortUrlAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles
        foreach (['SuperAdmin','Admin','Member','Sales','Manager'] as $role) {
            Role::create(['name' => $role]);
        }
    }

    #[Test]
    public function admin_cannot_create_short_url()
    {
        $user = User::factory()->create();
        $user->assignRole('Admin');

        $this->actingAs($user)
            ->post('/short-urls', ['original_url' => 'https://example.com'])
            ->assertForbidden();
    }

    #[Test]
    public function member_cannot_create_short_url()
    {
        $user = User::factory()->create();
        $user->assignRole('Member');

        $this->actingAs($user)
            ->post('/short-urls', ['original_url' => 'https://example.com'])
            ->assertForbidden();
    }

    #[Test]
    public function superadmin_cannot_create_short_url()
    {
        $user = User::factory()->create(['company_id' => null]);
        $user->assignRole('SuperAdmin');

        $this->actingAs($user)
            ->post('/short-urls', ['original_url' => 'https://example.com'])
            ->assertForbidden();
    }

    #[Test]
    public function admin_sees_only_urls_not_from_own_company()
    {
        $companyA = Company::factory()->create();
        $companyB = Company::factory()->create();

        $admin = User::factory()->create(['company_id' => $companyA->id]);
        $admin->assignRole('Admin');

        ShortUrl::create([
            'company_id' => $companyA->id,
            'created_by' => $admin->id,
            'original_url' => 'https://own.com',
            'short_code' => 'own123',
        ]);

        ShortUrl::create([
            'company_id' => $companyB->id,
            'created_by' => User::factory()->create(['company_id'=>$companyB->id])->id,
            'original_url' => 'https://other.com',
            'short_code' => 'other123',
        ]);

        $response = $this->actingAs($admin)->get('/short-urls');

        $response->assertSee('other123');
        $response->assertDontSee('own123');
    }

    #[Test]
    public function member_sees_only_urls_not_created_by_self()
    {
        $member = User::factory()->create();
        $member->assignRole('Member');

        ShortUrl::create([
            'company_id' => $member->company_id,
            'created_by' => $member->id,
            'original_url' => 'https://mine.com',
            'short_code' => 'mine123',
        ]);

        ShortUrl::create([
            'company_id' => $member->company_id,
            'created_by' => User::factory()->create(['company_id'=>$member->company_id])->id,
            'original_url' => 'https://other.com',
            'short_code' => 'other123',
        ]);

        $response = $this->actingAs($member)->get('/short-urls');

        $response->assertSee('other123');
        $response->assertDontSee('mine123');
    }

    #[Test]
    public function short_urls_are_not_publicly_accessible()
    {
        $response = $this->get('/r/test123');

        $response->assertRedirect('/login');
    }
}
