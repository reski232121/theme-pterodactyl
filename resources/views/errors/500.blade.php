@php
    $brand = config('theme.brand', []);
    $brandName = $brand['name'] ?? config('app.name', 'Pterodactyl');
    $logo = $brand['logo'] ?? null;
    $favicon = $brand['favicon'] ?? null;
@endphp
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <title>{{ $brandName }} - Server Error</title>
        @if($favicon)
            <link rel="icon" href="{{ $favicon }}">
        @endif
        <meta name="theme-color" content="{{ config('theme.colors.surface.900', '#0a0d11') }}">

        @include('layouts.theme')

        <style>
            html:root { color-scheme: dark; }
            * { box-sizing: border-box; }
            body {
                margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
                padding: 2rem 1.25rem; font-family: "IBM Plex Sans", "Roboto", system-ui, sans-serif;
                background: radial-gradient(circle at 20% 0%, rgba(239, 68, 68, 0.15), transparent 45%), var(--background-color, #151a20);
                color: var(--text-main, #e8f0f5);
            }
            .card {
                width: 100%; max-width: 520px; padding: 2.5rem; border: 1px solid rgba(148, 163, 184, 0.15);
                border-radius: 1rem; background: var(--card-bg, #101418); box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45); text-align: center;
            }
            .logo { display: block; width: 180px; max-width: 70%; margin: 0 auto 1.75rem; }
            .badge {
                display: inline-block; margin-bottom: 1rem; padding: 0.25rem 0.75rem; border-radius: 999px;
                background: rgba(239, 68, 68, 0.15); color: var(--state-danger, #ef4444);
                font-size: 0.75rem; letter-spacing: 0.08em; text-transform: uppercase;
            }
            h1 { margin: 0 0 0.75rem; font-size: 1.75rem; line-height: 1.2; }
            p { margin: 0 0 1.75rem; color: var(--color-quaternary, #94a3b8); line-height: 1.6; }
            a.button {
                display: inline-block; padding: 0.65rem 1.5rem; border-radius: 0.5rem;
                background: var(--button-color-active, #0891b2); color: #0a0d11;
                font-weight: 600; text-decoration: none;
            }
            a.button:hover { filter: brightness(1.1); }
        </style>
    </head>
    <body>
        <main class="card">
            @if($logo)
                <img class="logo" src="{{ $logo }}" alt="{{ $brandName }}">
            @endif
            <span class="badge">500</span>
            <h1>Something went wrong</h1>
            <p>The panel hit an unexpected error. Please try again, and contact an administrator if it keeps happening.</p>
            <a class="button" href="{{ url('/') }}">Try again</a>
        </main>
    </body>
</html>
