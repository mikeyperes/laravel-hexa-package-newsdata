<?php

namespace hexa_package_newsdata\Http\Controllers;

use hexa_core\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use hexa_package_newsdata\Services\NewsDataService;

/**
 * NewsDataController — handles settings, raw view, and API test endpoints.
 */
class NewsDataController extends Controller
{
    /**
     * Show the raw development/test page.
     *
     * @return \Illuminate\View\View
     */
    public function raw()
    {
        return view('newsdata::raw.index');
    }

    /**
     * Show the NewsData settings page.
     *
     * @return \Illuminate\View\View
     */
    public function settings()
    {
        return view('newsdata::settings.index', [
            'apiKey' => app(\hexa_core\Services\CredentialService::class)->getMasked('newsdata', 'api_key'),
        ]);
    }

    /**
     * Save the NewsData API key.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveSettings(Request $request)
    {
        $request->validate(['api_key' => 'required|string']);

        // CRITICAL - see BUGLOG.md NEWSDATA-BUG-002.
        // Summary: saves the NewsData key and answers with its masked form only.
        // Issue: the answer to a save carried the whole key back to the browser (found 2026-12-26).
        // Solution: the page gets Hexa Core's own mask, the last four characters, so there is no
        // whole key to show; hiding it in the page alone would still have sent it.
        // Test: SettingsKeyTest::test_a_saved_key_never_comes_back.
        app(\hexa_core\Services\CredentialService::class)->store('newsdata', 'api_key', trim((string) $request->input('api_key')));
        ActivityLog::log('newsdata', 'api_key_saved', 'The NewsData API key was saved.');

        return response()->json([
            'success' => true,
            'message' => 'NewsData API key saved successfully.',
            'masked_key' => app(\hexa_core\Services\CredentialService::class)->getMasked('newsdata', 'api_key'),
        ]);
    }

    /**
     * Test the NewsData API key.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function testApiKey(Request $request)
    {
        $service = app(NewsDataService::class);
        $apiKey = $request->input('api_key') ?: null;
        $result = $service->testApiKey($apiKey);

        return response()->json($result);
    }

    /**
     * Search articles via NewsData API (for raw page testing).
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchArticles(Request $request)
    {
        $request->validate(['query' => 'required|string']);

        $service = app(NewsDataService::class);
        $result = $service->searchArticles(
            $request->input('query'),
            $request->input('size', 10),
            $request->input('language', 'en')
        );

        return response()->json($result);
    }
}
