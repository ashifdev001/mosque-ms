<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Donation;
use App\Models\MadrasaFee;
use App\Models\Member;
use App\Support\Mobile;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        abort_unless(Mobile::persona($user) === 'staff', 403);

        return view('mobile.staff.home', [
            'persona' => 'staff',
            'user' => $user,
            'stats' => [
                'donations_today' => (float) Donation::whereDate('donated_at', today())->sum('amount'),
                'members' => Member::count(),
                'fees_pending' => MadrasaFee::where('status', 'pending')->count(),
            ],
            'can' => [
                'donations' => $user->can('manage donations'),
                'announcements' => $user->can('manage announcements'),
                'members' => $user->can('manage members'),
                'madrasa' => $user->can('manage madrasa'),
            ],
        ]);
    }

    public function createAnnouncement()
    {
        abort_unless(auth()->user()->can('manage announcements'), 403);

        return view('mobile.staff.announcement', ['persona' => 'staff']);
    }

    public function storeAnnouncement(Request $request)
    {
        abort_unless(auth()->user()->can('manage announcements'), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        Announcement::create([
            'title' => $data['title'],
            'body' => $data['body'],
            'is_pinned' => $request->boolean('is_pinned'),
            'published_at' => now(),
        ]);

        Mobile::haptic();
        Mobile::toast('Announcement posted');

        return redirect()->route('mobile.announcements')
            ->with('flash', 'Announcement published.');
    }

    public function members()
    {
        abort_unless(auth()->user()->can('manage members'), 403);

        return view('mobile.staff.members', [
            'persona' => 'staff',
            'members' => Member::with('family')->orderBy('first_name')->get(),
        ]);
    }

    public function fees()
    {
        abort_unless(auth()->user()->can('manage madrasa'), 403);

        return view('mobile.staff.fees', [
            'persona' => 'staff',
            'fees' => MadrasaFee::with('student')->orderByRaw("status = 'paid'")
                ->orderBy('due_on')->get(),
        ]);
    }

    public function markFeePaid(MadrasaFee $fee)
    {
        abort_unless(auth()->user()->can('manage madrasa'), 403);
        // Route binding resolves before the tenant scope is active, so verify
        // the record belongs to the user's mosque explicitly.
        abort_unless($fee->mosque_id === auth()->user()->mosque_id, 404);

        $fee->update(['status' => 'paid', 'paid_on' => today()]);

        Mobile::haptic();
        Mobile::toast('Fee marked as paid');

        return back()->with('flash', 'Fee marked as paid.');
    }
}
