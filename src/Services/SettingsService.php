<?php

declare(strict_types=1);

namespace hexa_package_newsdata\Services;

use hexa_core\Library\ServiceSettings\ServiceSettings;

/** NewsData's settings: how to get its key, and its connection test, kept by Core's shared settings. It cannot be switched off here. */
final class SettingsService extends ServiceSettings
{
    /** Names the service, the key it needs, its test and its addresses, which begin with "settings.". */
    public function __construct(NewsDataService $newsData)
    {
        parent::__construct(
            slug: 'newsdata',
            title: 'NewsData',
            intro: 'Searches the NewsData.io news service for stories. This page keeps the key it asks with.',
            test: $newsData->testApiKey(...),
            credential: ['key' => 'api_key', 'label' => 'NewsData API Key', 'help' => 'Paste the API key from your NewsData.io dashboard.'],
            steps: [
                'Go to [newsdata.io](https://newsdata.io).',
                'Create a free account (200 credits/day on free tier).',
                'Go to API Keys in your dashboard.',
                'Copy your API key.',
            ],
            hasSwitch: false,
            routeName: 'settings.newsdata',
        );
    }
}
