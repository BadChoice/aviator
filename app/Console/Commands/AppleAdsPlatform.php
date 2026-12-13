<?php

namespace App\Console\Commands;

use App\Services\AppleAds\AppleAds;
use App\Services\AppleAds\AppleAdsException;
use Illuminate\Console\Command;
use JsonException;

class AppleAdsPlatform extends Command
{
    protected $signature = 'appleads:platform
        {operation : accounts:discover|campaigns:create|adgroups:list|adgroups:create|keywords:list|keywords:create|keywords:update|negative-keywords:create|reports:campaigns|reports:adgroups|reports:keywords|reports:search-terms}
        {--payload= : JSON object. Required for create/update; optional extra report filters.}
        {--campaign-id= : Campaign ID used for keyword and report queries}
        {--adgroup-id= : Ad group ID used to list/create keywords}
        {--keyword-id= : Keyword ID used to update a keyword}
        {--org= : Configured Apple Ads organization alias}
        {--start= : Report start date (YYYY-MM-DD)}
        {--end= : Report end date (YYYY-MM-DD)}
        {--confirm : Apply a write; otherwise print a dry run}
        {--json : Emit JSON only}';

    protected $description = 'Manage Apple Ads Platform API resources from an agent-safe CLI';

    public function handle(): int
    {
        try {
            [$method, $path, $payload, $write] = $this->request();
            if ($write && ! $this->option('confirm')) {
                return $this->respond(['dry_run' => true, 'method' => $method, 'path' => $path, 'payload' => $payload]);
            }
            $client = $this->argument('operation') === 'accounts:discover'
                ? AppleAds::makeUnscopedPlatform()
                : AppleAds::make($this->option('org'));
            $response = $client->platform($method, $path, $payload);

            return $this->respond(['dry_run' => false, 'data' => $response]);
        } catch (AppleAdsException|JsonException|\InvalidArgumentException $exception) {
            return $this->failure($exception->getMessage());
        }
    }

    /** @return array{string, string, array<string, mixed>, bool} */
    private function request(): array
    {
        $operation = (string) $this->argument('operation');
        $rawPayload = (string) ($this->option('payload') ?? '');
        if (str_starts_with($rawPayload, '@')) {
            $path = substr($rawPayload, 1);
            if (! is_readable($path)) {
                throw new \InvalidArgumentException("Payload file is not readable: {$path}");
            }
            $rawPayload = (string) file_get_contents($path);
        }
        $payload = $rawPayload === '' ? [] : json_decode($rawPayload, true, 512, JSON_THROW_ON_ERROR);
        if (! is_array($payload) || ($payload !== [] && array_is_list($payload))) {
            throw new \InvalidArgumentException('--payload must be a JSON object.');
        }

        return match ($operation) {
            'accounts:discover' => ['GET', 'acls', [], false],
            'campaigns:create' => ['POST', 'campaigns', $this->requiredPayload($payload), true],
            'adgroups:list' => ['POST', 'adgroups/query', $this->campaignQuery($payload), false],
            'adgroups:create' => ['POST', 'adgroups', $this->requiredPayload($payload), true],
            'keywords:create' => ['POST', 'keywords', $this->requiredPayload($payload), true],
            'keywords:update' => ['PUT', 'keywords/'.$this->requiredOption('keyword-id'), $this->requiredPayload($payload), true],
            'negative-keywords:create' => ['POST', 'negative-keywords', $this->requiredPayload($payload), true],
            'keywords:list' => ['POST', 'keywords/query', $this->keywordQuery($payload), false],
            'reports:campaigns' => ['POST', 'reports/apps/campaigns/query', $this->reportQuery($payload, $operation), false],
            'reports:adgroups' => ['POST', 'reports/apps/adgroups/query', $this->reportQuery($payload, $operation), false],
            'reports:keywords' => ['POST', 'reports/apps/keywords/query', $this->reportQuery($payload, $operation), false],
            'reports:search-terms' => ['POST', 'reports/apps/searchterms/query', $this->reportQuery($payload, $operation), false],
            default => throw new \InvalidArgumentException('Unsupported operation.'),
        };
    }

    private function keywordQuery(array $payload): array
    {
        $field = $this->option('adgroup-id') ? 'adGroupId' : 'campaignId';
        $value = $this->option('adgroup-id') ?: $this->requiredOption('campaign-id');
        $payload['filters'] = array_merge($payload['filters'] ?? [], [['field' => $field, 'operator' => 'EQUALS', 'value' => (int) $value]]);

        return $payload;
    }

    private function campaignQuery(array $payload): array
    {
        $payload['filters'] = array_merge($payload['filters'] ?? [], [[
            'field' => 'campaignId',
            'operator' => 'EQUALS',
            'value' => (int) $this->requiredOption('campaign-id'),
        ]]);

        return $payload;
    }

    private function reportQuery(array $payload, string $operation): array
    {
        $payload['timeRange'] ??= ['start' => $this->requiredOption('start'), 'end' => $this->requiredOption('end'), 'timeZone' => 'UTC', 'granularity' => 'DAILY'];
        if ($operation !== 'reports:campaigns' && $this->option('campaign-id')) {
            $payload['filters'] = array_merge($payload['filters'] ?? [], [['field' => 'campaignId', 'operator' => 'EQUALS', 'value' => (int) $this->option('campaign-id')]]);
        }

        return $payload;
    }

    private function requiredPayload(array $payload): array
    {
        if ($payload === []) {
            throw new \InvalidArgumentException('--payload is required.');
        }

        return $payload;
    }

    private function requiredOption(string $name): string
    {
        $value = $this->option($name);
        if (! filled($value)) {
            throw new \InvalidArgumentException("--{$name} is required.");
        }

        return (string) $value;
    }

    private function respond(array $data): int
    {
        $this->output->write(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);

        return self::SUCCESS;
    }

    private function failure(string $message): int
    {
        $this->output->write(json_encode(['error' => $message]).PHP_EOL);

        return self::FAILURE;
    }
}
