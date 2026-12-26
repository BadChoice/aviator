<?php

namespace App\Console\Commands;

use App\Jobs\SyncAppStoreSales;
use App\Jobs\UpdateSalesNormalizedProceeds;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;

class SalesSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales:sync {--date=} {--sync : Run the sales sync immediately instead of dispatching it to the queue}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync App Store Connect daily sales report into the local database';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dateOption = $this->option('date');
        $date = $dateOption
            ? Carbon::parse($dateOption)
            : now('America/Los_Angeles')->subDays(2)->startOfDay();

        $syncSales = new SyncAppStoreSales($date);
        $normalizeProceeds = new UpdateSalesNormalizedProceeds($date, onlyMissing: false);

        if ($this->option('sync')) {
            app()->call([$syncSales, 'handle']);
            app()->call([$normalizeProceeds, 'handle']);

            $this->components->info('Sales sync completed'.($date ? ' for '.$date->toDateString() : ''));

            return self::SUCCESS;
        }

        Bus::chain([$syncSales, $normalizeProceeds])->dispatch();

        $this->components->info('Sales sync dispatched'.($date ? ' for '.$date->toDateString() : ''));

        return self::SUCCESS;
    }
}
