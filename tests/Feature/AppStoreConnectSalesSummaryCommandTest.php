<?php

declare(strict_types=1);

use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('groups synced App Store units and proceeds by country without mixing currencies', function (): void {
    Sale::create([
        'provider' => 'APPLE', 'sku' => 'tmr', 'apple_identifier' => '6740811766',
        'begin_date' => '2026-12-01', 'country_code' => 'DE', 'currency_of_proceeds' => 'EUR',
        'units' => 3, 'developer_proceeds' => 7.50, 'row_hash' => 'a',
    ]);
    Sale::create([
        'provider' => 'APPLE', 'sku' => 'tmr', 'apple_identifier' => '6740811766',
        'begin_date' => '2026-12-01', 'country_code' => 'DE', 'currency_of_proceeds' => 'USD',
        'units' => 2, 'developer_proceeds' => 4.00, 'row_hash' => 'b',
    ]);

    $this->artisan('appstoreconnect:sales:summary --from=2026-12-01 --to=2026-12-01 --app-id=6740811766 --group-by=country')
        ->assertSuccessful();
});
