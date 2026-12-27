<?php

namespace HexaPackageSmokeTests\LaravelHexaPackageNewsData;

use hexa_core\Models\ActivityLog;
use hexa_core\Models\Setting;
use hexa_core\Services\CredentialService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** The NewsData.io key is saved in the credential store and never sent back whole (NEWSDATA-BUG-002). */
final class SettingsKeyTest extends TestCase
{
    use RefreshDatabase;

    /** An invented key, long enough to tell it from its mask. */
    private const KEY = 'fixture-secret-key-1234';

    /** Saving answers with the last four characters at most, stores the key encrypted and records the save without it. */
    public function test_a_saved_key_never_comes_back(): void
    {
        $answer = $this->withoutMiddleware()->postJson(route('credentials.save'), ['slug' => 'newsdata', 'key_name' => 'api_key', 'value' => self::KEY])->assertOk();

        $this->assertTrue($answer->json('success'));
        $this->assertStringNotContainsString(self::KEY, (string) $answer->getContent());
        $this->assertStringEndsWith('1234', $answer->json('masked'));
        $this->assertSame(self::KEY, app(CredentialService::class)->get('newsdata', 'api_key'));
        $this->assertSame(0, DB::table('settings')->where('value', 'like', '%'.self::KEY.'%')->count());
        $entry = ActivityLog::query()->where('category', 'credentials')->where('action', 'save')->firstOrFail();
        $this->assertStringNotContainsString(self::KEY, (string) $entry->toJson());
    }

    /** The page says how to get the key, offers Core's key field and says nothing about a switch the service does not have. */
    public function test_the_page_says_how_to_get_the_key(): void
    {
        $this->withoutMiddleware()->get(route('settings.newsdata'))->assertOk()
            ->assertSeeInOrder(['NewsData Settings', 'How to set up NewsData API Key', 'href="https://newsdata.io"', 'settings\/newsdata\/test', 'Paste the API key from your NewsData.io dashboard.'], false)
            ->assertDontSee('Enable NewsData');
    }

    /** Neither page of the package contains the whole key, only its mask. */
    public function test_no_page_contains_the_whole_key(): void
    {
        app(CredentialService::class)->store('newsdata', 'api_key', self::KEY);
        Setting::flushRuntimeCache();
        $this->withoutMiddleware();

        $settings = (string) $this->get(route('settings.newsdata'))->assertOk()->getContent();
        $this->assertStringNotContainsString(self::KEY, $settings);
        $this->assertMatchesRegularExpression('/masked: .*1234/', $settings);
        $this->assertStringNotContainsString(self::KEY, (string) $this->get(route('newsdata.index'))->assertOk()->getContent());
    }
}
