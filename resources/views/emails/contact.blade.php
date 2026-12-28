<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Contact Portfolio</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f5f7; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f7; padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background-color:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb;">

                    <tr>
                        <td style="background-color:#111827; padding:28px 32px;">
                            <p style="margin:0; font-size:12px; letter-spacing:2px; text-transform:uppercase; color:#9ca3af;">Portfolio Naufal</p>
                            <h1 style="margin:8px 0 0; font-size:22px; color:#ffffff;">Pesan Baru dari Website</h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:28px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                                <tr>
                                    <td width="90" style="padding:8px 0; color:#6b7280;">Nama</td>
                                    <td style="padding:8px 0; font-weight:bold;">{{ $data['nama'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#6b7280;">Email</td>
                                    <td style="padding:8px 0;">
                                        <a href="mailto:{{ $data['email'] }}" style="color:#2563eb; text-decoration:none;">{{ $data['email'] }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#6b7280;">Subjek</td>
                                    <td style="padding:8px 0;">{{ $data['subject'] }}</td>
                                </tr>
                            </table>

                            <p style="margin:24px 0 8px; font-size:14px; color:#6b7280;">Pesan</p>
                            <div style="background-color:#f9fafb; border-left:4px solid #2563eb; border-radius:6px; padding:16px 20px; font-size:15px; line-height:1.7;">
                                {!! nl2br(e($data['pesan'])) !!}
                            </div>

                            <p style="margin:28px 0 0;">
                                <a href="mailto:{{ $data['email'] }}?subject={{ rawurlencode('Re: ' . $data['subject']) }}" style="display:inline-block; background-color:#2563eb; color:#ffffff; text-decoration:none; font-size:14px; font-weight:bold; padding:12px 24px; border-radius:8px;">Balas Pesan</a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color:#f9fafb; border-top:1px solid #e5e7eb; padding:16px 32px; font-size:12px; color:#9ca3af;">
                            Email ini dikirim otomatis dari formulir Contact di website portfolio.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>