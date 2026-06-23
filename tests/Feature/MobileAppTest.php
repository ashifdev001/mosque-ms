<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\User;
use App\Support\Tenancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_guest_sees_the_mobile_login_screen(): void
    {
        $this->get('/m/login')
            ->assertOk()
            ->assertSee('Sign in')
            ->assertSee(config('app.name'));
    }

    public function test_protected_routes_redirect_guests_to_login(): void
    {
        $this->get('/m')->assertRedirect('/m/login');
    }

    public function test_member_can_browse_their_screens(): void
    {
        // A congregant: belongs to a mosque, no management permissions.
        $noor = $this->user('admin@masjid-noor.test')->mosque;
        $member = User::create([
            'name' => 'Congregant Test',
            'email' => 'congregant@masjid-noor.test',
            'password' => 'password',
            'mosque_id' => $noor->id,
        ]);
        app(Tenancy::class)->set($noor);
        $member->assignRole('member');
        app(Tenancy::class)->forget();

        foreach (['/m', '/m/prayer-times', '/m/events', '/m/announcements', '/m/donate', '/m/me'] as $path) {
            $this->actingAs($member)->get($path)->assertOk("Member should load {$path}");
        }
    }

    public function test_member_cannot_reach_staff_or_admin_areas(): void
    {
        $noor = $this->user('admin@masjid-noor.test')->mosque;
        $member = User::create([
            'name' => 'Congregant Two',
            'email' => 'congregant2@masjid-noor.test',
            'password' => 'password',
            'mosque_id' => $noor->id,
        ]);
        app(Tenancy::class)->set($noor);
        $member->assignRole('member');
        app(Tenancy::class)->forget();

        $this->actingAs($member)->get('/m/manage')->assertForbidden();
        $this->actingAs($member)->get('/m/admin')->assertForbidden();
    }

    public function test_staff_persona_reaches_manage_but_only_permitted_tools(): void
    {
        $treasurer = $this->user('treasurer@masjid-noor.test');

        $this->actingAs($treasurer)->get('/m/manage')->assertOk();
        // Treasurer may record donations…
        $this->actingAs($treasurer)->get('/m/donate')->assertOk();
        // …but not manage members or post announcements.
        $this->actingAs($treasurer)->get('/m/manage/members')->assertForbidden();
        $this->actingAs($treasurer)->get('/m/manage/announcement')->assertForbidden();
    }

    public function test_super_admin_lands_on_the_platform_overview(): void
    {
        $super = $this->user('admin@mosqueapp.test');

        $this->actingAs($super)->get('/m')->assertRedirect(route('mobile.admin'));
        $this->actingAs($super)->get('/m/admin')->assertOk()->assertSee('Mosques');
    }

    public function test_member_can_submit_a_donation(): void
    {
        $admin = $this->user('admin@masjid-noor.test');

        $this->actingAs($admin)->post('/m/donate', [
            'amount' => 75,
            'method' => 'card',
        ])->assertRedirect(route('mobile.home'));

        $this->assertDatabaseHas('donations', [
            'donor_name' => $admin->name,
            'method' => 'card',
            'mosque_id' => $admin->mosque_id,
        ]);
    }

    public function test_staff_can_post_an_announcement(): void
    {
        $imamCapable = $this->user('admin@masjid-noor.test'); // admin role can manage announcements

        $this->actingAs($imamCapable)->post('/m/manage/announcement', [
            'title' => 'Eid Prayer',
            'body' => 'Eid prayer will be held at 8am.',
            'is_pinned' => '1',
        ])->assertRedirect(route('mobile.announcements'));

        $this->assertDatabaseHas('announcements', ['title' => 'Eid Prayer', 'is_pinned' => true]);
    }
}
