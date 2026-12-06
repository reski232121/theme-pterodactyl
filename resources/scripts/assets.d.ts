/**
 * Webpack turns every asset import into its URL (images) or a generated class
 * map (CSS modules). These declarations must live in a global script file, so
 * they are kept apart from globals.d.ts, which is a module because it augments
 * styled-components.
 */
declare module '*.jpg';
declare module '*.png';
declare module '*.svg';
declare module '*.gif';
declare module '*.webp';
declare module '*.css';

declare module '*.module.css' {
    const classes: { readonly [key: string]: string };
    export default classes;
}
