<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

it('downloads recent Steam reviews', function (): void {
    config()->set('services.steamworks.app_id', 123456);
    config()->set('services.steamworks.web_api_key', 'publisher-key');

    Http::fake(function (Request $request) {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);
        $input = json_decode($query['input_json'], true, flags: JSON_THROW_ON_ERROR);

        expect($request->url())->toContain('IUserReviewsService/GetAppReviews/v1/')
            ->and($query['key'])->toBe('publisher-key')
            ->and($input)->toMatchArray([
                'appid' => 123456,
                'filter' => 1,
                'languages' => ['all'],
                'num_per_page' => 100,
            ]);

        return Http::response(['response' => [
            'query_summary' => ['total_positive' => 5, 'total_negative' => 1],
            'reviews' => [['voted_up' => true, 'review' => 'Excellent game']],
        ]]);
    });

    $this->artisan('steamworks:reviews --json')
        ->expectsOutputToContain('"app_id": 123456')
        ->assertSuccessful();
});

it('requires a Steam app id', function (): void {
    config()->set('services.steamworks.app_id', null);

    $this->artisan('steamworks:reviews --json')
        ->expectsOutputToContain('Set STEAMWORKS_APP_ID')
        ->assertFailed();
});

it('shows Steam review recommendation and text', function (): void {
    config()->set('services.steamworks.app_id', 123456);

    Http::fake([
        'api.steampowered.com/*' => Http::response(['response' => [
            'query_summary' => ['total_positive' => 1, 'total_negative' => 0],
            'reviews' => [[
                'voted_up' => true,
                'language' => 'english',
                'review' => 'Excellent game',
                'timestamp_created' => 1765756800,
                'author' => ['playtime_at_review' => 90],
            ]],
        ]]),
    ]);

    Livewire::test(\App\Livewire\Steamworks\Reviews::class)
        ->assertSee('Recommended')
        ->assertSee('Excellent game')
        ->assertSee('1.5 h played');
});
