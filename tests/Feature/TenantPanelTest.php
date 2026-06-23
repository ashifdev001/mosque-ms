<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Mosque;
use App\Models\User;
use App\Support\Tenancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantPanelTest extends TestCase
{
    use RefreshDatabase;

    /** All tenant resource slugs exposed on the app panel. */
    private const TENANT_SLUGS = [
        'families', 'members', 'prayer-times', 'events', 'announcements',
        'donation-categories', 'donations', 'finance-categories',
        'finance-transactions', 'zakat-records', 'campaigns', 'pledges',
        'madrasa-classes', 'students', 'hifz-progress', 'madrasa-fees',
        'janazahs', 'nikahs', 'certificates',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function tenantUrl(string $subdomain, string $path = ''): string
    {
        return "http://{$subdomain}." . config('app.domain') . "/{$path}";
    }

    public function test_guest_is_redirected_to_login_from_tenant_panel(): void
    {
        $this->get($this->tenantUrl('masjid-noor', 'members'))
            ->assertRedirect();
    }

    public function test_super_admin_can_access_admin_panel(): void
    {
        $this->actingAs($this->user('admin@mosqueapp.test'))
            ->get('http://admin.' . config('app.domain') . '/')
            ->assertOk();
    }

    public function test_mosque_admin_can_view_all_tenant_module_pages(): void
    {
        $admin = $this->user('admin@masjid-noor.test');

        foreach (self::TENANT_SLUGS as $slug) {
            $this->actingAs($admin)
                ->get($this->tenantUrl('masjid-noor', $slug))
                ->assertOk("Expected 200 for /{$slug}");
        }
    }

    public function test_tenant_dashboard_renders_for_member_of_mosque(): void
    {
        $this->actingAs($this->user('admin@masjid-noor.test'))
            ->get($this->tenantUrl('masjid-noor'))
            ->assertOk();
    }

    public function test_treasurer_role_permissions_are_enforced(): void
    {
        $treasurer = $this->user('treasurer@masjid-noor.test');

        // Allowed modules for a treasurer.
        foreach (['donations', 'finance-transactions', 'zakat-records', 'campaigns'] as $slug) {
            $this->actingAs($treasurer)
                ->get($this->tenantUrl('masjid-noor', $slug))
                ->assertOk("Treasurer should access /{$slug}");
        }

        // Forbidden modules.
        foreach (['members', 'prayer-times', 'madrasa-classes'] as $slug) {
            $this->actingAs($treasurer)
                ->get($this->tenantUrl('masjid-noor', $slug))
                ->assertForbidden("Treasurer should NOT access /{$slug}");
        }
    }

    public function test_user_cannot_access_another_mosques_panel(): void
    {
        // masjid-noor admin trying to enter al-falah's panel.
        $this->actingAs($this->user('admin@masjid-noor.test'))
            ->get($this->tenantUrl('al-falah', 'members'))
            ->assertForbidden();
    }

    public function test_belongs_to_tenant_blocks_cross_tenant_writes(): void
    {
        $noor = Mosque::where('subdomain', 'masjid-noor')->firstOrFail();
        $falah = Mosque::where('subdomain', 'al-falah')->firstOrFail();

        $tenancy = app(Tenancy::class);
        $tenancy->set($noor);

        // 1) mosque_id can't be moved to another tenant on update.
        $member = Member::firstOrFail();
        $member->update(['mosque_id' => $falah->id, 'first_name' => 'Renamed']);
        $member->refresh();

        $this->assertSame($noor->id, $member->mosque_id, 'mosque_id must not change');
        $this->assertSame('Renamed', $member->first_name, 'other fields still update');

        // 2) mosque_id is force-pinned on create even if injected.
        $new = Member::create(['first_name' => 'Pinned', 'mosque_id' => $falah->id]);
        $this->assertSame($noor->id, $new->fresh()->mosque_id, 'create must pin to active tenant');

        $tenancy->forget();
    }
}
