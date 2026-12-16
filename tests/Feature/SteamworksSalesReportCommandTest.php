<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

it('downloads every page of the Steamworks daily sales report', function (): void {
    config()->set('services.steamworks.financial_api_key', 'financial-key');

    Http::fake(function (Request $request) {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

        expect($request->url())->toContain('IPartnerFinancialsService/GetDetailedSales/v001/')
            ->and($query)->toMatchArray([
                'key' => 'financial-key',
                'date' => '2026-12-14',
            ]);

        return match ($query['highwatermark_id']) {
            '0' => Http::response(['response' => [
                'results' => [['country_code' => 'ES', 'net_units_sold' => 2]],
                'max_id' => '42',
            ]]),
            '42' => Http::response(['response' => [
                'results' => [['country_code' => 'US', 'net_units_sold' => 1]],
                'max_id' => '42',
            ]]),
        };
    });

    $this->artisan('steamworks:sales:report --date=2026-12-14 --json')
        ->expectsOutputToContain('"row_count": 2')
        ->assertSuccessful();

    Http::assertSentCount(2);
});

it('requires a Steamworks financial API key', function (): void {
    config()->set('services.steamworks.financial_api_key', null);

    $this->artisan('steamworks:sales:report --date=2026-12-14 --json')
        ->expectsOutputToContain('Set STEAMWORKS_FINANCIAL_API_KEY.')
        ->assertFailed();
});
