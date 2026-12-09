# Hide the Discord webhook from subusers and validate it on the application API

Date: 2026-12-09
Version: 1.2.1
Type: security fix

## Problem

1. `ServerTransformer` sent `webhook_url` to every user that can read the server, including subusers. The URL is a secret: anyone who has it can post messages to the Discord channel.
2. The client rename endpoint accepted a `webhook_url` from a subuser with the `settings.rename` permission, so a subuser could overwrite the owner's webhook.
3. The application API create (`POST /api/application/servers`) and details update (`PATCH /api/application/servers/{server}/details`) endpoints did not accept `webhook_url`. They also did not validate it, and every details update reset the stored URL to `null`.

## Changes

- `app/Transformers/Api/Client/ServerTransformer.php`: `webhook_url` is `null` when the request user is not the server owner.
- `app/Http/Controllers/Api/Client/Servers/SettingsController.php`: only the owner may change `webhook_url` on rename. A subuser keeps the stored value, even if the request sends a new one.
- `app/Http/Requests/Api/Application/Servers/StoreServerRequest.php`: new `webhook_url` rule with `ValidDiscordWebhookUrl`, and the value is passed to `ServerCreationService`.
- `app/Http/Requests/Api/Application/Servers/UpdateServerDetailsRequest.php`: new `webhook_url` rule with `ValidDiscordWebhookUrl`. When the field is absent the stored value is kept, so a details update no longer clears the URL.
- `resources/scripts/api/server/getServer.ts`: new `isOwner` field, read from `server_owner`.
- `resources/scripts/api/server/renameServer.ts`: send `webhook_url` only when the caller passes a value.
- `resources/scripts/components/server/settings/RenameServerBox.tsx`: the webhook field shows only for the owner, and the submit body omits `webhook_url` for subusers.

## Notes

- The admin API and admin panel still read and write the URL, as before.
- A subuser can still see that a webhook is set? No: the field is `null` for subusers, so the value of `webhook_url` gives no hint about it.

## Details update fix

A test for the details endpoint found a second bug: `DetailsModificationService` always wrote `tags` and `notes`, so a request that left `tags` out saved `[]` against a `nullable|string` model rule and returned 500. The service now writes `notes` and `tags` only when the request contains them. The `tags` model rule is now `nullable|array` to match the JSON column and the array cast; `ServerDetailsFormRequest` keeps the string rule for the admin form, and the service turns that string into an array.

## Tests

- `tests/Integration/Api/Client/Server/ServerWebhookVisibilityTest.php`: the owner receives the URL, a subuser receives `null` in the server view and in the server list.
- `tests/Integration/Api/Application/Servers/ServerWebhookValidationTest.php`: create and details update reject a non-Discord URL with 422 and the `webhook_url` field, create stores a valid URL, and a details update without the field keeps the stored URL.

## Checks

- `php -l` on the changed PHP files.
- `php-cs-fixer` with the project config.
- `tsc --noEmit` and `eslint` on the changed TypeScript files.
- `SKIP_MIGRATIONS=1 phpunit` for the new tests: 5 tests, 19 assertions, no failure. The 5 "risky" notes are the existing handler warning in this test environment.
- `SKIP_MIGRATIONS=1 phpunit` for `ClientControllerTest`, `SettingsControllerTest`, `ServerControllerTest` and `ServerManagementControllerTest`: 27 tests, no failure.
