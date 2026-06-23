<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\DonationCategory;
use App\Support\Mobile;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function create()
    {
        return view('mobile.donate', [
            'persona' => Mobile::persona(auth()->user()),
            'categories' => DonationCategory::where('is_active', true)->orderBy('name')->get(),
            'suggested' => [10, 25, 50, 100, 250],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'donation_category_id' => ['nullable', 'exists:donation_categories,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', 'in:cash,card,bank,online'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user = auth()->user();

        Donation::create([
            'donation_category_id' => $data['donation_category_id'] ?? null,
            'donor_name' => $user->name,
            'amount' => $data['amount'],
            'currency' => 'USD',
            'method' => $data['method'],
            'donated_at' => today(),
            'notes' => $data['notes'] ?? null,
        ]);

        Mobile::haptic();
        Mobile::toast('Thank you for your donation! 🤲');

        return redirect()->route('mobile.home')
            ->with('flash', 'Jazāk Allāhu khayran — your donation of $' . number_format($data['amount'], 2) . ' was recorded.');
    }
}
