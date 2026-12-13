<?php

declare(strict_types=1);

use App\Services\AppleAds\AppleAds;
use Illuminate\Support\Facades\Http;

it('prints a campaign update as a dry run unless explicitly confirmed', function (): void {
    $this->artisan('appleads:campaigns:update', [
        'campaignId' => '123',
        '--name' => 'New name',
        '--daily-budget' => '25.50',
        '--status' => 'paused',
        '--country' => ['es'],
        '--json' => true,
    ])
        ->expectsOutputToContain('"dry_run": true')
        ->assertSuccessful();
});

it('rejects invalid mutable campaign values', function (): void {
    $this->artisan('appleads:campaigns:update 123 --daily-budget=0 --json')
        ->expectsOutputToContain('daily-budget must be a positive number')
        ->assertFailed();
});

it('uses the Apple campaign envelope for partial updates', function (): void {
    Http::fake([
        'https://api.searchads.apple.com/api/v5/campaigns/123' => Http::response(['data' => ['id' => 123]], 200),
    ]);

    $client = new AppleAds(
        clientId: 'client',
        teamId: 'team',
        keyId: 'key',
        privateKey: 'not-used-when-an-access-token-is-provided',
        contextId: 'org',
        baseUrl: 'https://api.searchads.apple.com/api/v5',
        tokenUrl: 'https://appleid.apple.com/auth/oauth2/token',
        currency: 'USD',
        isPlatformApi: false,
        accessToken: 'test-token',
    );

    $client->updateCampaign('123', ['name' => 'Renamed', 'status' => 'PAUSED']);

    Http::assertSent(fn ($request) => $request->method() === 'PUT'
        && $request->url() === 'https://api.searchads.apple.com/api/v5/campaigns/123'
        && $request['campaign'] === ['name' => 'Renamed', 'status' => 'PAUSED']
        && $request->hasHeader('X-AP-Context', 'orgId=org'));
});

it('uses the Platform API query, context, and partial-update format', function (): void {
    Http::fake([
        'https://api.ads.apple.com/v1/campaigns/query' => Http::response(['data' => []], 200),
        'https://api.ads.apple.com/v1/campaigns/123' => Http::response(['data' => ['id' => 123]], 200),
    ]);

    $client = new AppleAds(
        clientId: 'client', teamId: 'team', keyId: 'key', privateKey: 'unused', contextId: '42',
        baseUrl: 'https://api.ads.apple.com/v1', tokenUrl: 'https://appleid.apple.com/auth/oauth2/token',
        currency: 'EUR', isPlatformApi: true, accessToken: 'test-token',
    );

    $client->getCampaigns(['limit' => 10, 'offset' => 2]);
    $client->updateCampaign('123', ['dailyBudgetAmount' => ['amount' => '25.50'], 'status' => 'PAUSED']);

    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'https://api.ads.apple.com/v1/campaigns/query'
        && $request['pagination'] === ['offset' => 2, 'pageSize' => 10, 'fetchTotalCount' => true]
        && $request->hasHeader('X-AP-Context', 'adAccountId=42'));
    Http::assertSent(fn ($request) => $request->method() === 'PUT'
        && $request['dailyBudget'] === ['value' => ['amount' => '25.50', 'currency' => 'EUR']]
        && $request['status'] === 'PAUSED'
        && ! isset($request['campaign']));
});

it('allows unscoped Platform API discovery calls without an ad account header', function (): void {
    Http::fake([
        'https://api.ads.apple.com/v1/acls' => Http::response(['data' => []], 200),
    ]);

    $client = new AppleAds(
        clientId: 'client', teamId: 'team', keyId: 'key', privateKey: 'unused', contextId: null,
        baseUrl: 'https://api.ads.apple.com/v1', tokenUrl: 'https://appleid.apple.com/auth/oauth2/token',
        currency: 'EUR', isPlatformApi: true, accessToken: 'test-token',
    );

    $client->platform('GET', 'acls');

    Http::assertSent(fn ($request) => $request->method() === 'GET'
        && $request->url() === 'https://api.ads.apple.com/v1/acls'
        && ! $request->hasHeader('X-AP-Context'));
});
