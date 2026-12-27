# Bug Log — laravel-hexa-package-newsdata

Timestamps are EST (UTC−05:00). Never delete an entry.

## NEWSDATA-BUG-002 - Saving a key sent the whole key back - 2026-12-26
- Symptom: the answer to a save carried the full NewsData.io key, and the page put it into its masked field.
- Impact: security. The key could be read from the browser of the administrator who had just saved it. The page itself, when opened, held only the mask.
- Root cause: the save answered with the value it was sent.
- Fix: 2.0.10. The answer and the page hold only the last four characters.
- Guard: `SettingsKeyTest::test_a_saved_key_never_comes_back` and `test_no_page_contains_the_whole_key`.
- Since 2.1.0: Core's key field saves the key and answers with its mask, so the key no longer passes through this package and the code with this bug is gone. The same tests hold it for the new page.

## NEWSDATA-BUG-001 — A query over 100 characters failed the search with HTTP 422

- **Severity:** High
- **Status:** Fixed in 2.0.8, 2026-09-30 14:32:09 EST.
- **Symptom:** High Net Worth (campaign 56, operation 7481) reported
  "NewsData returned HTTP 422." Its compiled query was 113 characters.
  The same query cut to 100 characters returned HTTP 200.
- **Impact:** Every search whose query exceeded the plan limit lost NewsData
  as a provider, silently shrinking the source pool.
- **Root cause:** `NewsDataService::searchArticles()` sent `q` unchanged;
  NewsData rejects a longer `q` instead of truncating it.
- **Patch:** `clampQuery()` keeps whole words up to
  `newsdata.max_query_length` (default 100) before the request.
- **Guard:** `NewsDataService::clampQuery()`.
