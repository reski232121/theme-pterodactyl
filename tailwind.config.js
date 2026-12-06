const colors = require('tailwindcss/colors');
const theme = require('./theme.json');

const PRIMARY_SHADES = ['50', '100', '200', '300', '400', '500', '600', '700', '800', '900'];
const SURFACE_SHADES = ['700', '800', '900', '950'];

// theme.json is the only source of the palette, so a build fails loudly here when it
// is incomplete instead of silently shipping a half themed panel.
const missing = [
    ...PRIMARY_SHADES.filter((shade) => !theme.colors?.primary?.[shade]).map((shade) => `colors.primary.${shade}`),
    ...SURFACE_SHADES.filter((shade) => !theme.colors?.surface?.[shade]).map((shade) => `colors.surface.${shade}`),
    ...(theme.colors?.black ? [] : ['colors.black']),
    ...(theme.colors?.border ? [] : ['colors.border']),
    ...['success', 'warning', 'danger', 'info']
        .filter((state) => !theme.colors?.state?.[state])
        .map((state) => `colors.state.${state}`),
    ...(theme.fonts?.header ? [] : ['fonts.header']),
];

if (missing.length > 0) {
    throw new Error(`theme.json is missing required theme values: ${missing.join(', ')}`);
}

// Dark surfaces come from theme.json; the softer shades keep the Tailwind defaults.
const neutral = {
    50: colors.neutral[50],
    100: colors.neutral[100],
    200: colors.neutral[200],
    300: colors.neutral[300],
    400: colors.neutral[400],
    500: colors.neutral[500],
    600: colors.neutral[600],
    700: theme.colors.surface[700],
    800: theme.colors.surface[800],
    900: theme.colors.surface[900],
    950: theme.colors.surface[950],
};

module.exports = {
    content: ['./resources/scripts/**/*.{js,ts,tsx}'],
    theme: {
        extend: {
            fontFamily: {
                header: theme.fonts.header,
            },
            colors: {
                black: theme.colors.black,
                state: theme.colors.state,
                border: theme.colors.border,
                // "primary" and "neutral" are deprecated, prefer the use of "blue" and "gray"
                // in new code.
                primary: theme.colors.primary,
                orange: colors.orange,
                gray: neutral,
                neutral: neutral,
                cyan: colors.cyan,
            },
            fontSize: {
                '2xs': '0.625rem',
            },
            transitionDuration: {
                250: '250ms',
            },
            borderColor: (theme) => ({
                default: theme('colors.border', theme('colors.neutral.400', 'currentColor')),
            }),
        },
    },
    plugins: [
        require('@tailwindcss/line-clamp'),
        require('@tailwindcss/forms')({
            strategy: 'class',
        }),
    ],
};
