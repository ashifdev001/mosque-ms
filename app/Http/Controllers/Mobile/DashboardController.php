<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\PrayerTime;
use App\Support\Mobile;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $persona = Mobile::persona($user);

        // Super-admins get the cross-tenant overview instead of a mosque home.
        if ($persona === 'super') {
            return redirect()->route('mobile.admin');
        }

        // Offer to enroll for push on entry (no-op off-device).
        Mobile::enrollPush();

        $today = PrayerTime::whereDate('date', today())->first();

        return view('mobile.home', [
            'persona' => $persona,
            'mosque' => $user->mosque,
            'today' => $today,
            'nextPrayer' => $this->nextPrayer($today),
            'announcements' => Announcement::latest('published_at')->latest()->take(3)->get(),
            'events' => Event::where('starts_at', '>=', now())->orderBy('starts_at')->take(3)->get(),
        ]);
    }

    /**
     * Work out the next upcoming prayer from today's timetable.
     *
     * @return array{name: string, time: string}|null
     */
    private function nextPrayer(?PrayerTime $today): ?array
    {
        if (! $today) {
            return null;
        }

        $slots = [
            'Fajr' => $today->fajr,
            'Dhuhr' => $today->dhuhr,
            'Asr' => $today->asr,
            'Maghrib' => $today->maghrib,
            'Isha' => $today->isha,
        ];

        $now = now();

        foreach ($slots as $name => $time) {
            if (! $time) {
                continue;
            }

            $at = Carbon::parse($today->date->format('Y-m-d') . ' ' . $time);

            if ($at->greaterThanOrEqualTo($now)) {
                return ['name' => $name, 'time' => $at->format('g:i A')];
            }
        }

        // All of today's prayers have passed — point to tomorrow's Fajr.
        return $today->fajr
            ? ['name' => 'Fajr (tomorrow)', 'time' => Carbon::parse($today->fajr)->format('g:i A')]
            : null;
    }
}
