<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DonationReceiptController extends Controller
{
    public function __invoke(Donation $donation): Response
    {
        Gate::authorize('view', $donation);

        $deductionRate = 0.37;
        $estimatedTaxRelief = $donation->amount * $deductionRate;
        $netContributionCost = $donation->amount - $estimatedTaxRelief;

        $pdf = Pdf::loadView('pdf.donation-receipt', [
            'donation' => $donation,
            'charityRsin' => '8642.19.705 (Demo ANBI)',
            'deductionRate' => $deductionRate * 100, 'estimatedTaxRelief' => $estimatedTaxRelief,
            'netContributionCost' => $netContributionCost,
        ]);

        return $pdf->download("donation-receipt-{$donation->id}.pdf");
    }
}
