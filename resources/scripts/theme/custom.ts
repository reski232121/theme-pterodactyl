import type { DeepPartial } from 'ts-essentials';
import { defaultTheme } from '@/theme/defaults';
import { themeManifest } from '@/theme/manifest';
import type { NookTheme } from '@/theme/types';

const { colors } = themeManifest;

/**
 * Theme overrides derived from theme.json, merged over the NookTheme defaults by
 * NookThemeProvider. Grid widths, typography scale and shadows stay untouched.
 */
export const customTheme: DeepPartial<NookTheme> = {
    colors: {
        black: colors.black,
        primary: colors.primary,
        neutral: { ...defaultTheme.colors.neutral, ...colors.surface },
        gray: { ...defaultTheme.colors.gray, ...colors.surface },
    },
    fonts: {
        sans: themeManifest.fonts.sans,
        header: themeManifest.fonts.header,
    },
};
