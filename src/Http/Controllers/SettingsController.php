<?php

declare(strict_types=1);

namespace hexa_package_newsdata\Http\Controllers;

use hexa_core\Library\ServiceSettings\ServiceSettingsController;
use hexa_package_newsdata\Services\SettingsService;

/** NewsData's settings page and test button: Core's shared ones, with NewsData's settings. */
final class SettingsController extends ServiceSettingsController
{
    /** Gives Core's page NewsData's settings. */
    public function __construct(SettingsService $settings)
    {
        parent::__construct($settings);
    }
}
