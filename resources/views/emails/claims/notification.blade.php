
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Užpildyta nauja forma</title>
</head>
<body style="margin:0;padding:0;background:#f4f7fb;font-family:Arial,Helvetica,sans-serif;color:#223a4e;">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background:#f4f7fb;padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="640" style="width:100%;max-width:640px;background:#ffffff;border:1px solid #e6edf5;border-radius:12px;overflow:hidden;">
                <tr>
                    <td style="background:#f8fbff;padding:24px;text-align:center;border-bottom:1px solid #e6edf5;">
                        <img src="{{ $logoUrl }}" alt="Sit&Go" width="180" style="display:block;margin:0 auto;max-width:180px;height:auto;">
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px 28px 16px 28px;">
                        <h1 style="margin:0 0 10px 0;font-size:24px;line-height:1.2;color:#223a4e;">Užpildyta nauja forma</h1>
                        <p style="margin:0;font-size:15px;line-height:1.6;color:#38556f;">
                            Sveiki!<br>
                            Užpildyta nauja forma
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px 28px 16px 28px;">
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse:collapse;">
                            <tr>
                                <td style="padding:10px 12px;background:#f8fbff;border:1px solid #e6edf5;font-size:13px;color:#607d96;width:42%;">Pildantis asmuo</td>
                                <td style="padding:10px 12px;border:1px solid #e6edf5;font-size:14px;color:#223a4e;">{{ $claim->first_name }} {{ $claim->last_name }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px;background:#f8fbff;border:1px solid #e6edf5;font-size:13px;color:#607d96;width:42%;">Valstybinis numeris</td>
                                <td style="padding:10px 12px;border:1px solid #e6edf5;font-size:14px;color:#223a4e;">{{ $claim->repair_vehicle_plates }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px;background:#f8fbff;border:1px solid #e6edf5;font-size:13px;color:#607d96;width:42%;">Žalos numeris</td>
                                <td style="padding:10px 12px;border:1px solid #e6edf5;font-size:14px;color:#223a4e;">{{ $claim->claim_number }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px;background:#f8fbff;border:1px solid #e6edf5;font-size:13px;color:#607d96;width:42%;">Nuomojamas automobilis</td>
                                <td style="padding:10px 12px;border:1px solid #e6edf5;font-size:14px;color:#223a4e;">{{ $claim->rental_vehicle_make }} {{ $claim->rental_vehicle_model }} ({{ $claim->rental_vehicle_plates }})</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px;background:#f8fbff;border:1px solid #e6edf5;font-size:13px;color:#607d96;width:42%;">Odometras nuomos pradžioje</td>
                                <td style="padding:10px 12px;border:1px solid #e6edf5;font-size:14px;color:#223a4e;">{{ $claim->odometer_start }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px;background:#f8fbff;border:1px solid #e6edf5;font-size:13px;color:#607d96;width:42%;">Degalų lygis nuomos pradžioje</td>
                                <td style="padding:10px 12px;border:1px solid #e6edf5;font-size:14px;color:#223a4e;">{{ $claim->fuel_level_start }}/8</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px;background:#f8fbff;border:1px solid #e6edf5;font-size:13px;color:#607d96;width:42%;">Data nuo</td>
                                <td style="padding:10px 12px;border:1px solid #e6edf5;font-size:14px;color:#223a4e;">{{ $claim->rental_start?->format('Y-m-d') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px;background:#f8fbff;border:1px solid #e6edf5;font-size:13px;color:#607d96;width:42%;">Data iki</td>
                                <td style="padding:10px 12px;border:1px solid #e6edf5;font-size:14px;color:#223a4e;">{{ $claim->rental_end?->format('Y-m-d') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px;background:#f8fbff;border:1px solid #e6edf5;font-size:13px;color:#607d96;width:42%;">Telefonas</td>
                                <td style="padding:10px 12px;border:1px solid #e6edf5;font-size:14px;color:#223a4e;">{{ $claim->phone }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px;background:#f8fbff;border:1px solid #e6edf5;font-size:13px;color:#607d96;width:42%;">El. paštas</td>
                                <td style="padding:10px 12px;border:1px solid #e6edf5;font-size:14px;color:#223a4e;">{{ $claim->email }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px 28px 24px 28px;">
                        <a style="display:inline-block;padding:12px 18px;background:#2ecc71;color:#ffffff;text-decoration:none;border-radius:8px;font-size:14px;font-weight:bold;" target="_blank" href="{{ $claimEditUrl }}">
                            Peržiūrėti sistemoje
                        </a>
                    </td>
                </tr>
                <tr>
                    <td style="padding:18px 28px;background:#f8fbff;border-top:1px solid #e6edf5;">
                        <p style="margin:0;font-size:12px;line-height:1.5;color:#7c93a9;">
                            This is an automated message from Sit&Go. Please do not reply directly to this email.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
