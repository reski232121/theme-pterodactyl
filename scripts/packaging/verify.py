#!/usr/bin/env python3
"""Verify a ZeroSix release archive before it is attached to a release.

The archives are built from the tag, so a wrong tag, a stale manifest or a
development note leaking into the archive can only be caught by looking inside
them. This checks both ``panel.tar.gz`` and ``panel.zip``:

* ``theme.json`` parses, its ``version`` matches the release tag and it declares
  the Pterodactyl version the theme is built on;
* ``config/app.php`` reports that same panel version and no longer carries the
  NookTheme ``fork-version``;
* the development notes (``point.md``, ``changes/``, ``tests/``, ``scripts/``,
  ``.github/``) are not shipped to a server;
* the files a server needs at runtime are present.

Usage: ``python3 scripts/packaging/verify.py --tag 1.0.0 [--archive-dir release]``
"""

from __future__ import annotations

import argparse
import json
import os
import re
import sys
import tarfile
import zipfile

# Top level paths that belong to the development of the theme, not to a server.
DEV_ENTRIES = {
    ".github",
    "AGENTS.md",
    "changes",
    "point.md",
    "scripts",
    "tests",
}

RUNTIME_ENTRIES = [
    "config/app.php",
    "config/theme.php",
    "public/assets/manifest.json",
    "resources/scripts/theme/manifest.ts",
    "resources/views/layouts/admin/theme.blade.php",
    "resources/views/layouts/theme.blade.php",
    "theme.json",
]

APP_VERSION = re.compile(r"'version'\s*=>\s*'([^']+)'")


def read_tar(path: str) -> dict[str, bytes]:
    with tarfile.open(path, "r:gz") as archive:
        return {
            member.name.lstrip("./"): archive.extractfile(member).read()
            for member in archive.getmembers()
            if member.isfile()
        }


def read_zip(path: str) -> dict[str, bytes]:
    with zipfile.ZipFile(path) as archive:
        return {name: archive.read(name) for name in archive.namelist() if not name.endswith("/")}


def check(name: str, files: dict[str, bytes], tag: str) -> list[str]:
    errors: list[str] = []

    def missing(entry: str) -> bool:
        return entry not in files

    for entry in RUNTIME_ENTRIES + ["theme.json"]:
        if missing(entry):
            errors.append(f"{entry} is missing")

    if missing("theme.json") or missing("config/app.php"):
        return errors

    try:
        manifest = json.loads(files["theme.json"])
    except json.JSONDecodeError as error:
        return errors + [f"theme.json is not valid JSON: {error}"]

    if manifest.get("version") != tag:
        errors.append(f"theme.json version '{manifest.get('version')}' does not match the tag '{tag}'")

    panel = manifest.get("pterodactyl")

    if not panel:
        errors.append("theme.json does not declare the Pterodactyl version it is built on")

    app = files["config/app.php"].decode("utf-8")
    version = APP_VERSION.search(app)

    if not version:
        errors.append("config/app.php does not declare the panel version")
    elif panel and version.group(1) != panel:
        errors.append(f"config/app.php reports '{version.group(1)}' but theme.json is built on '{panel}'")

    if "fork-version" in app:
        errors.append("config/app.php still carries the removed NookTheme fork-version")

    for entry in files:
        if entry.split("/")[0] in DEV_ENTRIES:
            errors.append(f"{entry} is a development note and must not ship to a server")
            break

    return errors


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--tag", required=True, help="theme version tag the archives were built from")
    parser.add_argument("--archive-dir", default="release", help="directory holding the archives (default: release)")
    options = parser.parse_args()

    archives = {
        "panel.tar.gz": read_tar(os.path.join(options.archive_dir, "panel.tar.gz")),
        "panel.zip": read_zip(os.path.join(options.archive_dir, "panel.zip")),
    }

    failed = False

    for name, files in archives.items():
        errors = check(name, files, options.tag)

        if errors:
            failed = True
            print(f"{name} failed verification:", file=sys.stderr)

            for error in errors:
                print(f"  {error}", file=sys.stderr)
        else:
            print(f"{name} holds ZeroSix {options.tag} and no development notes")

    return 1 if failed else 0


if __name__ == "__main__":
    sys.exit(main())
