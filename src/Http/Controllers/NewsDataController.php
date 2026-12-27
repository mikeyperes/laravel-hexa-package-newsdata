<?php

namespace hexa_package_newsdata\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use hexa_package_newsdata\Services\NewsDataService;

/**
 * NewsDataController — the test page and its searches; the settings page is SettingsController's.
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
