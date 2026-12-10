<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class UserProfileController extends Controller
{
    // /me -> go to your own profile page.
    public function me() {
        return redirect()->route('users.show', Auth::user());
    }

    // Public profile page: /users/{slug}
    public function show(User $user) {
        $totalDonated = $user->donations()->sum('amount');
        $lastDonation = $user->donations()->latest()->first();

        // Leaderboard: count how many users donated more than this user.
        $rank = null;
        if ($totalDonated > 0) {
            $rank = 1;
            foreach (User::all() as $otherUser) {
                if ($otherUser->donations()->sum('amount') > $totalDonated) {
                    $rank++;
                }
            }
        }

        // Newest badges first.
        $badges = $user->badges()->orderBy('earned_at', 'desc')->get();

        // The last 4 completed challenges.
        $challenges = $user->challenges()
            ->whereNotNull('completed_at')
            ->orderBy('completed_at', 'desc')
            ->take(4)
            ->get();

        // Add the donated amount and "x days ago" to every challenge for the view.
        foreach ($challenges as $challenge) {
            $donation = Donation::find($challenge->pivot->donation_id);

            $challenge->donated = $donation ? $donation->amount : null;
            $challenge->completed = Carbon::parse($challenge->pivot->completed_at)->diffForHumans();
        }

        return view('personal', [
            'user' => $user,
            'isOwnProfile' => Auth::id() == $user->id,
            'totalDonated' => $totalDonated,
            'lastDonation' => $lastDonation,
            'rank' => $rank,
            'badges' => $badges,
            'challenges' => $challenges,
        ]);
    }
}
