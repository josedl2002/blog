<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">

        <title>@yield('title') — Fundación Getsemaní</title>

        <link rel="icon" type="image/svg+xml" href="{{ url('favicon.svg') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

        <style>
            :root {
                --color-primary: #353994;
                --color-text: #0F172A;
                --color-muted: #64748B;
            }

            * { box-sizing: border-box; }

            html { -webkit-text-size-adjust: 100%; }

            body {
                margin: 0;
                font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
                color: var(--color-text);
                background: #fff;
                min-height: 100vh;
                line-height: 1.6;
                -webkit-font-smoothing: antialiased;
            }

            .error-wrap {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 2rem 1.5rem;
                text-align: center;
            }

            .error-item {
                animation: fade-in 0.45s ease both;
            }

            .error-code {
                font-family: 'Playfair Display', Georgia, serif;
                font-size: clamp(4rem, 12vw, 7rem);
                font-weight: 700;
                line-height: 1;
                color: var(--color-primary);
                margin: 0 0 0.5rem;
                letter-spacing: -0.02em;
            }

            .error-title {
                font-size: clamp(1.25rem, 3.5vw, 1.5rem);
                font-weight: 600;
                letter-spacing: -0.01em;
                margin: 0 0 0.5rem;
            }

            .error-description {
                max-width: 380px;
                margin: 0 auto 2rem;
                font-size: 1rem;
                color: var(--color-muted);
            }

            .btn-primary {
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
                font-family: inherit;
                font-size: 0.9375rem;
                font-weight: 500;
                padding: 0.625rem 1.25rem;
                border-radius: 9999px;
                border: 1px solid var(--color-primary);
                background: var(--color-primary);
                color: #fff;
                text-decoration: none;
                transition: background 0.2s ease, transform 0.2s ease;
            }

            .btn-primary:hover { background: #2A2C75; }

            .btn-primary:focus-visible {
                outline: 2px solid var(--color-primary);
                outline-offset: 3px;
            }

            .error-secondary {
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
                margin-top: 1.25rem;
                font-size: 0.875rem;
                font-weight: 500;
                color: var(--color-muted);
                text-decoration: none;
                transition: color 0.2s ease;
            }

            .error-secondary:hover { color: var(--color-primary); }

            .error-secondary .arrow {
                transition: transform 0.2s ease;
            }
            .error-secondary:hover .arrow { transform: translateX(3px); }

            .error-secondary:focus-visible {
                outline: 2px solid var(--color-primary);
                outline-offset: 3px;
                border-radius: 4px;
            }

            @keyframes fade-in {
                from { opacity: 0; transform: translateY(6px); }
                to { opacity: 1; transform: none; }
            }

            @media (prefers-reduced-motion: reduce) {
                .error-item { animation: none; }
            }
        </style>
    </head>
    <body>
        <main class="error-wrap" role="main">
            <p class="error-code error-item">@yield('code')</p>
            <h1 class="error-title error-item">@yield('message')</h1>
            <p class="error-description error-item">@yield('description')</p>

            <div class="error-item">
                <a href="{{ url('/') }}" class="btn-primary">Volver al inicio</a>
            </div>

            <a href="{{ url('/blog') }}" class="error-secondary error-item">
                Ir al blog
                <span class="arrow" aria-hidden="true">→</span>
            </a>
        </main>
    </body>
</html>