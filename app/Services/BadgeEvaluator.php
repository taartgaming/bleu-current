<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BadgeEvaluator
{
    public function evaluate(User $user): void
    {
        $donationCount = $user->donations()->count();
        $maxSingleDonation = (float)$user->donations()->max('amount');
        $totalDonated = (float)$user->donations()->sum('amount');
        $hasSubscription = $user->subscriptions()->exists();
        $isPartner = DB::table('partners')
            ->where('email', $user->email)
            ->exists();

        $alreadyEarnedIds = $user->badges()->pluck('badges.id')->all();

        $newBadges = Badge::whereNotIn('id', $alreadyEarnedIds)
            ->get()
            ->filter(function (Badge $badge) use (
                $donationCount,
                $maxSingleDonation,
                $totalDonated,
                $hasSubscription,
                $isPartner
            ) {
                return match ($badge->rule_type) {
                    'donation_count' => $donationCount >= (int)$badge->target_value,
                    'single_donation' => $maxSingleDonation >= (float)$badge->target_value,
                    'total_donated' => $totalDonated >= (float)$badge->target_value,
                    'has_subscription' => $hasSubscription,
                    'is_partner' => $isPartner,
                    default => false,
                };
            });

        if ($newBadges->isNotEmpty()) {
            $attachData = $newBadges->mapWithKeys(fn(Badge $badge) => [
                $badge->id => ['earned_at' => now()],
            ])->all();

            $user->badges()->attach($attachData);
        }
    }
}
