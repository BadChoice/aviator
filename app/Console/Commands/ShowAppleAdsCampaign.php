<?php

namespace App\Console\Commands;

use App\Services\AppleAds\AppleAds;
use App\Services\AppleAds\AppleAdsException;
use Illuminate\Console\Command;

class ShowAppleAdsCampaign extends Command
{
    protected $signature = 'appleads:campaigns:show {campaignId : Apple campaign ID} {--org= : Configured Apple Ads organization alias} {--json : Emit machine-readable JSON only}';

    protected $description = 'Show all details for an Apple Ads campaign';

    public function handle(): int
    {
        try {
            $response = AppleAds::make($this->option('org'))->getCampaign((string) $this->argument('campaignId'));
        } catch (AppleAdsException $exception) {
            return $this->outputFailure($exception->getMessage());
        }

        if ($this->option('json')) {
            $this->output->write(json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);
        } else {
            $this->line(json_encode($response['data'] ?? $response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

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
