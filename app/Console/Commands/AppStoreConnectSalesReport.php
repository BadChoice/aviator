<?php

namespace App\Console\Commands;

use App\Services\AppStore\AppStoreConnect;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Throwable;

class AppStoreConnectSalesReport extends Command
{
    protected $signature = 'appstoreconnect:sales:report
                            {--date= : UTC report date (YYYY-MM-DD); defaults to two days ago}
                            {--vendor= : App Store Connect vendor number; defaults to ASC_VENDOR_ID}
                            {--json : Emit machine-readable JSON only}';

    protected $description = 'Fetch an unmodified daily Sales and Trends report from App Store Connect';

    public function handle(): int
    {
        try {
            $date = $this->option('date') ? CarbonImmutable::parse($this->option('date'))->startOfDay() : now()->subDays(2)->startOfDay();
            $vendor = (string) ($this->option('vendor') ?: config('services.app_store_connect.vendor_id'));
            if ($vendor === '') {
                throw new \InvalidArgumentException('Set ASC_VENDOR_ID or pass --vendor.');
            }

            $rows = AppStoreConnect::make()->salesReports($vendor, $date);
            $this->output->write(json_encode([
                'report_date' => $date->toDateString(),
                'vendor' => $vendor,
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
