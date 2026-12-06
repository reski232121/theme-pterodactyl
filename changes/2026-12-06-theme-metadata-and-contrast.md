# Theme metadata and palette contrast

- `theme.json` declares the Pterodactyl version it is built on
  (`"pterodactyl": "1.15.3"`), exposed as `config('theme.pterodactyl')` and as
  `themeManifest.pterodactyl`, and checked against `config('app.version')` by
  `ThemeManifestTest`. A theme tag can no longer be paired with the wrong base.
- `tests/Unit/Extensions/Themes/ThemePaletteContrastTest.php` checks the pairs
  the panel renders against the WCAG AA contrast for body text (4.5:1). The
  current palette passes with the lowest pair at 5.29:1.
- `resources/scripts/assets.d.ts` declares the webpack asset imports in a global
  script file. `globals.d.ts` is a module because it augments styled-components,
  so its wildcard declarations never applied: `yarn tsc` failed with 21 errors
  (CSS modules and SVG imports). `yarn tsc` now passes.
