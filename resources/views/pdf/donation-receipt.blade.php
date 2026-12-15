<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donation Receipt #{{ $donation->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #062333;
            padding: 32px;
            font-size: 12px;
            line-height: 1.5;
        }

        .badge {
            display: inline-block;
            background: #EDF5F8;
            color: #00A8C6;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 0.08em;
        }

        h1 {
            font-size: 22px;
            margin: 14px 0 4px;
            color: #062333;
        }

        .subtitle {
            color: #64748b;
            margin: 0 0 24px;
            font-size: 12px;
        }

        table.details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        table.details td {
            padding: 11px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        td.label {
            color: #64748b;
        }

        td.value {
            text-align: right;
            font-weight: bold;
        }

        .tax-box {
            background: #F8FAFC;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 24px;
        }

        .tax-box table {
            width: 100%;
            border-collapse: collapse;
        }

        .tax-box td {
            border: none;
            padding: 4px 0;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .tax-highlight {
            font-size: 15px;
            font-weight: bold;
            color: #059669;
        }

        .disclaimer {
            margin-top: 10px;
            font-size: 10px;
            color: #64748b;
        }

        .footer {
            margin-top: 32px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            font-size: 11px;
            color: #64748b;
        }
    </style>
</head>
<body>
<span class="badge">OFFICIAL DONATION RECEIPT</span>
<h1>Thank you for your contribution</h1>
<p class="subtitle">Receipt #{{ $donation->id }} &middot; Issued on {{ now()->format('d M Y') }}</p>

<table class="details">
    <tr>
        <td class="label">Donor</td>
        <td class="value">{{ $donation->user->name ?? 'Supporter' }} ({{ $donation->user->email ?? '' }})</td>
    </tr>
    <tr>
        <td class="label">Donation Date</td>
        <td class="value">{{ $donation->date->format('d M Y, H:i') }}</td>
    </tr>
    <tr>
        <td class="label">Frequency</td>
        <td class="value">{{ $donation->frequency === 'one-time' ? 'One-time' : ucfirst($donation->frequency) }}</td>
    </tr>
    <tr>
        <td class="label">Fund Allocation</td>
        <td class="value">50% Collection &middot; 30% Research &middot; 20% Processing</td>
    </tr>
    <tr>
        <td class="label">Total Amount</td>
        <td class="value" style="font-size: 16px; color: #00A8C6;">
            €{{ number_format($donation->amount, 2, ',', '.') }}</td>
    </tr>
</table>

<!-- Illustrative Tax Deduction Summary -->
<div class="tax-box">
    <table>
        <tr>
            <td class="bold" style="font-size: 13px; padding-bottom: 8px;">Estimated Tax Deduction Summary</td>
            <td class="right" style="font-size: 11px; color: #64748b; padding-bottom: 8px;">
                RSIN: {{ $charityRsin }}</td>
        </tr>
        <tr>
            <td style="color: #475569;">Eligible Deductible Contribution</td>
            <td class="right bold">€{{ number_format($donation->amount, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="color: #475569;">Estimated Tax Relief ({{ number_format($deductionRate, 0) }}% illustrative
                rate)
            </td>
            <td class="right tax-highlight">- €{{ number_format($estimatedTaxRelief, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="bold" style="padding-top: 8px; border-top: 1px solid #e2e8f0;">Estimated Net Contribution Cost
            </td>
            <td class="right bold" style="padding-top: 8px; border-top: 1px solid #e2e8f0;">
                €{{ number_format($netContributionCost, 2, ',', '.') }}</td>
        </tr>
    </table>
    <p class="disclaimer">
        * Sample calculation for demonstration purposes only. Actual tax deductibility depends on local statutory
        thresholds and periodic gift agreements.
    </p>
</div>

<p class="footer">
    Bleu Current Ocean Cleanup Initiative &middot; RSIN {{ $charityRsin }} &middot; Official Donor Receipt.<br>
    Thank you for helping keep plastic out of our oceans.
</p>
</body>
</html>
