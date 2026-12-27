# Changelog

## 2.0.10 - 2026-12-26
- Fixed: Saving the API key no longer sends the whole key back. The page shows its last four characters (NEWSDATA-BUG-002).
- Added: Saving the key is recorded in the activity log, without the key.

## 2.0.9 - 2026-12-26
- Added: A test that the package starts in the application with every route behind sign-in, and the ownership file.

## 2.0.8 - 2026-09-30
- Fixed: Prevented provider HTTP 422 errors from queries longer than the plan limit by shortening them at word boundaries.

Earlier release history is available in Git.
