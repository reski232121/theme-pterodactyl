{{-- Admin palette rendered from theme.json; the client palette is only CSS variables in layouts/theme.blade.php. --}}
@php
    $colors = config('theme.colors', []);

    // Only plain hex colours reach the CSS, so an edited theme.json can never inject a rule.
    $color = static function (string $key, string $fallback) use ($colors): string {
        $value = data_get($colors, $key);

        return is_string($value) && preg_match('/^#[0-9a-f]{3,8}$/i', $value) ? $value : $fallback;
    };
@endphp
<style id="admin-theme">
    /* AdminLTE's skin-blue rules outrank the plain classes, so every rule below is
       scoped to the body class the admin layout always carries. */
    html,
    body.skin-blue {
        background-color: {{ $color('surface.900', '#0a0d11') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .wrapper,
    body.skin-blue .main-sidebar,
    body.skin-blue .main-sidebar .sidebar,
    body.skin-blue .sidebar-menu > li.header,
    body.skin-blue .content-wrapper,
    body.skin-blue .content-wrapper .content {
        background-color: {{ $color('surface.900', '#0a0d11') }};
    }

    /* Header */
    body.skin-blue .main-header .logo,
    body.skin-blue .main-header .navbar {
        background-color: {{ $color('surface.800', '#151a20') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .main-header .logo:hover,
    body.skin-blue .main-header .navbar .nav > li > a:hover,
    body.skin-blue .main-header .navbar .sidebar-toggle:hover {
        background-color: {{ $color('surface.700', '#101418') }};
    }

    body.skin-blue .main-header .navbar .nav > li > a,
    body.skin-blue .main-header .navbar .sidebar-toggle {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    /* Sidebar */
    body.skin-blue .sidebar-menu > li.header {
        color: {{ $color('text.muted', '#94a3b8') }};
    }

    body.skin-blue .sidebar-menu > li > a {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .sidebar-menu > li:hover > a,
    body.skin-blue .sidebar-menu > li.active > a {
        background-color: {{ $color('surface.700', '#101418') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .main-footer {
        background-color: {{ $color('surface.800', '#151a20') }};
        color: {{ $color('text.muted', '#94a3b8') }};
        border-top: 1px solid {{ $color('surface.700', '#101418') }};
    }

    /* Content */
    body.skin-blue .content-wrapper,
    body.skin-blue .content-wrapper .content {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .content-header > h1,
    body.skin-blue .content-header > h1 > small,
    body.skin-blue .content-header > .breadcrumb > li > a {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .content-header > .breadcrumb > .active {
        color: {{ $color('text.muted', '#94a3b8') }};
    }

    body.skin-blue .content-wrapper a {
        color: {{ $color('primary.300', '#67e8f9') }};
    }

    body.skin-blue .content-wrapper a:hover {
        color: {{ $color('primary.200', '#a5f3fc') }};
    }

    /* Boxes and tables */
    body.skin-blue .box {
        background-color: {{ $color('surface.800', '#151a20') }};
        border-top-color: {{ $color('primary.600', '#0891b2') }};
        box-shadow: none;
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .box-header,
    body.skin-blue .box-footer {
        background-color: {{ $color('surface.800', '#151a20') }};
        border-color: {{ $color('surface.700', '#101418') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .box-title,
    body.skin-blue .box-body {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .box-body .text-muted,
    body.skin-blue .box-body .help-block,
    body.skin-blue .box-body small {
        color: {{ $color('text.muted', '#94a3b8') }};
    }

    body.skin-blue .table {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .table > thead > tr > th {
        background-color: {{ $color('surface.700', '#101418') }};
        border-color: {{ $color('surface.700', '#101418') }};
        color: {{ $color('text.muted', '#94a3b8') }};
    }

    body.skin-blue .table > tbody > tr > td,
    body.skin-blue .table > tbody > tr > th {
        border-color: {{ $color('surface.700', '#101418') }};
    }

    body.skin-blue .table-striped > tbody > tr:nth-of-type(odd),
    body.skin-blue .table-hover > tbody > tr:hover {
        background-color: {{ $color('surface.700', '#101418') }};
    }

    body.skin-blue .table > tbody > tr > td .label {
        color: #ffffff;
    }

    /* Forms */
    body.skin-blue .form-control {
        background-color: {{ $color('surface.700', '#101418') }};
        border: 1px solid {{ $color('surface.900', '#0a0d11') }};
        color: {{ $color('text.main', '#e8f0f5') }};
        box-shadow: none;
    }

    body.skin-blue .form-control:focus {
        border-color: {{ $color('primary.500', '#06b6d4') }};
        box-shadow: none;
    }

    body.skin-blue .form-control::placeholder {
        color: {{ $color('text.muted', '#94a3b8') }};
    }

    body.skin-blue .input-group-addon {
        background-color: {{ $color('surface.700', '#101418') }};
        border-color: {{ $color('surface.900', '#0a0d11') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .nav-tabs-custom,
    body.skin-blue .nav-tabs-custom > .nav-tabs > li > a {
        background-color: {{ $color('surface.800', '#151a20') }};
        border-color: {{ $color('surface.700', '#101418') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .nav-tabs-custom > .nav-tabs > li.active > a {
        background-color: {{ $color('surface.700', '#101418') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    /* Buttons */
    body.skin-blue .btn-primary {
        background-color: {{ $color('primary.600', '#0891b2') }};
        border-color: {{ $color('primary.700', '#0e7490') }};
        color: #ffffff;
    }

    /* Links in the content are cyan, which would leave a cyan-on-cyan button. */
    body.skin-blue .content-wrapper a.btn-primary {
        color: #ffffff;
    }

    body.skin-blue .btn-primary:hover,
    body.skin-blue .btn-primary:focus {
        background-color: {{ $color('primary.700', '#0e7490') }};
        border-color: {{ $color('primary.800', '#155e75') }};
    }

    body.skin-blue .btn-default {
        background-color: {{ $color('surface.700', '#101418') }};
        border-color: {{ $color('surface.900', '#0a0d11') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .btn-default:hover,
    body.skin-blue .btn-default:focus {
        background-color: {{ $color('surface.800', '#151a20') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    /* Modals, pagination and progress bars */
    body.skin-blue .modal-content {
        background-color: {{ $color('surface.800', '#151a20') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .modal-header,
    body.skin-blue .modal-footer {
        border-color: {{ $color('surface.700', '#101418') }};
    }

    body.skin-blue .modal-header .close {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .pagination > li > a,
    body.skin-blue .pagination > li > span {
        background-color: {{ $color('surface.800', '#151a20') }};
        border-color: {{ $color('surface.700', '#101418') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .pagination > .active > a {
        background-color: {{ $color('primary.600', '#0891b2') }};
        border-color: {{ $color('primary.700', '#0e7490') }};
    }

    body.skin-blue .progress {
        background-color: {{ $color('surface.700', '#101418') }};
    }

    body.skin-blue .progress-bar {
        background-color: {{ $color('primary.600', '#0891b2') }};
    }
</style>
