<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo mensaje de {{ $name }}</title>
</head>
<body bgcolor="#1f2937" style="margin: 0; background-color: #1f2937; color: #f9fafb; font-family: Arial, Helvetica, sans-serif;">
    <div lang="es" style="margin: 0; padding: 24px 12px; background-color: #1f2937; color: #f9fafb; font-family: Arial, Helvetica, sans-serif;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#1f2937" style="background-color: #1f2937;">
            <tr>
                <td align="center" style="padding: 0;">
                    <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" bgcolor="#111827" style="max-width: 600px; width: 100%; background-color: #111827; border: 1px solid #374151; border-radius: 16px;">
                        <tr>
                            <td style="padding: 32px;">
                                <h1 style="margin: 0 0 8px; color: #ffffff; font-size: 24px; line-height: 32px; mso-line-height-rule: exactly;">
                                    Nuevo mensaje de contacto
                                </h1>
                                <p style="margin: 0 0 24px; color: #9ca3af; font-size: 14px; line-height: 20px; mso-line-height-rule: exactly;">
                                    Has recibido un mensaje desde tu portfolio.
                                </p>

                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 20px;">
                                    <tr>
                                        <td bgcolor="#1f2937" style="padding: 16px; background-color: #1f2937; border: 1px solid #374151; border-radius: 12px;">
                                            <p style="margin: 0 0 12px; color: #d1d5db; font-size: 13px; line-height: 20px; mso-line-height-rule: exactly;">
                                                <strong style="color: #818cf8;">Nombre</strong><br>
                                                {{ $name }}
                                            </p>
                                            <p style="margin: 0; color: #d1d5db; font-size: 13px; line-height: 20px; mso-line-height-rule: exactly;">
                                                <strong style="color: #818cf8;">Email</strong><br>
                                                <a href="mailto:{{ $email }}" style="color: #c7d2fe; text-decoration: none;">{{ $email }}</a>
                                            </p>
                                        </td>
                                    </tr>
                                </table>

                                <p style="margin: 0 0 8px; color: #818cf8; font-size: 13px; line-height: 20px; mso-line-height-rule: exactly;">
                                    <strong>Mensaje</strong>
                                </p>
                                <div style="padding: 16px; background-color: #1f2937; border: 1px solid #374151; border-radius: 12px; color: #f3f4f6; font-size: 15px; line-height: 24px; mso-line-height-rule: exactly;">{!! nl2br(e($body)) !!}</div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>