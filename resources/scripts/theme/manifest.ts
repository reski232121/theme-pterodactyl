import manifest from '../../../theme.json';

export interface ThemeBrand {
    name: string;
    url: string;
    since: number;
}

export interface ThemeManifest {
    id: string;
    name: string;
    version: string;
    /** The Pterodactyl panel version this theme release is built on. */
    pterodactyl: string;
    author: string;
    brand: ThemeBrand;
    fonts: {
        sans: string;
        header: string;
    };
    colors: {
        primary: Record<'50' | '100' | '200' | '300' | '400' | '500' | '600' | '700' | '800' | '900', string>;
        black: string;
        surface: Record<'700' | '800' | '900', string>;
        text: Record<'main' | 'muted', string>;
    };
    sidebar: {
        width: string;
    };
}

/**
 * The theme manifest (theme.json) is the single source of truth for branding,
 * palette, fonts and layout values shared by the PHP and React sides of the panel.
 */
export const themeManifest = manifest as ThemeManifest;
