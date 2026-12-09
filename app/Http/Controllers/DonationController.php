<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(): View
    {
        return view('donate'); // adjust to match your blade filename
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'frequency' => ['required', 'in:one-time,weekly,monthly,yearly'],
            'agree_terms' => ['accepted'],
        ]);

        Donation::create([
            'user_id' => $request->user()?->id,
            'amount' => $validated['amount'],
            'frequency' => $validated['frequency'],
        ]);

        return back()->with(
            'success',
            "Thank you! Your €{$validated['amount']} ({$validated['frequency']}) donation has been recorded."
        );
    }
}
