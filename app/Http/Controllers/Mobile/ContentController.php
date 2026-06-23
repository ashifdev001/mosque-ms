<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\Member;
use App\Models\PrayerTime;
use App\Models\Student;
use App\Support\Mobile;

class ContentController extends Controller
{
    public function prayerTimes()
    {
        return view('mobile.prayer-times', [
            'persona' => Mobile::persona(auth()->user()),
            'today' => PrayerTime::whereDate('date', today())->first(),
            'upcoming' => PrayerTime::whereDate('date', '>=', today())
                ->orderBy('date')->take(7)->get(),
        ]);
    }

    public function events()
    {
        return view('mobile.events', [
            'persona' => Mobile::persona(auth()->user()),
            'events' => Event::orderBy('starts_at')->get()->groupBy(
                fn ($e) => $e->starts_at->isPast() ? 'Past' : 'Upcoming'
            ),
        ]);
    }

    public function announcements()
    {
        return view('mobile.announcements', [
            'persona' => Mobile::persona(auth()->user()),
            'announcements' => Announcement::orderByDesc('is_pinned')
                ->latest('published_at')->latest()->get(),
        ]);
    }

    /** "Me" tab — the congregant's own record, madrasa enrolment and certificates. */
    public function profile()
    {
        $user = auth()->user();

        // Best-effort match of the logged-in user to a member record by email.
        $member = $user->email
            ? Member::where('email', $user->email)->first()
            : null;

        return view('mobile.profile', [
            'persona' => Mobile::persona($user),
            'user' => $user,
            'mosque' => $user->mosque,
            'member' => $member,
            'students' => $member
                ? Student::where('member_id', $member->id)->with('madrasaClass')->get()
                : collect(),
            'certificates' => $member
                ? Certificate::where('member_id', $member->id)->latest('issued_on')->get()
                : collect(),
        ]);
    }
}
