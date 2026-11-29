# laravel-hexa-package-newsdata

Search NewsData.io and normalize matching news articles for callers and the raw test page.

## Identity

- Kind · Laravel package
- Package slug · `newsdata`
- Composer · `hexawebsystems/laravel-hexa-package-newsdata`
- PHP namespace · `hexa_package_newsdata`
- Version · `2.0.8`
- Requires PHP · `^8.2`
- Installed on · Publish

## Features

- Call `NewsDataService::searchArticles()` in `src/Services/NewsDataService.php` with a query and optional page size, language, or country.
- The settings page saves the provider key and tests API access. The service caps page size and shortens long queries at word boundaries.

## How it is used

These routes use the application’s authenticated web and role middleware.

| Route | Name |
| --- | --- |
| `GET /newsdata` | `newsdata.index` |
| `GET /raw-newsdata` | `newsdata.raw` |
| `GET /settings/newsdata` | `settings.newsdata` |
| `POST /settings/newsdata/save` | `settings.newsdata.save` |
| `POST /settings/newsdata/test` | `settings.newsdata.test` |
| `POST /newsdata/search` | `newsdata.search` |

## Settings

- The Core credential vault stores `newsdata` / `api_key`. Set it on the NewsData settings page.
- `newsdata.default_country` defaults to `us,gb,ca,au`, `newsdata.max_page_size` to `10`, and `newsdata.max_query_length` to `100`. They read `NEWSDATA_DEFAULT_COUNTRY`, `NEWSDATA_MAX_PAGE_SIZE`, and `NEWSDATA_MAX_QUERY_LENGTH`.

## What it calls

NewsData.io API and Hexa Core credential storage, package registry, and outbound HTTP client.

## Code layout

- `src/` contains the provider and package implementation.
- `routes/` registers the package’s web routes.
- `config/` holds package defaults.
- `resources/` contains the package views and any browser assets.

## Tests

Coverage lives in `tests/Feature/NewsDataServiceTest.php`, `tests/Feature/NewsDataServiceTransportTest.php`.

From the Publish application root, run `vendor/bin/phpunit packages/hexawebsystems/laravel-hexa-package-newsdata/tests`.
