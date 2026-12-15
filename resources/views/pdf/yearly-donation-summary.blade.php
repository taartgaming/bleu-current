<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Annual Donation Statement {{ $year }}</title>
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

        .summary-box {
            background: #EDF5F8;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 18px;
        }

        .tax-box {
            background: #F8FAFC;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 24px;
        }

        .summary-box table,
        .tax-box table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-box td,
        .tax-box td {
            border: none;
            padding: 4px 0;
        }

        .total-value {
            font-size: 20px;
            font-weight: bold;
            color: #00A8C6;
        }

        .tax-highlight {
            font-size: 15px;
            font-weight: bold;
            color: #059669;
        }

        h2 {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            margin: 24px 0 10px;
        }

        table.ledger {
            width: 100%;
            border-collapse: collapse;
        }

        table.ledger th {
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            color: #64748b;
            border-bottom: 2px solid #cbd5e1;
            padding: 8px 4px;
        }

        table.ledger td {
            padding: 9px 4px;
            border-bottom: 1px solid #e2e8f0;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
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
<span class="badge">ANNUAL GIVING STATEMENT &middot; {{ $year }}</span>
<h1>Year-End Ocean Impact Summary</h1>
<p class="subtitle">
    Prepared for <strong>{{ $user->name }}</strong> ({{ $user->email }}) &middot; Issued {{ now()->format('d M Y') }}
</p>

<!-- Annual Totals -->
<div class="summary-box">
    <table>
        <tr>
            <td>Total Donated in {{ $year }}
                ({{ $donations->count() }} {{ $donations->count() === 1 ? 'contribution' : 'contributions' }})
            </td>
            <td class="right total-value">€{{ number_format($totalAmount, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="color: #475569;">Collection (50%)</td>
            <td class="right bold">€{{ number_format($collection, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="color: #475569;">Research &amp; Monitoring (30%)</td>
            <td class="right bold">€{{ number_format($research, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="color: #475569;">Responsible Processing (20%)</td>
            <td class="right bold">€{{ number_format($processing, 2, ',', '.') }}</td>
        </tr>
    </table>
</div>

<!-- Illustrative Tax Deduction Summary -->
<div class="tax-box">
    <table>
        <tr>
            <td class="bold" style="font-size: 13px; padding-bottom: 8px;">Estimated Tax Deduction Summary</td>
            <td class="right" style="font-size: 11px; color: #64748b; padding-bottom: 8px;">
                RSIN: {{ $charityRsin }}</td>
        </tr>
        <tr>
            <td style="color: #475569;">Eligible Deductible Contributions ({{ $year }})</td>
            <td class="right bold">€{{ number_format($totalAmount, 2, ',', '.') }}</td>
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

<!-- Itemized Donations -->
<h2>Itemized Contributions ({{ $year }})</h2>

@if ($donations->isEmpty())
    <p style="color: #64748b;">No recorded donations for {{ $year }}.</p>
@else
    <table class="ledger">
        <thead>
        <tr>
            <th>Ref</th>
            <th>Date</th>
            <th>Type</th>
            <th class="right">Amount</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($donations as $donation)
            <tr>
                <td>#{{ $donation->id }}</td>
                <td>{{ $donation->date->format('d M Y') }}</td>
                <td>{{ $donation->frequency === 'one-time' ? 'One-time' : ucfirst($donation->frequency) }}</td>
                <td class="right bold">€{{ number_format($donation->amount, 2, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="3" class="bold" style="padding-top: 12px;">Total for {{ $year }}</td>
            <td class="right bold" style="padding-top: 12px; color: #00A8C6;">
                €{{ number_format($totalAmount, 2, ',', '.') }}
            </td>
        </tr>
        </tbody>
    </table>
@endif

<p class="footer">
    Bleu Current Ocean Cleanup Initiative &middot; RSIN {{ $charityRsin }} &middot; Official Annual Donor Statement.<br>
    Please retain this document for your personal or tax records.
</p>
</body>
</html>
