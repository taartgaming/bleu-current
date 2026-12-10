<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    // Show the donate page.
    public function index() {
        return view('donate');
    }

    public function store(Request $request) {
        // Validate before saving.
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'frequency' => 'required|in:one-time,weekly,monthly,yearly',
            'agree_terms' => 'accepted',
        ]);

        // Data the server knows and not from the form.
        $userId = Auth::id();
        $businessId = null;
        if (Auth::check()) {
            $businessId = Auth::user()->business_id;
        }

        if ($validated['frequency'] == 'one-time') {
            // One time -> a normal donation.
            Donation::create([
                'user_id' => $userId,
                'business_id' => $businessId,
                'amount' => $validated['amount'],
            ]);
        } else {
            // Weekly / monthly / yearly -> a subscription.
            // The database uses week, month, year.
            if ($validated['frequency'] == 'weekly') {
                $billingCycle = 'week';
            } elseif ($validated['frequency'] == 'monthly') {
                $billingCycle = 'month';
            } else {
                $billingCycle = 'year';
            }

            Subscription::create([
                'user_id' => $userId,
                'business_id' => $businessId,
                'amount' => $validated['amount'],
                'billing_cycle' => $billingCycle,
                'started_at' => now(),
            ]);
        }

        return back()->with('success', 'Thank you! Your donation of €' . $validated['amount'] . ' has been recorded.');
    }
}
