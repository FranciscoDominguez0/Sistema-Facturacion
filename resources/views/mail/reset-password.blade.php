<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restablece tu contraseña</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: Arial, Helvetica, sans-serif; color: #1e293b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f1f5f9; padding: 32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 560px; background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <!-- Encabezado -->
                    <tr>
                        <td style="background-color: #1a2b44; padding: 28px 32px;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="width: 40px; height: 40px; background-color: #ffffff; border-radius: 9999px; text-align: center; vertical-align: middle; font-size: 20px; font-weight: bold; color: #1a2b44;">V</td>
                                    <td style="padding-left: 12px; font-size: 22px; color: #ffffff; letter-spacing: -0.3px;">
                                        Vigi<span style="font-weight: 300;">Fact</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Contenido -->
                    <tr>
                        <td style="padding: 36px 32px 8px 32px;">
                            <h1 style="margin: 0 0 16px 0; font-size: 22px; line-height: 1.3; color: #0f172a;">
                                Restablecer contraseña
                            </h1>
                            <p style="margin: 0 0 12px 0; font-size: 15px; line-height: 1.6; color: #334155;">
                                Hola{{ $nombre ? ' '.$nombre : '' }},
                            </p>
                            <p style="margin: 0 0 12px 0; font-size: 15px; line-height: 1.6; color: #334155;">
                                Recibimos una solicitud para restablecer la contraseña de tu cuenta en VigiFact. Pulsa el botón para crear una nueva.
                            </p>
                        </td>
                    </tr>

                    <!-- Botón -->
                    <tr>
                        <td style="padding: 12px 32px 20px 32px;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="background-color: #1a2b44; border-radius: 8px;">
                                        <a href="{{ $url }}" target="_blank"
                                           style="display: inline-block; padding: 13px 26px; font-size: 15px; font-weight: bold; color: #ffffff; text-decoration: none;">
                                            Restablecer contraseña
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Enlace de respaldo -->
                    <tr>
                        <td style="padding: 0 32px 20px 32px;">
                            <p style="margin: 0 0 8px 0; font-size: 13px; line-height: 1.6; color: #64748b;">
                                Si el botón no funciona, copia y pega este enlace en tu navegador:
                            </p>
                            <p style="margin: 0; font-size: 12px; line-height: 1.6; word-break: break-all; color: #2563eb;">
                                <a href="{{ $url }}" style="color: #2563eb;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 0 32px 32px 32px;">
                            <p style="margin: 0 0 8px 0; font-size: 13px; line-height: 1.6; color: #64748b;">
                                Este enlace caduca en {{ $expira }} minutos.
                            </p>
                            <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #64748b;">
                                Si no solicitaste el cambio, puedes ignorar este correo: tu contraseña seguirá siendo la misma.
                            </p>
                        </td>
                    </tr>

                    <!-- Pie -->
                    <tr>
                        <td style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 18px 32px; font-size: 12px; line-height: 1.5; color: #94a3b8;">
                            Este correo fue enviado automáticamente por VigiFact. No respondas a este mensaje.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
