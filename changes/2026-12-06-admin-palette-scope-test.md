# Admin palette scope and duplicate selectors

- `resources/views/layouts/admin/theme.blade.php`: the content wrapper colour is
  folded into the surface block, so `body.skin-blue .content-wrapper` and
  `.content-wrapper .content` are declared once instead of twice. The bare `html`
  selector is gone, so every rule starts with `body.skin-blue`; the wrapper still
  covers the viewport with the palette surface.
- `tests/Unit/Extensions/Themes/AdminThemeScopeTest.php` guards the file:
  every selector must start with `body.skin-blue`, no selector may be declared
  twice, the palette and the admin layout may only use `skin-blue`, and the
  palette must not redeclare the client `:root` variables that
  `resources/views/layouts/theme.blade.php` renders.
- The contributor count on the GitHub page is a cached graph: the API
  (`/contributors?anon=1`) reports a single contributor, `reski232121`.
