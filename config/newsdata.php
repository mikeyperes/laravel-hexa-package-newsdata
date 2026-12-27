<?php
return [
    'version' => '2.0.10',

    /*
    |--------------------------------------------------------------------------
    | Default country filter
    |--------------------------------------------------------------------------
    |
    | Comma separated ISO 3166-1 alpha-2 codes sent as NewsData's `country`
    | parameter. Leaving this empty returns worldwide coverage, which swamps a
    | country-focused publication with unrelated markets. Empty preserves the
    | previous worldwide behaviour.
    |
    */

    'default_country' => env('NEWSDATA_DEFAULT_COUNTRY', 'us,gb,ca,au'),


    /*
    |--------------------------------------------------------------------------
    | Maximum page size
    |--------------------------------------------------------------------------
    |
    | Largest `size` the account plan accepts. NewsData rejects a larger value
    | with HTTP 422 rather than clamping, which fails the entire query. Raise
    | this only alongside a plan that supports it.
    |
    */

    'max_page_size' => env('NEWSDATA_MAX_PAGE_SIZE', 10),

    /*
    |--------------------------------------------------------------------------
    | Maximum query length
    |--------------------------------------------------------------------------
    |
    | Longest `q` the account plan accepts. NewsData rejects a longer query
    | with HTTP 422; the service keeps whole words up to this length.
    |
    */

    'max_query_length' => env('NEWSDATA_MAX_QUERY_LENGTH', 100),

];
