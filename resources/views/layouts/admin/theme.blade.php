{{-- Admin palette rendered from theme.json; the client panel palette lives in layouts/theme.blade.php. --}}
@php
    $colors = config('theme.colors', []);

    // Only plain hex colours reach the CSS, so an edited theme.json can never inject a rule.
    $color = static function (string $key, string $fallback) use ($colors): string {
        $value = data_get($colors, $key);

        return is_string($value) && preg_match('/^#[0-9a-f]{3,8}$/i', $value) ? $value : $fallback;
    };
@endphp
<style id="admin-theme">
    body {
        background-color: {{ $color('surface.900', '#0a0d11') }};
    }

    .main-header .logo,
    .main-header .navbar {
        background-color: {{ $color('surface.800', '#151a20') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    .main-header .logo:hover,
    .main-header .navbar .nav > li > a:hover,
    .main-header .navbar .sidebar-toggle:hover {
        background-color: {{ $color('surface.700', '#101418') }};
    }

    .main-header .navbar .nav > li > a,
    .main-header .navbar .sidebar-toggle {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    .main-sidebar,
    .main-sidebar .sidebar {
        background-color: {{ $color('surface.900', '#0a0d11') }};
    }

    .sidebar-menu > li.header {
        color: {{ $color('text.muted', '#94a3b8') }};
        background-color: {{ $color('surface.900', '#0a0d11') }};
    }

    .sidebar-menu > li > a {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    .sidebar-menu > li:hover > a,
    .sidebar-menu > li.active > a,
    .sidebar-menu > li > a:hover {
        background-color: {{ $color('surface.700', '#101418') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    .main-footer {
        background-color: {{ $color('surface.800', '#151a20') }};
        color: {{ $color('text.muted', '#94a3b8') }};
        border-top: 0;
    }

    /* The content area stays light so the AdminLTE tables and forms keep their contrast. */
    .content-wrapper,
    .content-wrapper .content {
        background-color: #f4f6f9;
        color: #1f2933;
    }

    .content-wrapper a {
        color: {{ $color('primary.700', '#0e7490') }};
    }

    .btn-primary {
        background-color: {{ $color('primary.600', '#0891b2') }};
        border-color: {{ $color('primary.700', '#0e7490') }};
    }

    .btn-primary:hover,
    .btn-primary:focus {
        background-color: {{ $color('primary.700', '#0e7490') }};
        border-color: {{ $color('primary.800', '#155e75') }};
    }
</style>
