# laravel-hexa-package-newsdata

Searches the NewsData.io news service and returns every story in one fixed set of fields. It does not read the full page of a story, store stories or decide which ones to use.

## Identity

- Kind: Laravel package
- Package slug: `newsdata`
- Composer name: `hexawebsystems/laravel-hexa-package-newsdata`
- PHP namespace: `hexa_package_newsdata`
- Version: `2.0.10`
- Installed on: Publish

## Required packages and tools

- PHP `^8.2`: the language, declared in `composer.json`.
- Laravel: routes, views and logging. Not declared in `composer.json`.
- Hexa Core: credential storage, page layout, sign-in and role checks, sidebar links, activity log, package card and the protected web client. Not declared in `composer.json`.

## Features

- **Article search.** `NewsDataService::searchArticles($query, $size = 10, $language = 'en', $country = null)` returns `success`, `message` and `data` with `articles` and `total`. `$country` takes one code or several separated by commas; without it the default country setting applies. Main file: `src/Services/NewsDataService.php`.
- **Plan limits.** The service lowers the page size to the configured limit and shortens a long query at a word boundary, because NewsData.io refuses a search over the plan's limits (NEWSDATA-BUG-001).
- **One story shape.** Every story has `source_api`, `title`, `description`, `content`, `url`, `image`, `published_at`, `source_name`, `source_url`, `author`, `categories`, `keywords`, `language` and `country`. Several authors or countries are joined with commas.
- **Key test.** `NewsDataService::testApiKey($apiKey = null)` asks for one story and reports whether the key works. Without an argument it tests the saved key.

## How it is used

Every route needs a signed-in user whose role allows that route name (`web`, `auth`, `locked`, `system_lock`, `two_factor`, `role`).

| Route | Name | What it does |
| --- | --- | --- |
| `GET /newsdata` | `newsdata.index` | Test page for searches |
| `GET /raw-newsdata` | `newsdata.raw` | The same test page |
| `GET /settings/newsdata` | `settings.newsdata` | Settings page |
| `POST /settings/newsdata/save` | `settings.newsdata.save` | Saves the key and answers with its last four characters |
| `POST /settings/newsdata/test` | `settings.newsdata.test` | Tests the key sent, or the saved one |
| `POST /newsdata/search` | `newsdata.search` | Searches; needs `query`, takes `size` and `language` |

The package has no commands.

## Settings

- The NewsData.io key: Hexa Core credential `newsdata` / `api_key`, no default. Set it at `/settings/newsdata`, which shows its last four characters and has the Test button.
- `newsdata.default_country`: countries sent when a search names none. Default `us,gb,ca,au`, environment value `NEWSDATA_DEFAULT_COUNTRY`. Empty searches every country.
- `newsdata.max_page_size`: the most stories one request may ask for. Default `10`, environment value `NEWSDATA_MAX_PAGE_SIZE`.
- `newsdata.max_query_length`: the longest query in characters, never below 10. Default `100`, environment value `NEWSDATA_MAX_QUERY_LENGTH`.
- `newsdata.version`: the package version.
- The last four are in `config/newsdata.php`. Raise the two limits only with a plan that allows it.

## Extension points

- `newsdata.default_country`, `newsdata.max_page_size` and `newsdata.max_query_length`: the host sets its own values.
- `NewsDataService` takes an optional web client in its constructor, so a test or a host can pass its own.
- The package offers no events and no contracts.

## What it calls

- Hexa Core: `CredentialService`, `ActivityLog`, `SafeOutboundHttpClient` and `PackageRegistryService`.
- NewsData.io, at `newsdata.io`: `news` and `latest` of version 1. One request each, no redirects, at most 4 MB and 15 seconds (10 for the key test).

## Code layout

- `src/Services/`: the connection to NewsData.io.
- `src/Http/Controllers/`: the pages and their actions.
- `src/Providers/`: the service provider.
- `config/` and `routes/`: defaults and routes.
- `resources/views/`: the settings page, its card on the application's settings page, and the test page.
- `tests/`: the tests.
- `BUGLOG.md`: the bug log. Its entries are named `NEWSDATA-BUG-<number>`.

## Tests

Covered: the search request, the story fields, a missing key, bad and oversized answers, redirects and failures without showing the key, saving a key without showing it, the key test, and that the package starts with every route behind sign-in.

Run from the application root: `php scripts/test-packages.php --package=laravel-hexa-package-newsdata`
