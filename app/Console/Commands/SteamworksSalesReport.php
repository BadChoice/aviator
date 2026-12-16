<?php

namespace App\Console\Commands;

use App\Services\Steamworks\SteamworksFinancials;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Throwable;

class SteamworksSalesReport extends Command
{
    protected $signature = 'steamworks:sales:report
                            {--date= : Pacific Time report date (YYYY-MM-DD); defaults to yesterday}
                            {--json : Emit machine-readable JSON only}';

    protected $description = 'Fetch an unmodified daily financial sales report from Steamworks';

    public function handle(): int
    {
        try {
            $date = CarbonImmutable::parse($this->option('date') ?: now('America/Los_Angeles')->subDay())->toDateString();

            if (blank(config('services.steamworks.financial_api_key'))) {
                throw new \InvalidArgumentException('Set STEAMWORKS_FINANCIAL_API_KEY.');
            }

            $rows = SteamworksFinancials::make()->detailedSales($date);

            $this->output->write(json_encode([
                'report_date' => $date,
                'timezone' => 'America/Los_Angeles',
                'row_count' => count($rows),
                'data' => $rows,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR).PHP_EOL);

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->output->write(json_encode(['error' => $exception->getMessage()]).PHP_EOL);

            return self::FAILURE;
        }
    }
}
