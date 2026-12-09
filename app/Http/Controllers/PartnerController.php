<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PartnerController extends Controller
{
    private const GOAL = 1500000;

    // Become a Partner page
    public function index()
    {
        $raised = (int) Partner::confirmed()->sum('amount');
        $remaining = max(0, self::GOAL - $raised);

        return view('partner', [
            'goal' => self::GOAL,
            'raised' => $raised,
            'percent' => min(100, (int) floor($raised / self::GOAL * 100)),
            'partnerCount' => Partner::confirmed()->count(),
            'goalShort' => $this->short(self::GOAL),
            'raisedShort' => $this->short($raised),
            'remaining' => $remaining,
            'remainingShort' => $this->short($remaining),
        ]);
    }
    
    public function overview()
    {
        $partners = Partner::confirmed()
            ->orderBy('company')
            ->get(['company', 'industry', 'tagline']);

        $raised = (int)Partner::confirmed()->sum('amount');

        return view('ourPartners', [
            'partners' => $partners,
            'raisedShort' => $this->short($raised),
            'goalShort' => $this->short(self::GOAL),
            'percent' => min(100, (int)floor($raised / self::GOAL * 100)),
        ]);
    }

    // Our Partners page
    public function directory()
    {
        $partners = Partner::confirmed()
            ->orderBy('company', 'asc')
            ->get();

        return view('ourPartners', [
            'partners' => $partners,
        ]);
    }

    // Store a new partner application
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => ['required', 'integer', 'min:1', 'max:10000000'],
            'company' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:80'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'consent' => ['accepted'],
        ]);

        if ($validator->fails()) {
            return redirect()->to(route('partner.index') . '#pledge')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        // New applications remain unconfirmed until approved.
        Partner::create([
            ...collect($validated)->except('consent')->all(),
            'consented_at' => now(),
            'confirmed_at' => now(),
        ]);

        return redirect()->route('partners.index')
            ->with('status', 'Thank you for becoming a Blue Current partner!');
    }

    // Format amounts: 1000000 = $1.5M, 100000 = $100K
    private function short(int $amount): string
    {
        foreach ([1000000 => 'M', 1000 => 'K'] as $size => $suffix) {
            if ($amount >= $size) {
                return '$' . rtrim(rtrim(number_format($amount / $size, 1), '0'), '.') . $suffix;
            }
        }

        return '$' . number_format($amount);
    }
}
