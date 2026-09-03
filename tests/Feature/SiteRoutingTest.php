<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteRoutingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_group_domain_renders_group_website(): void
    {
        $this->get('http://arnur-group.test/')
            ->assertOk()
            ->assertSee('Arnur Group')
            ->assertSee('Empat mesin pertumbuhan');
    }

    public function test_each_company_subdomain_renders_its_website(): void
    {
        $sites = [
            'tech.arnur-group.test' => 'Arnur Tech',
            '3dprint.arnur-group.test' => 'Arnur 3D Print',
            'sugar.arnur-group.test' => 'Arnur Sugar',
            'store.arnur-group.test' => 'Arnur Store',
        ];

        foreach ($sites as $host => $companyName) {
            $this->get("http://{$host}/")->assertOk()->assertSee($companyName);
        }
    }

    public function test_user_cannot_access_company_outside_membership(): void
    {
        $user = User::factory()->create();
        $tech = Company::where('slug', 'tech')->firstOrFail();
        $sugar = Company::where('slug', 'sugar')->firstOrFail();

        $user->companies()->attach($tech, ['role' => 'editor']);

        $this->assertTrue($user->canAccessTenant($tech));
        $this->assertFalse($user->canAccessTenant($sugar));
    }
}
