<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPartnerController extends Controller
{
    private const STATUSES = ['pending', 'confirmed', 'all'];

    // List of partner requests, filtered on pending / confirmed / all.
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), self::STATUSES, true)
            ? $request->query('status')
            : 'pending';

        $partners = Partner::query()
            ->when($status === 'pending', fn($query) => $query->pending())
            ->when($status === 'confirmed', fn($query) => $query->confirmed())
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.partners.index', [
            'partners' => $partners,
            'status' => $status,
            'counts' => [
                'pending' => Partner::pending()->count(),
                'confirmed' => Partner::confirmed()->count(),
                'all' => Partner::count(),
            ],
        ]);
    }

    // Accept a request (or change the amount of an accepted partner).
    public function confirm(Request $request, Partner $partner): RedirectResponse
    {
        // Own error bag per partner, so an error only shows on the row it belongs to.
        $data = $request->validateWithBag('partner' . $partner->id, [
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
        ]);

        $wasConfirmed = $partner->confirmed_at !== null;

        // confirmed_at is not in $fillable, so set it directly.
        $partner->amount = $data['amount'];
        $partner->confirmed_at ??= now();
        $partner->save();

        return back()->with('status', $wasConfirmed
            ? "Amount for “{$partner->company}” updated."
            : "“{$partner->company}” is now a partner and shows on the Our partners page.");
    }

    // Take a partner off the public page again (back to pending).
    public function unconfirm(Partner $partner): RedirectResponse
    {
        $partner->confirmed_at = null;
        $partner->save();

        return back()->with('status', "“{$partner->company}” is back to pending and no longer shown publicly.");
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $partner->delete();

        return back()->with('status', "Request from “{$partner->company}” deleted.");
    }
}
