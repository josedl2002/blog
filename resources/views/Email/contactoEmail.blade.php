<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Gracias por contactarnos!</title>
    <style>
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; background-color: #F4F6F9; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #2A2C5C; }
        @media screen and (max-width: 600px) {
            .email-container { width: 100% !important; margin: auto !important; }
            .fluid-col { width: 100% !important; display: block !important; }
            .content-padding { padding: 24px 18px !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #F4F6F9;">
    <!-- Preheader oculto para clientes de correo -->
    <div style="display: none; font-size: 1px; color: #F4F6F9; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden;">
        Hemos recibido tu mensaje en Fundación Getsemaní. ¡Gracias por ponerte en contacto!
    </div>

    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #F4F6F9; padding: 30px 10px;">
        <tr>
            <td align="center">
                <!-- Contenedor Principal del Correo -->
                <table border="0" cellpadding="0" cellspacing="0" width="600" class="email-container" style="background-color: #FFFFFF; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 14px rgba(42, 44, 92, 0.08);">
                    
                    <!-- Header con Colores de la Marca -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #353994 0%, #1e2167 100%); padding: 36px 24px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <img src="{{ asset('logo/logo-principal.png') }}" alt="Fundación Getsemaní" width="140" style="display: block; margin: 0 auto 12px; max-width: 140px; height: auto;">
                                        <h1 style="color: #FFFFFF; font-size: 22px; font-weight: 700; margin: 0; letter-spacing: 0.5px;">Fundación Getsemaní</h1>
                                        <p style="color: #FFC501; font-size: 13px; margin: 4px 0 0; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Educación y Transformación Social</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Cuerpo Principal -->
                    <tr>
                        <td class="content-padding" style="padding: 36px 32px 24px;">
                            <h2 style="color: #353994; font-size: 20px; font-weight: 700; margin: 0 0 14px;">
                                ¡Hola, {{ $interesado->nombre }} {{ $interesado->apellido }}! 👋
                            </h2>
                            <p style="color: #5A6472; font-size: 15px; line-height: 1.6; margin: 0 0 20px;">
                                Gracias por comunicarte con nosotros y sumarte al cambio. Hemos recibido tus datos satisfactoriamente y un miembro de nuestro equipo se pondrá en contacto contigo a la mayor brevedad posible.
                            </p>

                            <!-- Tarjeta de Resumen de Datos -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; margin-bottom: 26px;">
                                <tr>
                                    <td style="padding: 20px 22px;">
                                        <h3 style="color: #353994; font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 14px; border-bottom: 2px solid #E2E8F0; padding-bottom: 8px;">
                                            Resumen de tu información registrada
                                        </h3>
                                        
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td width="35%" style="color: #64748B; font-size: 13px; font-weight: 600; padding: 6px 0;">Nombre:</td>
                                                <td style="color: #2A2C5C; font-size: 14px; font-weight: 600; padding: 6px 0;">{{ $interesado->nombre }} {{ $interesado->apellido }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748B; font-size: 13px; font-weight: 600; padding: 6px 0;">Correo:</td>
                                                <td style="color: #2A2C5C; font-size: 14px; padding: 6px 0;">{{ $interesado->correo }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748B; font-size: 13px; font-weight: 600; padding: 6px 0;">Teléfono:</td>
                                                <td style="color: #2A2C5C; font-size: 14px; padding: 6px 0;">{{ $interesado->telefono }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748B; font-size: 13px; font-weight: 600; padding: 6px 0;">¿Es empresa?:</td>
                                                <td style="color: #2A2C5C; font-size: 14px; padding: 6px 0;">
                                                    @if($interesado->representa_empresa)
                                                        <span style="display: inline-block; background-color: #DEF7EC; color: #03543F; font-size: 12px; font-weight: 700; padding: 2px 8px; border-radius: 6px;">
                                                            Sí — {{ $interesado->nombres_empresa }}
                                                        </span>
                                                    @else
                                                        <span style="color: #64748B;">No (Persona Natural)</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Caja de Datos de Contacto de la Fundación (Prueba) -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #F0FDF4; border-left: 4px solid #009637; border-radius: 8px; margin-bottom: 28px;">
                                <tr>
                                    <td style="padding: 18px 20px;">
                                        <h4 style="color: #007D2E; font-size: 14px; font-weight: 700; margin: 0 0 8px;">
                                            📍 Canales de atención de prueba:
                                        </h4>
                                        <p style="color: #374151; font-size: 13px; line-height: 1.6; margin: 0;">
                                            <strong>Dirección:</strong> Calle 2a # 6-52 Calle la Virgen, Buenaventura, Valle del Cauca<br>
                                            <strong>Teléfonos:</strong> +57 (315) 460-8781 &bull; +57 (304) 102-2251<br>
                                            <strong>Email:</strong> Fundaciongetsemanifg@gmail.com<br>
                                            <strong>Horario:</strong> Lunes a Viernes de 8:00 AM a 5:00 PM
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Botón CTA -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding: 10px 0 20px;">
                                        <a href="{{ url('/') }}" target="_blank" style="display: inline-block; background-color: #F42B87; color: #FFFFFF; font-size: 14px; font-weight: 700; text-decoration: none; padding: 13px 32px; border-radius: 8px; box-shadow: 0 3px 8px rgba(244, 43, 135, 0.35);">
                                            Visitar Nuestro Sitio Web
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer del Correo -->
                    <tr>
                        <td align="center" style="background-color: #006070; color: #E2E8F0; padding: 24px 20px; font-size: 12px; line-height: 1.6;">
                            <p style="margin: 0 0 6px; font-weight: 600; color: #FFFFFF;">Fundación Getsemaní &copy; {{ date('Y') }}</p>
                            <p style="margin: 0 0 8px; color: #CBD5E1;">Trabajando por la educación y bienestar de las comunidades vulnerables de Colombia.</p>
                            <p style="margin: 0; font-size: 11px; color: #94A3B8;">
                                Este es un correo automático de confirmación generado por tu solicitud de contacto.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>