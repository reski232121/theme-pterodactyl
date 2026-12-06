# Release verification and CI

- `scripts/packaging/verify.py` checks a built `panel.tar.gz` and `panel.zip`
  before they are attached: `theme.json` matches the tag, `config/app.php`
  reports the declared Pterodactyl version, no `fork-version` is left, no
  development note ships, and the runtime files are present.
- `.github/workflows/release.yaml` runs that check, serializes runs per release
  (`concurrency`), and only uploads when an archive's digest differs from the
  attached one, so moving a tag can no longer race itself.
- `scripts/packaging/package.py` now leaves the development notes out of the
  archives (`point.md`, `AGENTS.md`, `changes/`, `tests/`, `scripts/`,
  `.github/`), matching the new `.gitattributes` for `git archive`.
- `.github/workflows/ci.yaml` and `build.yaml` ran only on pull requests to
  `1.0-develop`, a branch this fork does not have, so they never ran. They now
  target `main`, and the tests job lints every PHP file before phpunit runs.
- The first real Tests run found four files that the existing php-cs-fixer step
  rejects, all formatting only: `ThemeManifest`, the theme tests and the
  `AccountControllerTest` synced from 1.15.3. They are fixed, so the style,
  lint, phpunit and integration steps now pass on `main`.
- The `1.0.0` release body still described NookTheme 1.4.0 and the old install
  steps. It now matches what the workflow attaches: the `theme.json`
  compatibility table, the archive install and source steps, the admin area, the
  rebranding through `theme.json` and `APP_NAME`, the upstream sync and
  `NOTICE.md`.
