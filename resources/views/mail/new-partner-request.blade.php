<!DOCTYPE html>
<html lang="en">
<body style="margin:0; padding:24px; background:#F2FCFD; font-family:Arial, sans-serif; color:#4A5568;">
<div
    style="max-width:560px; margin:0 auto; background:#ffffff; border:1px solid #E5E7EB; border-radius:12px; padding:32px;">
    <h1 style="margin:0 0 16px; font-size:22px; color:#001B3A;">New partner request</h1>

    <table style="width:100%; border-collapse:collapse; line-height:1.6;">
        <tr>
            <td style="padding:6px 0; width:140px; font-weight:bold; color:#001B3A;">Company</td>
            <td style="padding:6px 0;">{{ $partner->company }}</td>
        </tr>
        <tr>
            <td style="padding:6px 0; font-weight:bold; color:#001B3A;">Industry</td>
            <td style="padding:6px 0;">{{ $partner->industry }}</td>
        </tr>
        <tr>
            <td style="padding:6px 0; font-weight:bold; color:#001B3A;">Tagline</td>
            <td style="padding:6px 0;">{{ $partner->tagline ?: '—' }}</td>
        </tr>
        <tr>
            <td style="padding:6px 0; font-weight:bold; color:#001B3A;">Contact</td>
            <td style="padding:6px 0;">{{ $partner->contact_name }}</td>
        </tr>
        <tr>
            <td style="padding:6px 0; font-weight:bold; color:#001B3A;">Email</td>
            <td style="padding:6px 0;">
                <a href="mailto:{{ $partner->email }}" style="color:#0089A0;">{{ $partner->email }}</a>
            </td>
        </tr>
    </table>

    <p style="margin:24px 0 0; line-height:1.6;">
        Reply to this email to contact them directly. After the conversation, fill in
        <code>amount</code> and <code>confirmed_at</code> to show them on the partners page.
    </p>
</div>
</body>
</html>
