<?php

namespace App\Console\Commands;

use App\Mail\DailyStatsSummary;
use App\Models\Sale;
use App\Services\Steamworks\SteamworksFinancials;
use App\Services\Steamworks\SteamworksReviews as SteamworksReviewsService;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendDailyStatsReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stats:remind
                            {--date= : Report date in Pacific Time (YYYY-MM-DD); defaults to two days ago}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Email the daily App Store and Steam sales and Steam reviews summary';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $date = CarbonImmutable::parse($this->option('date') ?: now('America/Los_Angeles')->subDays(2))
            ->toDateString();
        $recipients = $this->recipients();

        if ($recipients === []) {
            $this->error('Set DAILY_STATS_RECIPIENTS to at least one email address.');

            return self::FAILURE;
        }

        $data = [
            'date' => $date,
            'appStoreSales' => $this->appStoreSales($date),
            'steamSales' => $this->steamSales($date),
            'steamReviews' => $this->steamReviews(),
        ];

        foreach ($recipients as $recipient) {
            Mail::to($recipient)->send(new DailyStatsSummary($data));
        }

        $this->info('Resum diari enviat a '.count($recipients).' destinataris.');

        return self::SUCCESS;
    }

    /** @return array<int, array{title:string,currency:string,units:int,proceeds:float}> */
    private function appStoreSales(string $date): array
    {
        $titleExpression = "COALESCE(NULLIF(title, ''), sku)";
        $currencyExpression = "COALESCE(currency_of_proceeds, '')";

        return Sale::query()
            ->whereDate('begin_date', $date)
            ->selectRaw("{$titleExpression} as title, {$currencyExpression} as currency")
            ->selectRaw('SUM(units) as units, SUM(developer_proceeds) as proceeds')
            ->groupByRaw("{$titleExpression}, {$currencyExpression}")
            ->orderByRaw($titleExpression)
            ->get()
            ->map(fn (Sale $sale) => [
                'title' => (string) $sale->title,
                'currency' => (string) $sale->currency,
                'units' => (int) $sale->units,
                'proceeds' => (float) $sale->proceeds,
            ])
            ->all();
    }

    /** @return array{rows:array<int, array{name:string,units:int}>,error:?string}|null */
    private function steamSales(string $date): ?array
    {
        if (blank(config('services.steamworks.financial_api_key'))) {
            return null;
        }

        try {
            $rows = collect(SteamworksFinancials::make()->detailedSales($date))
                ->groupBy(fn (array $row) => (string) ($row['app_name'] ?? $row['package_name'] ?? $row['packageid'] ?? $row['appid'] ?? 'Steam'))
                ->map(fn ($items, string $name) => [
                    'name' => $name,
                    'units' => (int) $items->sum(fn (array $row) => (int) ($row['net_units_sold'] ?? $row['units'] ?? 0)),
                ])
                ->values()
                ->all();

            return ['rows' => $rows, 'error' => null];
        } catch (Throwable $exception) {
            return ['rows' => [], 'error' => $exception->getMessage()];
        }
    }

    /** @return array{positive:int,negative:int,reviews:array<int, array{recommended:bool,text:string}> ,error:?string}|null */
    private function steamReviews(): ?array
    {
        $appId = config('services.steamworks.app_id');
        if (! filter_var($appId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            return null;
        }

        try {
            $response = SteamworksReviewsService::make()->recent((int) $appId, 'all', 5);
            $summary = $response['query_summary'] ?? [];

            return [
                'positive' => (int) ($summary['total_positive'] ?? 0),
                'negative' => (int) ($summary['total_negative'] ?? 0),
                'reviews' => collect($response['reviews'] ?? [])->take(5)->map(fn (array $review) => [
                    'recommended' => (bool) ($review['voted_up'] ?? false),
                    'text' => (string) ($review['review'] ?? ''),
                ])->all(),
                'error' => null,
            ];
        } catch (Throwable $exception) {
            return ['positive' => 0, 'negative' => 0, 'reviews' => [], 'error' => $exception->getMessage()];
        }
    }

    /** @return array<int, string> */
    private function recipients(): array
    {
        return collect(explode(',', (string) config('services.daily_stats.recipients', '')))
            ->map(fn (string $recipient) => trim($recipient))
            ->filter(fn (string $recipient) => filter_var($recipient, FILTER_VALIDATE_EMAIL) !== false)
            ->values()
            ->all();
    }
}
