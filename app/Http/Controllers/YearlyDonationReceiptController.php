<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class YearlyDonationReceiptController extends Controller
{
    public function __invoke(Request $request, int $year): Response
    {
        abort_if($year < 2000 || $year > now()->year, 404);

        $user = $request->user();

        $donations = Donation::where('user_id', $user->id)
            ->whereYear('date', $year)
            ->orderBy('date')
            ->get();

        $totalAmount = $donations->sum('amount');

        // Illustrative demo tax deduction calculation (e.g. 37% estimated tax benefit)
        $deductionRate = 0.37;
        $estimatedTaxRelief = $totalAmount * $deductionRate;
        $netContributionCost = $totalAmount - $estimatedTaxRelief;

        $pdf = Pdf::loadView('pdf.yearly-donation-summary', [
            'user' => $user,
            'year' => $year,
            'donations' => $donations,
            'totalAmount' => $totalAmount,
            'collection' => $totalAmount * 0.50,
            'research' => $totalAmount * 0.30,
            'processing' => $totalAmount * 0.20,
            'charityRsin' => '8642.19.705 (Demo ANBI)',
            'deductionRate' => $deductionRate * 100,
            'estimatedTaxRelief' => $estimatedTaxRelief,
            'netContributionCost' => $netContributionCost,
        ]);

        return $pdf->download("annual-donation-statement-{$year}.pdf");
    }
}
