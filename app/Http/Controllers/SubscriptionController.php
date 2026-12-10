<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    // Change the amount or how often the user pays.
    public function update(Request $request, Subscription $subscription): RedirectResponse
    {
        $this->ensureOwnedAndOpen($subscription);

        $validated = $request->validateWithBag('subscription'.$subscription->id, [
            'amount' => 'required|numeric|min:1|max:100000',
            'billing_cycle' => 'required|in:week,month,year',
        ]);

        $subscription->update($validated);

        return back()->with('subscription-status', 'Your subscription has been updated.');
    }

    // Active -> paused. No payments while paused.
    public function pause(Subscription $subscription): RedirectResponse
    {
        $this->ensureOwnedAndOpen($subscription);

        $subscription->update(['status' => 'paused']);

        return back()->with('subscription-status', 'Your subscription is paused.');
    }

    // Paused -> active again.
    public function resume(Subscription $subscription): RedirectResponse
    {
        $this->ensureOwnedAndOpen($subscription);

        $subscription->update(['status' => 'active']);

        return back()->with('subscription-status', 'Your subscription is active again.');
    }

    // Cancelled is final: it can not be resumed or changed anymore.
    public function cancel(Subscription $subscription): RedirectResponse
    {
        $this->ensureOwnedAndOpen($subscription);

        $subscription->update(['status' => 'cancelled']);

        return back()->with('subscription-status', 'Your subscription has been cancelled.');
    }

    // Users may only change their own subscriptions, and only while they are not cancelled.
    private function ensureOwnedAndOpen(Subscription $subscription): void
    {
        abort_unless($subscription->user_id == Auth::id(), 403);
        abort_if($subscription->isCancelled(), 403);
    }
}
