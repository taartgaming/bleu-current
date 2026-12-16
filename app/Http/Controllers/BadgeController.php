<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BadgeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $earnedByBadgeId = $user
            ? $user->badges()->get()->keyBy('id')
            : collect();

        $totalDonated = $user ? (float)$user->donations()->sum('amount') : 0;
        $donationCount = $user ? $user->donations()->count() : 0;
        $maxSingleDonation = $user ? (float)$user->donations()->max('amount') : 0;
        $hasSubscription = $user ? $user->subscriptions()->exists() : false;

        $badges = Badge::all()->map(function (Badge $badge) use (
            $earnedByBadgeId,
            $totalDonated,
            $donationCount,
            $maxSingleDonation,
            $hasSubscription
        ) {
            $earnedBadge = $earnedByBadgeId->get($badge->id);

            [$current, $target, $progressText] = match ($badge->rule_type) {
                'donation_count' => [$donationCount, (int)$badge->target_value, "{$donationCount} / {$badge->target_value} donations"],
                'single_donation' => [$maxSingleDonation, (float)$badge->target_value, '€' . number_format($maxSingleDonation, 0) . ' / €' . number_format($badge->target_value, 0)],
                'total_donated' => [$totalDonated, (float)$badge->target_value, '€' . number_format($totalDonated, 0) . ' / €' . number_format($badge->target_value, 0)],
                'has_subscription' => [$hasSubscription ? 1 : 0, 1, $hasSubscription ? 'Active subscription' : 'No subscription yet'],
                default => [0, 1, ''],
            };

            $badge->is_earned = $earnedBadge !== null;
            $badge->earned_at = $earnedBadge?->pivot?->earned_at;
            $badge->progress_percent = $badge->is_earned
                ? 100
                : ($target > 0 ? (int)min(100, round(($current / $target) * 100)) : 0);
            $badge->progress_text = $badge->is_earned ? 'Unlocked' : $progressText;

            return $badge;
        });
        

        $earnedCount = $badges->where('is_earned', true)->count();

        return view('badges.index', compact('badges', 'earnedCount'));
    }
}
