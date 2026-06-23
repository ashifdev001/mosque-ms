<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Campaign;
use App\Models\Certificate;
use App\Models\Donation;
use App\Models\DonationCategory;
use App\Models\Event;
use App\Models\Family;
use App\Models\FinanceCategory;
use App\Models\FinanceTransaction;
use App\Models\HifzProgress;
use App\Models\Janazah;
use App\Models\MadrasaClass;
use App\Models\MadrasaFee;
use App\Models\Member;
use App\Models\Mosque;
use App\Models\Nikah;
use App\Models\Plan;
use App\Models\Pledge;
use App\Models\PrayerTime;
use App\Models\Student;
use App\Models\Subscription;
use App\Models\User;
use App\Models\ZakatRecord;
use App\Support\Tenancy;
use App\Support\TenantProvisioner;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // NB: deliberately NOT using WithoutModelEvents — BelongsToTenant relies on
    // the creating/updating model events to pin mosque_id.

    public function run(): void
    {
        $provisioner = app(TenantProvisioner::class);
        $provisioner->ensurePermissions();

        // ---- Plans -------------------------------------------------------
        Plan::create([
            'name' => 'Free', 'slug' => 'free', 'price' => 0, 'billing_period' => 'monthly',
            'features' => ['members', 'prayer-times', 'announcements'],
        ]);
        $standard = Plan::create([
            'name' => 'Standard', 'slug' => 'standard', 'price' => 29, 'billing_period' => 'monthly',
            'features' => ['members', 'prayer-times', 'announcements', 'donations', 'finance', 'events'],
        ]);
        $premium = Plan::create([
            'name' => 'Premium', 'slug' => 'premium', 'price' => 79, 'billing_period' => 'monthly',
            'features' => ['*'],
        ]);

        // ---- Platform super-admin ---------------------------------------
        User::forceCreate([
            'name' => 'Platform Admin',
            'email' => 'admin@mosqueapp.test',
            'password' => 'password',
            'is_super_admin' => true,
            'email_verified_at' => now(),
        ]);

        // ---- Demo mosques ------------------------------------------------
        $this->seedMosque($provisioner, $premium, 'Masjid An-Noor', 'masjid-noor', 'London');
        $this->seedMosque($provisioner, $standard, 'Al-Falah Islamic Center', 'al-falah', 'Toronto');
    }

    protected function seedMosque(
        TenantProvisioner $provisioner,
        Plan $plan,
        string $name,
        string $subdomain,
        string $city,
    ): void {
        $mosque = Mosque::create([
            'name' => $name,
            'subdomain' => $subdomain,
            'email' => "info@{$subdomain}.test",
            'phone' => '+1 555 0100',
            'city' => $city,
            'country' => 'N/A',
            'timezone' => 'UTC',
            'plan_id' => $plan->id,
            'is_active' => true,
        ]);

        Subscription::create([
            'mosque_id' => $mosque->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now(),
        ]);

        // Per-mosque roles/permissions.
        $provisioner->provision($mosque);

        // Activate tenant context so BelongsToTenant pins mosque_id and the
        // spatie team id is set for role assignment.
        $tenancy = app(Tenancy::class);
        $tenancy->set($mosque);

        // Tenant users with roles.
        $admin = User::create([
            'name' => 'Mosque Admin',
            'email' => "admin@{$subdomain}.test",
            'password' => 'password',
            'mosque_id' => $mosque->id,
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        $treasurer = User::create([
            'name' => 'Mosque Treasurer',
            'email' => "treasurer@{$subdomain}.test",
            'password' => 'password',
            'mosque_id' => $mosque->id,
            'email_verified_at' => now(),
        ]);
        $treasurer->assignRole('treasurer');

        // ---- Demo data (mosque_id auto-pinned by the tenant scope) -------
        $family = Family::create(['name' => 'The Khan Family', 'head_name' => 'Yusuf Khan', 'phone' => '+1 555 0111']);

        $member = Member::create([
            'family_id' => $family->id,
            'first_name' => 'Yusuf', 'last_name' => 'Khan', 'gender' => 'male',
            'phone' => '+1 555 0111', 'membership_type' => 'regular',
            'joined_at' => now()->subYear(), 'is_active' => true,
        ]);
        Member::create([
            'family_id' => $family->id,
            'first_name' => 'Aisha', 'last_name' => 'Khan', 'gender' => 'female',
            'membership_type' => 'regular', 'is_active' => true,
        ]);

        PrayerTime::create([
            'date' => today(),
            'fajr' => '05:15', 'dhuhr' => '13:00', 'asr' => '16:30',
            'maghrib' => '19:45', 'isha' => '21:15', 'jumuah' => '13:30',
        ]);

        Event::create([
            'title' => 'Friday Khutbah', 'description' => 'Weekly Jumuah sermon.',
            'starts_at' => now()->next('Friday')->setTime(13, 0),
            'location' => 'Main Hall', 'type' => 'lecture', 'is_public' => true,
        ]);

        Announcement::create([
            'title' => 'Ramadan Timetable Released',
            'body' => 'The Ramadan prayer and iftar timetable is now available.',
            'published_at' => now(), 'is_pinned' => true,
        ]);

        $cat = DonationCategory::create(['name' => 'General Sadaqah', 'is_active' => true]);
        Donation::create([
            'donation_category_id' => $cat->id, 'member_id' => $member->id,
            'donor_name' => 'Yusuf Khan', 'amount' => 250.00, 'currency' => 'USD',
            'method' => 'card', 'donated_at' => now(),
        ]);

        $incomeCat = FinanceCategory::create(['name' => 'Donations', 'type' => 'income']);
        $expenseCat = FinanceCategory::create(['name' => 'Utilities', 'type' => 'expense']);
        FinanceTransaction::create([
            'finance_category_id' => $incomeCat->id, 'type' => 'income',
            'amount' => 250.00, 'occurred_on' => now(), 'description' => 'Card donation',
        ]);
        FinanceTransaction::create([
            'finance_category_id' => $expenseCat->id, 'type' => 'expense',
            'amount' => 120.00, 'occurred_on' => now(), 'description' => 'Electricity bill',
        ]);

        ZakatRecord::create([
            'member_id' => $member->id, 'donor_name' => 'Yusuf Khan',
            'amount' => 500.00, 'type' => 'zakat', 'year' => (int) now()->year,
            'paid_at' => now(),
        ]);

        $campaign = Campaign::create([
            'title' => 'New Roof Appeal', 'description' => 'Raising funds to repair the roof.',
            'goal_amount' => 20000, 'raised_amount' => 6500,
            'starts_on' => now()->subMonth(), 'ends_on' => now()->addMonths(2), 'status' => 'active',
        ]);
        Pledge::create([
            'campaign_id' => $campaign->id, 'member_id' => $member->id,
            'pledger_name' => 'Yusuf Khan', 'amount' => 1000, 'fulfilled_amount' => 500,
            'pledged_at' => now(), 'status' => 'partial',
        ]);

        $class = MadrasaClass::create([
            'name' => 'Quran Beginners', 'teacher_name' => 'Ustadh Bilal',
            'schedule' => 'Sat & Sun 10:00–12:00', 'capacity' => 20, 'level' => 'beginner',
            'is_active' => true,
        ]);
        $student = Student::create([
            'madrasa_class_id' => $class->id, 'member_id' => $member->id,
            'first_name' => 'Bilal', 'last_name' => 'Khan', 'gender' => 'male',
            'guardian_name' => 'Yusuf Khan', 'guardian_phone' => '+1 555 0111',
            'enrolled_at' => now()->subMonths(3), 'is_active' => true,
        ]);
        HifzProgress::create([
            'student_id' => $student->id, 'surah' => 'Al-Baqarah',
            'ayah_from' => 1, 'ayah_to' => 20, 'juz' => 1, 'status' => 'memorizing',
            'assessed_on' => now(), 'grade' => 'B+',
        ]);
        MadrasaFee::create([
            'student_id' => $student->id, 'amount' => 40.00,
            'period' => now()->format('Y-m'), 'due_on' => now()->endOfMonth(), 'status' => 'pending',
        ]);

        Janazah::create([
            'deceased_name' => 'Hajja Fatima', 'gender' => 'female',
            'date_of_death' => now()->subDays(5), 'date_of_burial' => now()->subDays(4),
            'age' => 82, 'burial_location' => 'Garden of Peace Cemetery',
            'next_of_kin' => 'Ibrahim', 'contact_phone' => '+1 555 0199',
        ]);

        Nikah::create([
            'groom_name' => 'Omar Siddiqui', 'bride_name' => 'Mariam Ali',
            'nikah_date' => now()->subWeek(), 'wali_name' => 'Hassan Ali',
            'mahr_amount' => 5000, 'witness1' => 'Ahmed', 'witness2' => 'Tariq',
            'officiant' => 'Imam Abdullah', 'certificate_no' => 'NIK-0001',
        ]);

        Certificate::create([
            'member_id' => $member->id, 'type' => 'membership',
            'recipient_name' => 'Yusuf Khan', 'issued_on' => now(),
            'reference_no' => 'CERT-0001', 'details' => 'Annual membership certificate.',
        ]);

        $tenancy->forget();
    }
}
