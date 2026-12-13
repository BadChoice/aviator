<?php

namespace App\Console\Commands;

use App\Services\AppleAds\AppleAds;
use App\Services\AppleAds\AppleAdsException;
use Illuminate\Console\Command;

class ListAppleAdsCampaigns extends Command
{
    protected $signature = 'appleads:campaigns:list
                            {--limit=50 : Number of campaigns to return (1-1000)}
                            {--offset=0 : Offset into the campaigns list}
                            {--org= : Configured Apple Ads organization alias}
                            {--json : Emit machine-readable JSON only}';

    protected $description = 'List Apple Ads campaigns for the configured organization';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $offset = (int) $this->option('offset');

        if ($limit < 1 || $limit > 1000 || $offset < 0) {
            return $this->outputFailure('limit must be between 1 and 1000, and offset must be zero or greater.');
        }

        try {
            $response = AppleAds::make($this->option('org'))->getCampaigns(compact('limit', 'offset'));
        } catch (AppleAdsException $exception) {
            return $this->outputFailure($exception->getMessage());
        }

        if ($this->option('json')) {
            $this->output->write(json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);

            return self::SUCCESS;
        }

        $campaigns = $response['data'] ?? [];
        $this->table(['ID', 'Name', 'Status', 'Daily budget', 'Countries'], collect($campaigns)->map(fn (array $campaign) => [
            $campaign['id'] ?? '',
            $campaign['name'] ?? '',
            $campaign['status'] ?? '',
            data_get($campaign, 'dailyBudgetAmount.amount', ''),
            implode(', ', $campaign['countriesOrRegions'] ?? []),
        ])->all());

        return self::SUCCESS;
    }

    private function outputFailure(string $message): int
    {
        if ($this->option('json')) {
            $this->output->write(json_encode(['error' => $message]).PHP_EOL);
        } else {
            $this->error($message);
        }

        return self::FAILURE;
    }
}
