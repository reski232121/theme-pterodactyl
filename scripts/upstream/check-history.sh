#!/usr/bin/env bash
#
# Fail when the linear panel history picks up upstream ancestry again.
#
# ZeroSix keeps the contributor list to its own author. A merge of
# pterodactyl/panel (or of any branch carrying it) makes the upstream commits
# reachable from main, and GitHub counts every one of their authors. Upstream
# releases are applied as patches, which this check allows: those commits are
# authored here and have a single parent.
#
# Usage: scripts/upstream/check-history.sh
#   EXPECTED_AUTHOR=name overrides the only allowed commit author

set -euo pipefail

EXPECTED_AUTHOR=${EXPECTED_AUTHOR:-reski232121}
fail=0

authors=$(git log --format='%aN' | sort -u)

if [ "$authors" != "$EXPECTED_AUTHOR" ]; then
    echo "Commits reachable from HEAD are not all authored by $EXPECTED_AUTHOR:" >&2
    printf '  %s\n' "$authors" >&2
    echo "A merge of pterodactyl/panel probably made upstream commits reachable; apply the release as a patch instead." >&2
    fail=1
fi

merges=$(git rev-list --merges HEAD)

if [ -n "$merges" ]; then
    echo "These merge commits make another history reachable from HEAD:" >&2
    printf '  %s\n' "$merges" >&2
    echo "Rebase the change onto main instead of merging it." >&2
    fail=1
fi

# A clone that has the upstream remote (not the CI checkout) can be checked
# against it directly, so a merge is caught before it is pushed.
while read -r ref; do
    [ -n "$ref" ] || continue

    if git merge-base --is-ancestor "$ref" HEAD 2>/dev/null; then
        echo "$ref is an ancestor of HEAD, so its commits and authors count as contributors." >&2
        fail=1
    fi
done < <(git for-each-ref --format='%(refname)' 'refs/remotes/pterodactyl/*')

if [ "$fail" -ne 0 ]; then
    exit 1
fi

echo "History is linear: $(git rev-list --count HEAD) commits, all authored by $EXPECTED_AUTHOR"
