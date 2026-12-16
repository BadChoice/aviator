<?php

namespace App\Services\Steamworks;

use Illuminate\Support\Facades\Http;

class SteamworksReviews
{
    public function __construct(
        private readonly ?string $webApiKey,
        private readonly string $baseUrl,
    ) {}

    public static function make(): self
    {
        return new self(
            webApiKey: config('services.steamworks.web_api_key'),
            baseUrl: rtrim((string) config('services.steamworks.reviews_base_url'), '/'),
        );
    }

    /**
     * Get one page of recent public reviews from Steam.
     *
     * @return array<string, mixed>
     */
    public function recent(int $appId, string $language = 'all', int $limit = 100): array
    {
        $query = [
            'input_json' => json_encode([
                'appid' => $appId,
                'filter' => 1, // Recent
                'languages' => [$language],
                'review_type' => 0, // All reviews
                'purchase_type' => 1, // Steam and non-Steam purchases
                'num_per_page' => min(max($limit, 1), 100),
            ], JSON_THROW_ON_ERROR),
        ];

        if (filled($this->webApiKey)) {
            $query['key'] = $this->webApiKey;
        }

        $response = Http::acceptJson()
            ->get("{$this->baseUrl}/IUserReviewsService/GetAppReviews/v1/", $query)
            ->throw()
            ->json('response');

        if (! is_array($response)) {
            throw new \UnexpectedValueException('Steamworks returned an invalid reviews response.');
        }

        return $response;
    }
}
