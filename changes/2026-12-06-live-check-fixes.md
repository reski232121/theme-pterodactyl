# Fixes from the live panel check

Live test at `panel.ryucloud.web.id` (admin/admin) found two problems outside the
admin overview: the client topbar breaks on a 390px viewport, and the admin area
only themed its header, sidebar and footer while the content stayed light.

- `resources/scripts/components/NavigationBar.tsx`: the right-hand links use
  `px-2 sm:px-6` instead of `px-6`, the bar and `#logo` get `min-w-0`, and the
  panel name is `block truncate text-xl sm:text-2xl`, so a long `APP_NAME` stays on
  one line and the icons no longer push the menu off screen.
- `resources/scripts/assets/css/sidebar.css`: `#logo` keeps `min-width: 0` and its
  link truncates with an ellipsis, so the name cannot wrap inside the 3.5rem topbar.
- `resources/scripts/components/server/console/ServerConsoleContainer.tsx`: the
  server name is no longer hidden on phones (`hidden sm:block` → `block col-span-4`),
  so it no longer sits behind the Start/Restart/Stop row.
- `resources/views/layouts/admin/theme.blade.php`: the admin area now themes the
  whole page, not just AdminLTE's chrome: content wrapper, content header and
  breadcrumb, boxes and their headers, tables and striped rows, form controls,
  wells/tabs, buttons, modals, pagination and progress bars. Every colour still
  comes from `theme.json` through the same hex-validating lookup.
- Every admin selector is scoped to `body.skin-blue`, the class the admin layout
  always carries. AdminLTE's own palette lives in `.skin-blue .main-header ...`
  rules, so the earlier unscoped rules lost the cascade and the header kept its
  default colours even when the stylesheet was loaded.
- Anchor buttons keep white text: the content link colour would otherwise paint a
  cyan `Create New` button cyan on cyan. Verified by loading the template's CSS
  over the live admin pages (overview, settings, users): body, wrapper and box
  background are the palette surfaces and no content text is dark on dark.
- The selectors are limited to the AdminLTE parts the admin area renders: the
  main header, the flat sidebar menu, the footer, the content header, boxes and
  AdminLTE tables, forms, tabs, buttons, modals, pagination and progress bars.
  Unused skins (treeview menus, user panels, wells, callouts, select2), the
  headings and legends inside a box body, and the redundant box/box-primary and
  box-header.with-border overrides were dropped. The client palette file only
  renders `html:root` custom properties, so the two files share no selectors.
