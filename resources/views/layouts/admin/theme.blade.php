{{-- Admin palette rendered from theme.json; the client palette is only CSS variables in layouts/theme.blade.php. --}}
@php
    $colors = config('theme.colors', []);

    // Only plain hex colours reach the CSS, so an edited theme.json can never inject a rule.
    $color = static function (string $key, string $fallback) use ($colors): string {
        $value = data_get($colors, $key);

        return is_string($value) && preg_match('/^#[0-9a-f]{3,8}$/i', $value) ? $value : $fallback;
    };

    // State colours are rendered as translucent button tints, so the hex value
    // from theme.json is converted here instead of being hardcoded in CSS.
    $tint = static function (string $hex, float $alpha): string {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (strlen($hex) !== 6) {
            return 'transparent';
        }

        return sprintf(
            'rgba(%d, %d, %d, %.2f)',
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
            $alpha
        );
    };

    $state = [
        'success' => $color('state.success', '#22c55e'),
        'warning' => $color('state.warning', '#f59e0b'),
        'danger' => $color('state.danger', '#ef4444'),
        'info' => $color('state.info', '#22d3ee'),
    ];
@endphp
<style id="admin-theme">
    /* AdminLTE's skin-blue rules outrank the plain classes, so every rule below is
       scoped to the body class the admin layout always carries. */
    body.skin-blue {
        background-color: {{ $color('surface.900', '#0a0d11') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .wrapper,
    body.skin-blue .main-sidebar,
    body.skin-blue .main-sidebar .sidebar,
    body.skin-blue .content-wrapper,
    body.skin-blue .content-wrapper .content {
        background-color: {{ $color('surface.900', '#0a0d11') }};
        color: {{ $color('text.main', '#e8f0f5') }};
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
        margin: 2px 8px;
        padding: 9px 12px;
        border-radius: 8px;
    }


    body.skin-blue .sidebar-menu > li:hover > a,
    body.skin-blue .sidebar-menu > li.active > a {
        background-color: {{ $color('surface.700', '#101418') }};
        color: {{ $color('text.main', '#e8f0f5') }};
        box-shadow: inset 2px 0 var(--color-accent, {{ $color('primary.500', '#06b6d4') }});
    }

    body.skin-blue .main-footer {
        background-color: {{ $color('surface.800', '#151a20') }};
        color: {{ $color('text.muted', '#94a3b8') }};
        border-top: 1px solid {{ $color('surface.700', '#101418') }};
    }

    /* Content */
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
        border: 1px solid var(--color-border, rgba(255, 255, 255, 0.06));
        border-top-color: var(--color-border, rgba(255, 255, 255, 0.06));
        border-radius: 12px;
        box-shadow: none;
        color: {{ $color('text.main', '#e8f0f5') }};
        overflow: hidden;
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
    /* Only the shape and weight change, so AdminLTE keeps its own padding for
       .btn-xs and .btn-sm instead of every button growing to the default size. */
    body.skin-blue .btn {
        border-radius: 8px;
        font-weight: 600;
        transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease;
    }

    body.skin-blue .btn-xs {
        border-radius: 6px;
        font-weight: 500;
    }

    body.skin-blue .btn-sm {
        border-radius: 6px;
    }

    /* State buttons are translucent tints so the panel keeps one palette instead
       of four saturated blocks. */
    body.skin-blue .btn-success {
        background-color: {{ $tint($state['success'], 0.12) }};
        border-color: {{ $tint($state['success'], 0.35) }};
        color: {{ $state['success'] }};
    }

    body.skin-blue .btn-success:hover,
    body.skin-blue .btn-success:focus {
        background-color: {{ $tint($state['success'], 0.2) }};
        color: {{ $state['success'] }};
    }

    body.skin-blue .btn-warning {
        background-color: {{ $tint($state['warning'], 0.12) }};
        border-color: {{ $tint($state['warning'], 0.35) }};
        color: {{ $state['warning'] }};
    }

    body.skin-blue .btn-warning:hover,
    body.skin-blue .btn-warning:focus {
        background-color: {{ $tint($state['warning'], 0.2) }};
        color: {{ $state['warning'] }};
    }

    body.skin-blue .btn-info {
        background-color: {{ $tint($state['info'], 0.12) }};
        border-color: {{ $tint($state['info'], 0.35) }};
        color: {{ $state['info'] }};
    }

    body.skin-blue .btn-info:hover,
    body.skin-blue .btn-info:focus {
        background-color: {{ $tint($state['info'], 0.2) }};
        color: {{ $state['info'] }};
    }

    body.skin-blue .btn-danger {
        background-color: {{ $tint($state['danger'], 0.12) }};
        border-color: {{ $tint($state['danger'], 0.35) }};
        color: {{ $state['danger'] }};
    }

    body.skin-blue .btn-danger:hover,
    body.skin-blue .btn-danger:focus {
        background-color: {{ $tint($state['danger'], 0.2) }};
        color: {{ $state['danger'] }};
    }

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
        border-color: var(--color-border, {{ $color('surface.700', '#101418') }});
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

    /* Alerts and badges
       The legacy pterodactyl.css ships saturated alert blocks with !important,
       so the theme layer has to answer with the same weight to keep one palette. */
    body.skin-blue .alert {
        border-radius: 10px;
        border-width: 1px;
        border-style: solid;
        color: {{ $color('text.main', '#e8f0f5') }} !important;
        background: transparent !important;
    }

    body.skin-blue .alert-danger {
        background-color: {{ $tint($state['danger'], 0.14) }} !important;
        border-color: {{ $tint($state['danger'], 0.4) }} !important;
    }

    body.skin-blue .alert-info {
        background-color: {{ $tint($state['info'], 0.14) }} !important;
        border-color: {{ $tint($state['info'], 0.4) }} !important;
    }

    body.skin-blue .alert-success {
        background-color: {{ $tint($state['success'], 0.14) }} !important;
        border-color: {{ $tint($state['success'], 0.4) }} !important;
    }

    body.skin-blue .alert-warning {
        background-color: {{ $tint($state['warning'], 0.14) }} !important;
        border-color: {{ $tint($state['warning'], 0.4) }} !important;
    }

    body.skin-blue .label-default {
        background-color: {{ $tint($color('text.muted', '#94a3b8'), 0.15) }} !important;
        color: {{ $color('text.main', '#e8f0f5') }} !important;
    }

    body.skin-blue .label-success {
        background-color: {{ $tint($state['success'], 0.16) }} !important;
        color: {{ $state['success'] }} !important;
    }

    body.skin-blue .label-danger {
        background-color: {{ $tint($state['danger'], 0.16) }} !important;
        color: {{ $state['danger'] }} !important;
    }

    body.skin-blue .label-warning {
        background-color: {{ $tint($state['warning'], 0.16) }} !important;
        color: {{ $state['warning'] }} !important;
    }

    body.skin-blue .label-info {
        background-color: {{ $tint($state['info'], 0.16) }} !important;
        color: {{ $state['info'] }} !important;
    }

    body.skin-blue .label-primary {
        background-color: {{ $tint($color('primary.500', '#06b6d4'), 0.16) }} !important;
        color: {{ $color('primary.300', '#67e8f9') }} !important;
    }

    /* Select2
       The vendored select2 skin draws a light results list, which broke the dark
       panel on every page that uses a searchable select. */
    body.skin-blue .select2-container--default .select2-selection--single,
    body.skin-blue .select2-container--default .select2-selection--multiple {
        background-color: {{ $color('surface.700', '#101418') }};
        border: 1px solid {{ $color('surface.900', '#0a0d11') }};
        border-radius: 8px;
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: {{ $tint($color('primary.500', '#06b6d4'), 0.16) }};
        border: 1px solid {{ $tint($color('primary.500', '#06b6d4'), 0.4) }};
        border-radius: 6px;
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: {{ $color('text.muted', '#94a3b8') }} transparent transparent transparent;
    }

    body.skin-blue .select2-dropdown {
        background-color: {{ $color('surface.800', '#151a20') }};
        border: 1px solid var(--color-border, rgba(255, 255, 255, 0.06));
        border-radius: 8px;
        overflow: hidden;
    }

    body.skin-blue .select2-results__option {
        background-color: {{ $color('surface.800', '#151a20') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .select2-container--default .select2-results__option[aria-selected=true],
    body.skin-blue .select2-container--default .select2-results__option[aria-selected=true]:hover {
        background-color: {{ $color('surface.700', '#101418') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: {{ $tint($color('primary.500', '#06b6d4'), 0.18) }};
        color: {{ $color('primary.200', '#a5f3fc') }};
    }

    body.skin-blue .select2-container--default .select2-search--dropdown .select2-search__field,
    body.skin-blue .select2-container--default .select2-search--inline .select2-search__field {
        background-color: {{ $color('surface.700', '#101418') }};
        border: 1px solid {{ $color('surface.900', '#0a0d11') }};
        border-radius: 6px;
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    /* Dropdown menus (user menu, mass actions, file options) */
    body.skin-blue .dropdown-menu {
        background-color: {{ $color('surface.800', '#151a20') }};
        border: 1px solid var(--color-border, rgba(255, 255, 255, 0.06));
        border-radius: 10px;
        box-shadow: 0 16px 32px -16px rgba(0, 0, 0, 0.7);
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .dropdown-menu > li > a {
        color: {{ $color('text.main', '#e8f0f5') }};
        border-radius: 6px;
    }

    body.skin-blue .dropdown-menu > li > a:hover,
    body.skin-blue .dropdown-menu > li > a:focus {
        background-color: {{ $color('surface.700', '#101418') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .dropdown-menu > .divider {
        background-color: var(--color-border, rgba(255, 255, 255, 0.06));
    }

    /* Checkboxes and radios, including the AdminLTE ::before/::after pair. */
    body.skin-blue .checkbox label::before,
    body.skin-blue .radio label::before {
        background-color: {{ $color('surface.700', '#101418') }};
        border-color: {{ $color('surface.900', '#0a0d11') }};
    }

    body.skin-blue .checkbox label::after {
        color: {{ $color('primary.300', '#67e8f9') }};
    }

    body.skin-blue .radio label::after {
        background-color: {{ $color('primary.400', '#22d3ee') }};
    }

    body.skin-blue .checkbox-primary input[type="checkbox"]:checked + label::before,
    body.skin-blue .radio-primary input[type="radio"]:checked + label::before {
        background-color: {{ $color('primary.600', '#0891b2') }};
        border-color: {{ $color('primary.600', '#0891b2') }};
    }

    body.skin-blue input[type="checkbox"],
    body.skin-blue input[type="radio"] {
        accent-color: {{ $color('primary.500', '#06b6d4') }};
    }

    /* Callouts and wells still carried the old slate palette. */
    body.skin-blue .callout {
        background-color: {{ $tint($color('text.muted', '#94a3b8'), 0.1) }};
        border-radius: 10px;
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .callout.callout-default.callout-slim {
        background: transparent !important;
        color: {{ $color('text.muted', '#94a3b8') }} !important;
        border-radius: 10px;
    }

    body.skin-blue .callout.callout-info.callout-slim {
        background: transparent !important;
        border-color: {{ $tint($state['info'], 0.4) }} !important;
        border-radius: 10px;
        color: {{ $color('text.muted', '#94a3b8') }} !important;
    }

    body.skin-blue .callout.callout-danger.callout-slim {
        background: transparent !important;
        border-color: {{ $tint($state['danger'], 0.4) }} !important;
        border-radius: 10px;
        color: {{ $color('text.muted', '#94a3b8') }} !important;
    }

    body.skin-blue .callout.callout-warning.callout-slim {
        background: transparent !important;
        border-color: {{ $tint($state['warning'], 0.4) }} !important;
        border-radius: 10px;
        color: {{ $color('text.muted', '#94a3b8') }} !important;
    }

    body.skin-blue .callout.callout-success.callout-slim {
        background: transparent !important;
        border-color: {{ $tint($state['success'], 0.4) }} !important;
        border-radius: 10px;
        color: {{ $color('text.muted', '#94a3b8') }} !important;
    }

    body.skin-blue .well,
    body.skin-blue pre,
    body.skin-blue code {
        background-color: {{ $color('surface.700', '#101418') }};
        border-color: {{ $color('surface.900', '#0a0d11') }};
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .text-green {
        color: {{ $state['success'] }} !important;
    }

    body.skin-blue .text-danger {
        color: {{ $state['danger'] }} !important;
    }

    body.skin-blue .btn.active,
    body.skin-blue .btn.active.focus {
        background-color: {{ $color('primary.700', '#0e7490') }};
        border-color: {{ $color('primary.700', '#0e7490') }};
        color: #ffffff;
    }

    /* Sweetalert dialogs are appended to <body>, outside .wrapper. */
    body.skin-blue .sweet-alert {
        background-color: {{ $color('surface.800', '#151a20') }};
        border: 1px solid var(--color-border, rgba(255, 255, 255, 0.06));
        border-radius: 12px;
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .sweet-alert h2,
    body.skin-blue .sweet-alert p {
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .sweet-alert .sa-icon.sa-warning {
        border-color: {{ $state['warning'] }};
    }

    body.skin-blue .sweet-alert .sa-icon.sa-warning .sa-body,
    body.skin-blue .sweet-alert .sa-icon.sa-warning .sa-dot {
        background-color: {{ $state['warning'] }};
    }

    /* AdminLTE small boxes and info boxes still used solid Bootstrap colours. */
    body.skin-blue .small-box.bg-gray,
    body.skin-blue .small-box.bg-blue,
    body.skin-blue .small-box.bg-green,
    body.skin-blue .small-box.bg-yellow,
    body.skin-blue .small-box.bg-maroon,
    body.skin-blue .small-box.bg-red {
        background-color: {{ $color('surface.800', '#151a20') }};
        border: 1px solid var(--color-border, rgba(255, 255, 255, 0.06));
        border-radius: 12px;
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .small-box.bg-gray .icon,
    body.skin-blue .small-box.bg-blue .icon,
    body.skin-blue .small-box.bg-green .icon,
    body.skin-blue .small-box.bg-yellow .icon,
    body.skin-blue .small-box.bg-maroon .icon,
    body.skin-blue .small-box.bg-red .icon {
        color: {{ $tint($color('primary.500', '#06b6d4'), 0.25) }};
    }

    body.skin-blue .small-box-footer {
        background-color: {{ $tint($color('primary.500', '#06b6d4'), 0.08) }};
        color: {{ $color('text.muted', '#94a3b8') }};
    }

    body.skin-blue .info-box.bg-green,
    body.skin-blue .info-box.bg-blue,
    body.skin-blue .info-box.bg-yellow,
    body.skin-blue .info-box.bg-red,
    body.skin-blue .info-box.bg-aqua {
        background-color: {{ $color('surface.800', '#151a20') }};
        border: 1px solid var(--color-border, rgba(255, 255, 255, 0.06));
        border-radius: 12px;
        color: {{ $color('text.main', '#e8f0f5') }};
    }

    body.skin-blue .info-box.bg-green .info-box-icon,
    body.skin-blue .info-box.bg-blue .info-box-icon,
    body.skin-blue .info-box.bg-yellow .info-box-icon,
    body.skin-blue .info-box.bg-red .info-box-icon,
    body.skin-blue .info-box.bg-aqua .info-box-icon {
        background-color: {{ $tint($color('primary.500', '#06b6d4'), 0.12) }};
        color: {{ $color('primary.400', '#22d3ee') }};
        border-radius: 10px;
    }

    body.skin-blue .field-required {
        color: {{ $state['danger'] }};
    }

    body.skin-blue .field-optional {
        color: {{ $color('text.muted', '#94a3b8') }};
    }

    /* The browser file picker ignored the dark palette. */
    body.skin-blue input[type="file"] {
        color: {{ $color('text.muted', '#94a3b8') }};
    }

    body.skin-blue input[type="file"]::file-selector-button {
        background-color: {{ $color('surface.700', '#101418') }};
        border: 1px solid var(--color-border, rgba(255, 255, 255, 0.06));
        border-radius: 6px;
        color: {{ $color('text.main', '#e8f0f5') }};
        padding: 4px 10px;
        margin-right: 10px;
    }
</style>
