<?php

namespace App\Console\Commands;

use App\Services\Steamworks\SteamworksReviews as SteamworksReviewsService;
use Illuminate\Console\Command;
use Throwable;

class SteamworksReviews extends Command
{
    protected $signature = 'steamworks:reviews
                            {--app-id= : Steam App ID; defaults to STEAMWORKS_APP_ID}
                            {--language=all : Steam API language code, or all}
                            {--limit=100 : Number of recent reviews to retrieve (1-100)}
                            {--json : Emit machine-readable JSON only}';

    protected $description = 'Fetch recent Steam user reviews with recommendation, text, and metadata';

    public function handle(): int
    {
        try {
            $appId = $this->option('app-id') ?: config('services.steamworks.app_id');
            if (! filter_var($appId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
                throw new \InvalidArgumentException('Set STEAMWORKS_APP_ID or pass a positive --app-id.');
            }

            $limit = filter_var($this->option('limit'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
            if ($limit === false) {
                throw new \InvalidArgumentException('--limit must be an integer between 1 and 100.');
            }

            $data = SteamworksReviewsService::make()->recent((int) $appId, (string) $this->option('language'), $limit);

            $this->output->write(json_encode([
                'app_id' => (int) $appId,
                'data' => $data,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR).PHP_EOL);

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->output->write(json_encode(['error' => $exception->getMessage()]).PHP_EOL);

            return self::FAILURE;
        }
    }
}
