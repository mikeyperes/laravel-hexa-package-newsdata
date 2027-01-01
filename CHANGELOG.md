# Changelog

## 2.1.1 - 2027-01-01
- Added: `composer.json` states the version, so every application can read which version it has installed.

## 2.1.0 - 2026-12-27
- Changed: the settings page is Core's shared one: setup steps, the key and its test, one below the other. The addresses of the page and the test, and the answers of the test, are the same. Needs Core 11.20.0.
- Changed: Core's key field saves the key. The line in the activity log is Core's own, "Credential saved: newsdata.api_key", and the page can also show or copy the saved key, as on Core's other settings pages.
- Changed: the key test always tests the saved key. It could also take one in the request; no page sent one.
- Removed: the address `POST /settings/newsdata/save`; only the old page called it.

## 2.0.10 - 2026-12-26
- Fixed: Saving the API key no longer sends the whole key back. The page shows its last four characters (NEWSDATA-BUG-002).
- Added: Saving the key is recorded in the activity log, without the key.

## 2.0.9 - 2026-12-26
- Added: A test that the package starts in the application with every route behind sign-in, and the ownership file.

## 2.0.8 - 2026-09-30
- Fixed: Prevented provider HTTP 422 errors from queries longer than the plan limit by shortening them at word boundaries.

Earlier release history is available in Git.
