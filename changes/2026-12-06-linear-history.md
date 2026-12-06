# Linear history and a single contributor

- GitHub listed 118 contributors for the repository, all of them authors of the
  Pterodactyl history that the `-s ours` merge made an ancestor of `main`
  (4,774 upstream commits, 262 author strings).
- `main` is rewritten as a linear history on top of the pre-merge commit, so the
  upstream commits are no longer reachable: 20 commits, every one authored by
  reski232121. The tree is unchanged (`git diff` against the old head is
  empty), and the old head is kept in a local `backup-before-rewrite` branch.
- Because the panel no longer shares ancestry with `pterodactyl/panel`, an
  upstream release is applied as a patch instead of a merge. A merge would
  reattach the upstream commits and their authors, and the contributor list
  would grow again.
- `scripts/upstream/sync.sh` gains `--patch FILE`, README and CONTRIBUTING
  explain `git apply --3way`, and the "Keeping up with Pterodactyl" steps now
  describe the patch flow.
- The old `RyuZetsu <reski232121@gmail.com>` author string is rewritten to
  `reski232121 <reski232121@users.noreply.github.com>`, so the whole history
  carries one author.
