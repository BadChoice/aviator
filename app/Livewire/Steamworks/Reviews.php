<?php

namespace App\Livewire\Steamworks;

use App\Services\Steamworks\SteamworksReviews as SteamworksReviewsService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class Reviews extends Component
{
    public string $language = 'all';

    /** @var array<string, mixed> */
    public array $data = [];

    public ?string $error = null;

    public function mount(): void
    {
        $this->loadReviews();
    }

    public function updatedLanguage(): void
    {
        $this->loadReviews();
    }

    public function loadReviews(): void
    {
        $appId = config('services.steamworks.app_id');
        if (! filter_var($appId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $this->data = [];
            $this->error = 'Set STEAMWORKS_APP_ID to view Steam reviews.';

            return;
        }

        try {
            $this->data = Cache::remember(
                "steamworks-reviews:{$appId}:{$this->language}",
                now()->addMinutes(10),
                fn (): array => SteamworksReviewsService::make()->recent((int) $appId, $this->language),
            );
            $this->error = null;
        } catch (\Throwable $exception) {
            report($exception);
            $this->data = [];
            $this->error = 'Steam reviews could not be loaded. Please try again later.';
        }
    }

    public function formatDate(int|string|null $timestamp): ?string
    {
        return $timestamp ? CarbonImmutable::createFromTimestamp((int) $timestamp)->translatedFormat('d M Y') : null;
    }

    public function render()
    {
        return view('livewire.steamworks.reviews');
    }
}
