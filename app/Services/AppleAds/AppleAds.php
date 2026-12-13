<?php

namespace App\Services\AppleAds;

use Firebase\JWT\JWT;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AppleAds
{
    public function __construct(
        private readonly string $clientId,
        private readonly string $teamId,
        private readonly string $keyId,
        private readonly string $privateKey,
        private readonly ?string $contextId,
        private readonly string $baseUrl,
        private readonly string $tokenUrl,
        private readonly string $currency,
        private readonly bool $isPlatformApi,
        private readonly ?string $accessToken = null,
    ) {}

    public static function make(?string $organization = null): self
    {
        $keyPath = config('services.apple_ads.private_key');

        if (! is_string($keyPath) || $keyPath === '' || ! is_readable($keyPath)) {
            throw new AppleAdsException('APPLE_ADS_PRIVATE_KEY must point to a readable private key outside the repository.');
        }

        $isPlatformApi = config('services.apple_ads.api_version') === 'platform';
        $contextSetting = $isPlatformApi ? 'ad_account_id' : 'org_id';
        $contextId = self::contextId($organization, $isPlatformApi, $contextSetting);
        foreach (['client_id', 'team_id', 'key_id', $contextSetting] as $setting) {
            if ($setting === $contextSetting ? blank($contextId) : blank(config("services.apple_ads.{$setting}"))) {
                throw new AppleAdsException('Missing Apple Ads configuration: APPLE_ADS_'.strtoupper($setting).'.');
            }
        }

        return new self(
            clientId: trim((string) config('services.apple_ads.client_id')),
            teamId: trim((string) config('services.apple_ads.team_id')),
            keyId: trim((string) config('services.apple_ads.key_id')),
            privateKey: (string) file_get_contents($keyPath),
            contextId: $contextId,
            baseUrl: rtrim((string) config('services.apple_ads.base_url'), '/'),
            tokenUrl: (string) config('services.apple_ads.token_url'),
            currency: (string) config('services.apple_ads.currency'),
            isPlatformApi: $isPlatformApi,
            accessToken: filled(config('services.apple_ads.access_token')) ? trim((string) config('services.apple_ads.access_token')) : null,
        );
    }

    /**
     * Build a Platform API client for endpoints that intentionally have no
     * ad-account context, such as the ACL discovery endpoint.
     */
    public static function makeUnscopedPlatform(): self
    {
        $keyPath = config('services.apple_ads.private_key');

        if (! is_string($keyPath) || $keyPath === '' || ! is_readable($keyPath)) {
            throw new AppleAdsException('APPLE_ADS_PRIVATE_KEY must point to a readable private key outside the repository.');
        }

        if (config('services.apple_ads.api_version') !== 'platform') {
            throw new AppleAdsException('The accounts:discover operation requires APPLE_ADS_API_VERSION=platform.');
        }

        foreach (['client_id', 'team_id', 'key_id'] as $setting) {
            if (blank(config("services.apple_ads.{$setting}"))) {
                throw new AppleAdsException('Missing Apple Ads configuration: APPLE_ADS_'.strtoupper($setting).'.');
            }
        }

        return new self(
            clientId: trim((string) config('services.apple_ads.client_id')),
            teamId: trim((string) config('services.apple_ads.team_id')),
            keyId: trim((string) config('services.apple_ads.key_id')),
            privateKey: (string) file_get_contents($keyPath),
            contextId: null,
            baseUrl: rtrim((string) config('services.apple_ads.base_url'), '/'),
            tokenUrl: (string) config('services.apple_ads.token_url'),
            currency: (string) config('services.apple_ads.currency'),
            isPlatformApi: true,
            accessToken: filled(config('services.apple_ads.access_token')) ? trim((string) config('services.apple_ads.access_token')) : null,
        );
    }

    /** @return array<string, mixed> */
    public function call(string $method, string $url, ?array $params = null, ?array $data = null): array
    {
        $response = match (strtoupper($method)) {
            'GET' => $this->request()->get($url, $params ?? []),
            'POST' => $this->request()->post($url, $data ?? []),
            'PUT' => $this->request()->put($url, $data ?? []),
            'DELETE' => $this->request()->delete($url, $data ?? []),
            default => throw new AppleAdsException("Unsupported HTTP method: {$method}"),
        };

        if ($response->successful()) {
            return $response->json() ?? [];
        }

        report(new AppleAdsException("Apple Ads API request failed ({$response->status()})."));

        throw new AppleAdsException("Apple Ads API request failed ({$response->status()}): ".Str::limit($response->body(), 500));
    }

    /** @return array<string, mixed> */
    public function getCampaigns(?array $params = null): array
    {
        if ($this->isPlatformApi) {
            return $this->call('POST', "{$this->baseUrl}/campaigns/query", data: [
                'pagination' => [
                    'offset' => $params['offset'] ?? 0,
                    'pageSize' => $params['limit'] ?? 50,
                    'fetchTotalCount' => true,
                ],
            ]);
        }

        return $this->call('GET', "{$this->baseUrl}/campaigns", $params);
    }

    /** @return array<string, mixed> */
    public function getCampaign(string $id): array
    {
        return $this->call('GET', "{$this->baseUrl}/campaigns/{$id}");
    }

    /** @return array<string, mixed> */
    public function getAdGroups(string $campaignId, ?array $params = null): array
    {
        return $this->call('GET', "{$this->baseUrl}/campaigns/{$campaignId}/adgroups", $params);
    }

    /** @return array<string, mixed> */
    public function getAds(string $campaignId, string $adGroupId, ?array $params = null): array
    {
        return $this->call('GET', "{$this->baseUrl}/campaigns/{$campaignId}/adgroups/{$adGroupId}/ads", $params);
    }

    /** @return array<string, mixed> */
    public function getCampaignMetrics(string $campaignId, array $params): array
    {
        return $this->call('POST', "{$this->baseUrl}/reports/campaigns/{$campaignId}", data: $params);
    }

    /** @return array<string, mixed> */
    public function getKeywords(string $campaignId, string $adGroupId, ?array $params = null): array
    {
        return $this->call('GET', "{$this->baseUrl}/campaigns/{$campaignId}/adgroups/{$adGroupId}/targetingkeywords", $params);
    }

    /** @return array<string, mixed> */
    public function updateCampaign(string $id, array $data): array
    {
        if ($this->isPlatformApi) {
            if (isset($data['dailyBudgetAmount'])) {
                $data['dailyBudget'] = ['value' => [
                    'amount' => $data['dailyBudgetAmount']['amount'],
                    'currency' => $this->currency,
                ]];
                unset($data['dailyBudgetAmount']);
            }

            return $this->call('PUT', "{$this->baseUrl}/campaigns/{$id}", data: $data);
        }

        return $this->call('PUT', "{$this->baseUrl}/campaigns/{$id}", data: ['campaign' => $data]);
    }

    /** @return array<string, mixed> */
    public function updateKeywordBid(string $campaignId, string $adGroupId, string $keywordId, array $data): array
    {
        return $this->call('PUT', "{$this->baseUrl}/campaigns/{$campaignId}/adgroups/{$adGroupId}/targetingkeywords/{$keywordId}", data: $data);
    }

    /** @return array<string, mixed> */
    public function platform(string $method, string $path, array $data = []): array
    {
        if (! $this->isPlatformApi) {
            throw new AppleAdsException('This command requires APPLE_ADS_API_VERSION=platform.');
        }

        return $this->call($method, $this->baseUrl.'/'.ltrim($path, '/'), data: $data);
    }

    private function request(): PendingRequest
    {
        $request = Http::acceptJson()
            ->asJson()
            ->timeout(30)
            ->retry(2, 250, throw: false)
            ->withToken($this->token());

        if ($this->contextId !== null) {
            $request = $request->withHeaders([
                'X-AP-Context' => ($this->isPlatformApi ? 'adAccountId=' : 'orgId=').$this->contextId,
            ]);
        }

        return $request;
    }

    private function token(): string
    {
        if ($this->accessToken !== null) {
            return $this->accessToken;
        }

        return Cache::remember('apple_ads.oauth_access_token', now()->addMinutes(50), function (): string {
            $response = Http::asForm()->acceptJson()->timeout(30)->post($this->tokenUrl, [
                'grant_type' => 'client_credentials',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientAssertion(),
                'scope' => 'searchadsorg',
            ]);

            if (! $response->successful() || ! filled($response->json('access_token'))) {
                throw new AppleAdsException("Apple OAuth token request failed ({$response->status()}): ".Str::limit($response->body(), 500));
            }

            return (string) $response->json('access_token');
        });
    }

    private function clientAssertion(): string
    {
        $now = time();

        return JWT::encode([
            'iss' => $this->teamId,
            'sub' => $this->clientId,
            'aud' => 'https://appleid.apple.com',
            'iat' => $now,
            'exp' => $now + 180,
        ], $this->privateKey, 'ES256', $this->keyId);
    }

    private static function contextId(?string $organization, bool $isPlatformApi, string $contextSetting): string
    {
        if (blank($organization)) {
            return trim((string) config("services.apple_ads.{$contextSetting}"));
        }

        $contexts = config('services.apple_ads.'.($isPlatformApi ? 'ad_accounts' : 'organizations'), []);
        $contextId = is_array($contexts) ? $contexts[$organization] ?? null : null;

        if (blank($contextId)) {
            $available = is_array($contexts) ? implode(', ', array_keys($contexts)) : '';
            throw new AppleAdsException("Unknown Apple Ads organization alias '{$organization}'. Available aliases: {$available}.");
        }

        return trim((string) $contextId);
    }
}
