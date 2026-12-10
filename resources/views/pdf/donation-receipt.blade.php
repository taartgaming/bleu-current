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
            font-size: 13px;
        }

        .badge {
            background: #EDF5F8;
            color: #00A8C6;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
        }

        h1 {
            font-size: 24px;
            margin: 16px 0 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
        }

        td {
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        td.label {
            color: #64748b;
        }

        td.value {
            text-align: right;
            font-weight: bold;
        }

        .footer {
            margin-top: 36px;
            font-size: 11px;
            color: #64748b;
        }
    </style>
</head>
<body>
<span class="badge">OFFICIAL DONATION RECEIPT</span>
<h1>Thank you for your contribution</h1>
<p>Receipt #{{ $donation->id }} &middot; Issued on {{ now()->format('d M Y') }}</p>

<table>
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
        <td class="label">Total Amount</td>
        <td class="value" style="font-size: 16px; color: #00A8C6;">
            €{{ number_format($donation->amount, 2, ',', '.') }}</td>
    </tr>
</table>

<p class="footer">
    Fund allocation: 50% Collection, 30% Research, 20% Responsible Processing.<br>
    Thank you for helping keep plastic out of our oceans.
</p>
</body>
</html>
