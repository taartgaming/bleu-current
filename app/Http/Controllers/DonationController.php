<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Subscription;
use App\Services\BadgeEvaluator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    // Show the donate page.
    public function index()
    {
        return view('donate');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'frequency' => 'required|in:one-time,weekly,monthly,yearly',
            'agree_terms' => 'accepted',
        ]);

        $userId = Auth::id();
        $businessId = Auth::check() ? Auth::user()->business_id : null;

        // 1. Always record the initial donation payment so it appears in Donation History
        Donation::create([
            'user_id' => $userId,
            'business_id' => $businessId,
            'amount' => $validated['amount'],
            'frequency' => $validated['frequency'], // remove this line if your donations table dropped 'frequency'
            'date' => now(),
        ]);
        if (Auth::check()) {
            app(BadgeEvaluator::class)->evaluate(Auth::user());
        }

        // 2. If recurring, also create the active subscription
        if ($validated['frequency'] !== 'one-time') {
            $billingCycle = match ($validated['frequency']) {
                'weekly' => 'week',
                'monthly' => 'month',
                'yearly' => 'year',
            };

            Subscription::create([
                'user_id' => $userId,
                'business_id' => $businessId,
                'amount' => $validated['amount'],
                'billing_cycle' => $billingCycle,
                'started_at' => now(),
            ]);
        }

        return back()->with('status', 'Thank you! Your donation of €' . $validated['amount'] . ' has been recorded.');
    }
}
