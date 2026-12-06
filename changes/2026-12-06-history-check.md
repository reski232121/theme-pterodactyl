# History check in CI

- `scripts/upstream/check-history.sh` fails when a commit reachable from `main`
  is authored by anyone but reski232121, when a merge commit is reachable, or,
  in a clone that has the upstream remote, when an upstream tag is an ancestor.
  A merged upstream history is how the 118 contributors came back before.
- The Tests workflow gains a `History` job that checks out the full history
  (`fetch-depth: 0`) and runs the script, so a merge that would reattach the
  upstream commits fails CI before it reaches `main`.
- Applying an upstream release as a patch keeps the history linear and passes:
  the resulting commits are authored here and have a single parent.
- README and CONTRIBUTING mention the check next to the patch flow.
