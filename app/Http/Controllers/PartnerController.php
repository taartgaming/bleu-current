<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Mail\NewPartnerRequest;
use App\Mail\PartnerRequestReceived;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PartnerController extends Controller
{
    private const GOAL = 1500000;

    public function index()
    {
        $raised = (int)Partner::confirmed()->sum('amount');
        $remaining = max(0, self::GOAL - $raised);

        return view('partner', [
            'goal' => self::GOAL,
            'raised' => $raised,
            'percent' => min(100, (int)floor($raised / self::GOAL * 100)),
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

        return view('ourpartners', [
            'partners' => $partners,
            'raisedShort' => $this->short($raised),
            'goalShort' => $this->short(self::GOAL),
            'percent' => min(100, (int)floor($raised / self::GOAL * 100)),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:80'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        if ($validator->fails()) {
            return redirect()->to(route('partner.index') . '#pledge')
                ->withErrors($validator)
                ->withInput();
        }

        $partner = Partner::create($validator->validated());

        try {
            Mail::to($partner->email, $partner->contact_name)->send(new PartnerRequestReceived($partner));

            if ($team = config('mail.partner_team_address')) {
                Mail::to($team)->send(new NewPartnerRequest($partner));
            }
        } catch (\Throwable $e) {
            Log::error('Partner request mail failed', ['partner_id' => $partner->id, 'error' => $e->getMessage()]);
        }

        return redirect()->to(route('partner.index') . '#pledge')
            ->with('status', 'Thanks for reaching out! We\'ll be in touch soon for a friendly chat.');
    }

    // 1000000 -> "$1M", 100000 -> "$100K"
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
