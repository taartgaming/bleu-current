<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $donations = Donation::where('user_id', $request->user()->id)
            ->latest('date')
            ->get();

        $donatedThisYear = $donations
            ->filter(fn(Donation $d) => $d->date->year === now()->year)
            ->sum('amount');

        $donationsCount = $donations->count();

        $activeMonthlyCount = $donations
            ->where('frequency', 'monthly')
            ->count();

        return view('donations.history', compact(
            'donations',
            'donatedThisYear',
            'donationsCount',
            'activeMonthlyCount'
        ));
    }
}
