<?php

namespace App\Console\Commands;

use App\Services\AppleAds\AppleAds;
use App\Services\AppleAds\AppleAdsException;
use Illuminate\Console\Command;
use InvalidArgumentException;

class UpdateAppleAdsCampaign extends Command
{
    protected $signature = 'appleads:campaigns:update
                            {campaignId : Apple campaign ID}
                            {--name= : New campaign name}
                            {--daily-budget= : Daily budget amount, for example 25.50}
                            {--status= : ENABLED or PAUSED}
                            {--country=* : ISO 3166-1 alpha-2 country code; repeat for each country}
                            {--org= : Configured Apple Ads organization alias}
                            {--confirm : Apply the update. Without this option, only prints the proposed payload.}
                            {--json : Emit machine-readable JSON only}';

    protected $description = 'Safely update mutable Apple Ads campaign fields';

    public function handle(): int
    {
        try {
            $payload = $this->payload();
        } catch (InvalidArgumentException $exception) {
            return $this->outputFailure($exception->getMessage());
        }

        if ($payload === []) {
            return $this->outputFailure('Provide at least one mutable field: --name, --daily-budget, --status, or --country.');
        }

        if (! $this->option('confirm')) {
            return $this->respond([
                'dry_run' => true,
                'campaign_id' => (string) $this->argument('campaignId'),
                'payload' => $payload,
                'message' => 'No changes were made. Re-run with --confirm to apply this exact payload.',
            ]);
        }

        try {
            $response = AppleAds::make($this->option('org'))->updateCampaign((string) $this->argument('campaignId'), $payload);
        } catch (AppleAdsException $exception) {
            return $this->outputFailure($exception->getMessage());
        }

        return $this->respond(['dry_run' => false, 'data' => $response['data'] ?? $response]);
    }

    /** @return array<string, mixed> */
    private function payload(): array
    {
        $payload = [];

        if (filled($name = $this->option('name'))) {
            $payload['name'] = $name;
        }

        if (filled($budget = $this->option('daily-budget'))) {
            if (! is_numeric($budget) || (float) $budget <= 0) {
                throw new InvalidArgumentException('daily-budget must be a positive number.');
            }

            $payload['dailyBudgetAmount'] = ['amount' => (string) $budget];
        }

        if (filled($status = $this->option('status'))) {
            $status = strtoupper((string) $status);
            if (! in_array($status, ['ENABLED', 'PAUSED'], true)) {
                throw new InvalidArgumentException('status must be ENABLED or PAUSED.');
            }

            $payload['status'] = $status;
        }

        $countries = array_values(array_filter($this->option('country')));
        if ($countries !== []) {
            $countries = array_map(fn (string $country) => strtoupper($country), $countries);
            if (array_filter($countries, fn (string $country) => ! preg_match('/^[A-Z]{2}$/', $country))) {
                throw new InvalidArgumentException('Each country must be a two-letter ISO country code.');
            }
            $payload['countriesOrRegions'] = $countries;
        }

        return $payload;
    }

    private function respond(array $data): int
    {
        $this->option('json')
            ? $this->output->write(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL)
            : $this->line(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return self::SUCCESS;
    }

    private function outputFailure(string $message): int
    {
        $this->option('json')
            ? $this->output->write(json_encode(['error' => $message]).PHP_EOL)
            : $this->error($message);

        return self::FAILURE;
    }
}
