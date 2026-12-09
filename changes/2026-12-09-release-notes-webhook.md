# Release notes: Discord webhook security fix (1.2.1)

The `1.2.1` release body did not mention the webhook change even though the
archives already carried it. The release notes now have a short **Security**
section at the top of "What changed" with these facts:

- Subusers no longer see the per-server Discord webhook URL. The client API
  returns `webhook_url` as `null` for every user who is not the server owner.
- Only the owner can change the webhook.
- The application API validates `webhook_url` on server create and update, so
  it rejects URLs that are not Discord webhook URLs.
- An update that leaves the field out keeps the current URL.

No code changed. The tag `1.2.1` still points to `640f40572`, and the archives
`panel.tar.gz` and `panel.zip` stay the same.

## Tests

No test run was needed. This is a text change on GitHub only.
