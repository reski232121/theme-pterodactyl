# Admin theme and licensing notice

- `resources/views/layouts/admin/theme.blade.php` themes the AdminLTE header,
  sidebar and footer from `theme.json`, so the admin area no longer falls back to
  the default blue. Only plain hex colours reach the CSS, and the content area
  stays light so the AdminLTE tables and forms keep their contrast.
- The login page still uses the AdminLTE layout it ships with and is not themed.
- `NOTICE.md` states which files in an installation are MIT (the Pterodactyl
  panel) and which are GPLv3 (the ZeroSix theme layer), and the README links it.
- `README.md` now has a compatibility table with the panel version in
  `theme.json`, the `APP_NAME` rebranding step, and the upstream sync steps.
- The contributor credits name only reski232121: `composer.json` declares one
  author and the README, `NOTICE.md` and the release body credit the maintainer
  instead of listing the upstream developers. `LICENSE.md` still carries the
  Pterodactyl copyright notice, so the MIT terms keep applying.
