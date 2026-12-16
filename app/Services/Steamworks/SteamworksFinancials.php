<?php

namespace App\Services\Steamworks;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class SteamworksFinancials
{
    public function __construct(
        private readonly string $financialApiKey,
        private readonly string $baseUrl,
    ) {}

    public static function make(): self
    {
        return new self(
            financialApiKey: (string) config('services.steamworks.financial_api_key'),
            baseUrl: rtrim((string) config('services.steamworks.base_url'), '/'),
        );
    }

    /**
     * Retrieve every page of Steamworks financial sales for a Pacific Time date.
     *
     * @return array<int, array<string, mixed>>
     *
     * @throws RequestException
     */
    public function detailedSales(string $date): array
    {
        $results = [];
        $highwatermarkId = '0';

        do {
            $response = Http::acceptJson()
                ->get("{$this->baseUrl}/IPartnerFinancialsService/GetDetailedSales/v001/", [
                    'key' => $this->financialApiKey,
                    'date' => $date,
                    'highwatermark_id' => $highwatermarkId,
                ])
                ->throw()
                ->json('response');

            if (! is_array($response)) {
                throw new \UnexpectedValueException('Steamworks returned an invalid financial sales response.');
            }

            $pageResults = $response['results'] ?? [];
            if (! is_array($pageResults)) {
                throw new \UnexpectedValueException('Steamworks returned invalid financial sales results.');
            }

            array_push($results, ...$pageResults);

            $maxId = isset($response['max_id']) ? (string) $response['max_id'] : null;
            if ($maxId === null) {
                throw new \UnexpectedValueException('Steamworks financial sales response did not include max_id.');
            }

            $hasMore = $maxId !== $highwatermarkId;
            $highwatermarkId = $maxId;
        } while ($hasMore);

        return $results;
    }
}
