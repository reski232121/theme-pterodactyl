#!/usr/bin/env python3
"""Package the panel for a ZeroSix release.

Builds ``panel.tar.gz`` and ``panel.zip`` from the current working directory in a
way the release workflow and a maintainer's machine agree on:

* the compiled frontend assets under ``public/assets`` are included, so a server
  needs no Node toolchain;
* ``.git``, ``node_modules``, ``vendor`` and the output directory are left out;
* the development notes and tooling are left out as well, so the discussion in
  ``point.md``, ``changes/``, ``tests/``, ``scripts/`` and ``.github/`` never
  ships to a server;
* the archives are checked for the theme files before the script succeeds.

Usage: ``python3 scripts/packaging/package.py [--output-dir release]``
"""

from __future__ import annotations

import argparse
import json
import os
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

EXCLUDED_DIRECTORIES = {".git", "node_modules", "vendor", "release"}
EXCLUDED_FILES = {"panel.tar.gz", "panel.zip"}

REQUIRED_ENTRIES = [
    "theme.json",
    "config/theme.php",
    "public/assets/manifest.json",
    "resources/scripts/theme/manifest.ts",
]


def collect_entries(root: str, output_dir: str) -> list[tuple[str, str]]:
    """Return (absolute path, relative path) pairs for everything to package."""
    excluded = EXCLUDED_DIRECTORIES | {os.path.normpath(output_dir).split(os.sep)[0]}
    entries: list[tuple[str, str]] = []

    for directory, subdirectories, files in os.walk(root):
        subdirectories[:] = sorted(name for name in subdirectories if name not in excluded)

        for name in sorted(files):
            # A worktree checkout keeps ".git" as a file, so match both kinds here.
            if name in EXCLUDED_FILES or name in EXCLUDED_DIRECTORIES:
                continue

            path = os.path.join(directory, name)
            relative = os.path.relpath(path, root)

            # Only the top level entry decides: resources/scripts is part of the
            # panel and must never be mistaken for the build tooling in scripts/.
            if relative.split(os.sep)[0] in DEV_ENTRIES:
                continue

            entries.append((path, relative))

    return entries


def write_tar(entries: list[tuple[str, str]], path: str) -> None:
    with tarfile.open(path, "w:gz") as archive:
        for source, relative in entries:
            archive.add(source, arcname=os.path.join(".", relative))


def write_zip(entries: list[tuple[str, str]], path: str) -> None:
    with zipfile.ZipFile(path, "w", zipfile.ZIP_DEFLATED) as archive:
        for source, relative in entries:
            archive.write(source, relative)


def verify(tar_path: str, zip_path: str) -> list[str]:
    """Return the required theme entries missing from either archive."""
    with tarfile.open(tar_path, "r:gz") as archive:
        tar_names = {name.lstrip("./") for name in archive.getnames()}

    with zipfile.ZipFile(zip_path) as archive:
        zip_names = set(archive.namelist())

    return [entry for entry in REQUIRED_ENTRIES if entry not in tar_names or entry not in zip_names]


def theme_version(root: str) -> str:
    with open(os.path.join(root, "theme.json"), encoding="utf-8") as manifest:
        return str(json.load(manifest).get("version", "unknown"))


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--root", default=".", help="panel directory to package (default: .)")
    parser.add_argument("--output-dir", default="release", help="where the archives are written (default: release)")
    options = parser.parse_args()

    root = os.path.abspath(options.root)
    output_dir = os.path.join(root, options.output_dir)
    os.makedirs(output_dir, exist_ok=True)

    tar_path = os.path.join(output_dir, "panel.tar.gz")
    zip_path = os.path.join(output_dir, "panel.zip")

    entries = collect_entries(root, options.output_dir)
    write_tar(entries, tar_path)
    write_zip(entries, zip_path)

    missing = verify(tar_path, zip_path)

    if missing:
        print(f"archives are missing required entries: {', '.join(missing)}", file=sys.stderr)
        return 1

    print(f"ZeroSix {theme_version(root)}: {len(entries)} files packaged")

    for path in (tar_path, zip_path):
        print(f"  {os.path.relpath(path, root)}  {os.path.getsize(path) / 1024 / 1024:.2f} MiB")

    return 0


if __name__ == "__main__":
    sys.exit(main())
