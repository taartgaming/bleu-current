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

        $pdf = Pdf::loadView('pdf.donation-receipt', [
            'donation' => $donation,
        ]);

        return $pdf->download("donation-receipt-{$donation->id}.pdf");
    }
}
