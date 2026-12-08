<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cancionero</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #eef7fc;
            font-family: Arial, Helvetica, sans-serif;
            color: #0b1b55;
        }

        table {
            border-spacing: 0;
            border-collapse: collapse;
        }

        img {
            display: block;
            border: 0;
        }

        .email-background {
            width: 100%;
            background-color: #eef7fc;
        }

        .email-wrapper {
            padding: 32px 16px;
        }

        .email-container {
            width: 100%;
            max-width: 600px;
            background-color: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 90, 140, 0.08);
        }

        /* Header */

        .email-header {
            padding: 28px 30px;
            text-align: center;
            background-color: #0784bd;
            background: linear-gradient(
                135deg,
                #0879ad 0%,
                #079ed2 100%
            );
        }

        .email-title {
            margin: 0;
            font-size: 22px;
            line-height: 28px;
            font-weight: 700;
            color: #ffffff;
        }

        /* Contenido */

        .email-content {
            padding: 34px 32px;
        }

        .email-content h1 {
            margin: 0 0 20px;
            font-size: 24px;
            line-height: 30px;
            font-weight: 700;
            color: #0b1b55;
        }

        .email-content h2 {
            margin: 24px 0 12px;
            font-size: 18px;
            line-height: 24px;
            font-weight: 700;
            color: #0b1b55;
        }

        .email-content h3 {
            margin: 20px 0 10px;
            font-size: 16px;
            line-height: 22px;
            font-weight: 700;
            color: #0b1b55;
        }

        .email-content p {
            margin: 0 0 16px;
            font-size: 15px;
            line-height: 24px;
            color: #26365f;
        }

        .email-content strong {
            font-weight: 700;
            color: #0b1b55;
        }

        .email-content a {
            color: #0784bd;
            text-decoration: none;
        }

        /* Caja destacada */

        .highlight {
            margin: 24px 0;
            padding: 18px 22px;
            background-color: #edf7fc;
            border-radius: 14px;
            color: #087fad;
        }

        .highlight-code {
            text-align: center;
            font-size: 28px;
            line-height: 34px;
            font-weight: 700;
            letter-spacing: 6px;
            color: #087fad;
        }

        /* Botones */

        .button-wrapper {
            margin: 26px 0;
            text-align: center;
        }

        .button {
            display: inline-block;
            padding: 14px 26px;
            background-color: #0784bd;
            border-radius: 12px;
            font-size: 15px;
            line-height: 20px;
            font-weight: 700;
            color: #ffffff !important;
            text-decoration: none;
        }

        /* Textos secundarios */

        .text-muted {
            font-size: 13px !important;
            line-height: 20px !important;
            color: #7385a6 !important;
        }

        /* Separador */

        .divider {
            height: 1px;
            margin: 26px 0;
            background-color: #e1edf4;
        }

        /* Footer */

        .email-footer {
            padding: 20px 32px 28px;
            border-top: 1px solid #e1edf4;
            text-align: center;
            font-size: 12px;
            line-height: 19px;
            color: #7385a6;
        }

        .email-footer p {
            margin: 0;
        }

        /* Responsive */

        @media only screen and (max-width: 620px) {
            .email-wrapper {
                padding: 16px 10px;
            }

            .email-container {
                border-radius: 18px;
            }

            .email-header {
                padding: 24px 20px;
            }

            .email-title {
                font-size: 21px;
            }

            .email-content {
                padding: 28px 22px;
            }

            .email-content h1 {
                font-size: 22px;
                line-height: 28px;
            }

            .email-footer {
                padding: 18px 22px 24px;
            }
        }
    </style>
</head>

<body>

<table
    role="presentation"
    class="email-background"
    width="100%"
    cellspacing="0"
    cellpadding="0"
    border="0"
>
    <tr>
        <td align="center" class="email-wrapper">

            <table
                role="presentation"
                class="email-container"
                width="100%"
                cellspacing="0"
                cellpadding="0"
                border="0"
            >

                {{-- HEADER --}}
                <tr>
                    <td class="email-header">
                        <div class="email-title">
                            Cancionero
                        </div>
                    </td>
                </tr>

                {{-- CONTENIDO --}}
                <tr>
                    <td class="email-content">

                        @yield('content')

                    </td>
                </tr>

                {{-- FOOTER --}}
                <tr>
                    <td class="email-footer">
                        <p>
                            Este correo fue enviado automáticamente por Cancionero.
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>