<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema deshabilitado — UrbaControl</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'IBM Plex Sans', system-ui, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,.10);
            max-width: 440px;
            width: 100%;
            padding: 48px 40px 40px;
            text-align: center;
        }

        .icono {
            width: 64px;
            height: 64px;
            background: #fff0f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 28px;
        }

        h1 {
            font-size: 1.4rem;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 12px;
        }

        .subtitulo {
            font-size: .95rem;
            color: #666;
            line-height: 1.6;
            margin-bottom: 32px;
        }

        .info-box {
            background: #f8f9fb;
            border: 1px solid #e2e6ea;
            border-radius: 8px;
            padding: 20px;
            text-align: left;
        }

        .info-box p {
            font-size: .88rem;
            color: #444;
            margin-bottom: 6px;
        }

        .info-box p:last-child { margin-bottom: 0; }

        .info-box strong {
            color: #1a1a2e;
        }

        .developer {
            margin-top: 8px;
            padding-top: 14px;
            border-top: 1px solid #e2e6ea;
        }

        .badge {
            display: inline-block;
            background: #e8f4fd;
            color: #1565c0;
            font-size: .78rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 8px;
            letter-spacing: .3px;
        }

        footer {
            margin-top: 28px;
            font-size: .78rem;
            color: #aaa;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icono">🔒</div>

        <h1>Licencia vencida</h1>
        <p class="subtitulo">
            El período de uso del sistema <strong>UrbaControl</strong> ha expirado.<br>
            Contacte al desarrollador para renovar su licencia y continuar operando.
        </p>

        <div class="info-box">
            <p><strong>Sistema:</strong> UrbaControl</p>
            <p><strong>Organización:</strong> OTB SIDUMSS NORTE PLAN A</p>

            <div class="developer">
                <span class="badge">Desarrollador</span>
                <p><strong>Nombre:</strong> Franz</p>
                <p><strong>Teléfono:</strong> +591 XXXXXXXX</p>
                <p><strong>WhatsApp:</strong> +591 XXXXXXXX</p>
            </div>
        </div>

        <footer>
            UrbaControl &copy; <?= date('Y') ?> — Todos los derechos reservados
        </footer>
    </div>
</body>
</html>
