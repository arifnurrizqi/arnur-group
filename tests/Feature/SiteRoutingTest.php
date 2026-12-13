<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Testing\TestResponse;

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
        $this->getForHost('arnur-group.test', '/')
            ->assertOk()
            ->assertSee('Arnur Group')
            ->assertSee('Empat mesin pertumbuhan');
    }

    public function test_each_company_subdomain_renders_its_website(): void
    {
        $sites = [
            'tech.arnur-group.test' => 'Technology made useful.',
            '3dprint.arnur-group.test' => 'From digital to physical.',
            '3d.arnur-group.test' => 'From digital to physical.',
            '3d.arnur.id' => 'From digital to physical.',
            'sugar.arnur-group.test' => 'Sweetness, naturally.',
            'store.arnur-group.test' => 'Useful tech, within reach.',
        ];

        foreach ($sites as $host => $headline) {
            $this->getForHost($host, '/')->assertOk()->assertSee($headline);
        }

        $this->getForHost('tech.arnur-group.test', '/')
            ->assertSee('/prototype/arnur-tech-erp/assets/arnur-tech.png', false);

        $this->getForHost('store.arnur-group.test', '/')
            ->assertSee('/assets/images/arnur-group-mark-concept-c.png', false)
            ->assertDontSee('/prototype/arnur-tech-erp/assets/arnur-tech.png', false);
    }

    public function test_loopback_tunnel_preserves_public_https_urls(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->withHeader('X-Forwarded-Proto', 'https')
            ->getForHost('tech.arnur.id', '/')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://tech.arnur.id">', false);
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

    public function test_seeded_content_is_visible_only_on_its_company_site(): void
    {
        $this->getForHost('tech.arnur-group.test', '/blog/memulai-implementasi-iot-tanpa-over-engineering')
            ->assertOk()
            ->assertSee('Memulai implementasi IoT');

        $this->getForHost('sugar.arnur-group.test', '/blog/memulai-implementasi-iot-tanpa-over-engineering')
            ->assertNotFound();

        $this->getForHost('store.arnur-group.test', '/products/iot-maker-starter-kit')
            ->assertOk()
            ->assertSee('585.000');
    }

    public function test_erp_product_landing_is_available_only_on_arnur_tech(): void
    {
        $this->getForHost('tech.arnur-group.test', '/erp')
            ->assertOk()
            ->assertSee('ERP Contractor')
            ->assertSee('/prototype/arnur-tech-erp/assets/site.css', false);

        $this->getForHost('tech.arnur-group.test', '/projects')
            ->assertOk()
            ->assertSee('ERP Contractor')
            ->assertSee('href="/erp"', false);

        $this->getForHost('group.arnur-group.test', '/erp')->assertNotFound();
        $this->getForHost('store.arnur-group.test', '/erp')->assertNotFound();
    }

    public function test_public_inquiry_is_assigned_to_current_company(): void
    {
        $this->postForHost('sugar.arnur-group.test', '/inquiries', [
            'name' => 'Mitra Baru',
            'email' => 'mitra@example.com',
            'phone' => '08123456789',
            'message' => 'Saya ingin meminta penawaran gula organik.',
        ])->assertRedirect();

        $this->assertDatabaseHas('inquiries', [
            'company_id' => Company::where('slug', 'sugar')->value('id'),
            'email' => 'mitra@example.com',
            'status' => 'new',
        ]);
    }

    public function test_each_site_exposes_dynamic_page_and_seo_files(): void
    {
        $this->getForHost('3dprint.arnur-group.test', '/pages/about')
            ->assertOk()
            ->assertSee('Iterasi lebih cepat');

        $this->getForHost('3dprint.arnur-group.test', '/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('/projects/functional-sensor-enclosure', false);

        $this->getForHost('3dprint.arnur-group.test', '/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: http://3dprint.arnur-group.test/sitemap.xml');
    }

    private function getForHost(string $host, string $uri): TestResponse
    {
        return $this->withHeader('Host', $host)->get("http://{$host}{$uri}");
    }

    private function postForHost(string $host, string $uri, array $data): TestResponse
    {
        return $this->withHeader('Host', $host)->post("http://{$host}{$uri}", $data);
    }
}
