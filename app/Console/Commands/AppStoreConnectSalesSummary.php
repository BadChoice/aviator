<?php

namespace App\Console\Commands;

use App\Models\Sale;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;

class AppStoreConnectSalesSummary extends Command
{
    protected $signature = 'appstoreconnect:sales:summary
                            {--from= : First report date (YYYY-MM-DD); defaults to 30 days ago}
                            {--to= : Last report date (YYYY-MM-DD); defaults to today}
                            {--app-id= : Filter by App Store Apple ID}
                            {--country= : ISO country code}
                            {--product-type= : App Store product type identifier, e.g. 1F}
                            {--group-by=country : country|day|app|product-type}
                            {--json : Emit machine-readable JSON only}';

    protected $description = 'Summarize locally synced App Store units and developer proceeds';

    public function handle(): int
    {
        try {
            $from = CarbonImmutable::parse($this->option('from') ?: now()->subDays(29))->toDateString();
            $to = CarbonImmutable::parse($this->option('to') ?: now())->toDateString();
            $groupBy = (string) $this->option('group-by');
            $groupColumns = match ($groupBy) {
                'country' => ['country_code'],
                'day' => ['begin_date'],
                'app' => ['apple_identifier', 'title'],
                'product-type' => ['product_type_identifier'],
                default => throw new \InvalidArgumentException('group-by must be country, day, app, or product-type.'),
            };

            $query = Sale::query()->whereBetween('begin_date', [$from, $to]);
            foreach (['app-id' => 'apple_identifier', 'country' => 'country_code', 'product-type' => 'product_type_identifier'] as $option => $column) {
                if (filled($value = $this->option($option))) {
                    $query->where($column, $option === 'country' ? strtoupper((string) $value) : $value);
                }
            }

            $rows = $query->select(array_merge($groupColumns, ['currency_of_proceeds']))
                ->selectRaw('SUM(units) as units')
                ->selectRaw('SUM(developer_proceeds) as developer_proceeds')
                ->groupBy(array_merge($groupColumns, ['currency_of_proceeds']))
                ->orderByDesc('developer_proceeds')
                ->get()
                ->map(fn (Sale $sale) => array_merge($sale->only(array_merge($groupColumns, ['currency_of_proceeds'])), [
                    'units' => (int) $sale->units,
                    'developer_proceeds' => (float) $sale->developer_proceeds,
                ]));

            $this->output->write(json_encode([
                'from' => $from,
                'to' => $to,
                'group_by' => $groupBy,
                'data' => $rows,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            $this->output->write(json_encode(['error' => $exception->getMessage()]).PHP_EOL);

            return self::FAILURE;
        }
    }
}
