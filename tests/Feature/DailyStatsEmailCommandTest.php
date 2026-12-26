<?php

use App\Mail\DailyStatsSummary;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

it('emails the App Store, Steam sales and Steam reviews daily summary', function (): void {
    config()->set('services.daily_stats.recipients', 'jordi@example.test, team@example.test');
    config()->set('services.steamworks.financial_api_key', 'financial-key');
    config()->set('services.steamworks.app_id', 123456);

    Sale::create([
        'provider' => 'APPLE', 'sku' => 'game-one', 'title' => 'Game One',
        'begin_date' => '2026-12-14', 'currency_of_proceeds' => 'EUR',
        'units' => 3, 'developer_proceeds' => 7.50, 'row_hash' => 'daily-summary-sale',
    ]);

    Http::fake(function (Request $request) {
        if (str_contains($request->url(), 'GetDetailedSales')) {
            return Http::response(['response' => [
                'results' => [['app_name' => 'Steam Game', 'net_units_sold' => 2]],
                'max_id' => '0',
            ]]);
        }

        return Http::response(['response' => [
            'query_summary' => ['total_positive' => 5, 'total_negative' => 1],
            'reviews' => [['voted_up' => true, 'review' => 'Excellent game']],
        ]]);
    });
    Mail::fake();

    $this->artisan('stats:remind --date=2026-12-14')->assertSuccessful();

    Mail::assertSent(DailyStatsSummary::class, function (DailyStatsSummary $mail): bool {
        $data = $mail->summary;

        return $mail->hasTo('jordi@example.test')
            && $data['appStoreSales'][0]['title'] === 'Game One'
            && $data['steamSales']['rows'][0]['units'] === 2
            && $data['steamReviews']['positive'] === 5;
    });
    Mail::assertSent(DailyStatsSummary::class, 2);
});

it('requires at least one configured daily summary recipient', function (): void {
    config()->set('services.daily_stats.recipients', '');

    $this->artisan('stats:remind --date=2026-12-14')
        ->expectsOutputToContain('Set DAILY_STATS_RECIPIENTS')
        ->assertFailed();
});
