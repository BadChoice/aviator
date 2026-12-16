<div class="mx-auto w-full max-w-5xl px-4 py-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold">Steam reviews</h1>
            @if(data_get($data, 'query_summary.total_reviews') !== null)
                <p class="text-sm text-zinc-500">{{ data_get($data, 'query_summary.total_positive', 0) }} positive · {{ data_get($data, 'query_summary.total_negative', 0) }} negative</p>
            @endif
        </div>

        <flux:select wire:model.live="language" class="w-40">
            <flux:select.option value="all">All languages</flux:select.option>
            <flux:select.option value="english">English</flux:select.option>
            <flux:select.option value="spanish">Spanish</flux:select.option>
            <flux:select.option value="catalan">Catalan</flux:select.option>
        </flux:select>
    </div>

    @if($error)
        <div class="rounded-lg border border-amber-300 bg-amber-50 p-4 text-amber-900 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-100">{{ $error }}</div>
    @else
        <div class="space-y-4" wire:loading.class="opacity-50">
            @forelse(data_get($data, 'reviews', []) as $review)
                <article class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="mb-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
                        <span class="font-semibold {{ data_get($review, 'voted_up') ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ data_get($review, 'voted_up') ? '👍 Recommended' : '👎 Not recommended' }}
                        </span>
                        <span class="text-zinc-500">{{ strtoupper((string) data_get($review, 'language')) }}</span>
                        @if($date = $this->formatDate(data_get($review, 'timestamp_created')))
                            <span class="text-zinc-500">{{ $date }}</span>
                        @endif
                        @if($minutes = data_get($review, 'author.playtime_at_review'))
                            <span class="text-zinc-500">{{ number_format($minutes / 60, 1) }} h played</span>
                        @endif
                    </div>

                    <p class="whitespace-pre-line text-sm leading-6">{{ data_get($review, 'review') }}</p>

                    <div class="mt-4 flex flex-wrap gap-3 text-xs text-zinc-500">
                        <span>Helpful: {{ data_get($review, 'votes_up', 0) }}</span>
                        @if(data_get($review, 'steam_purchase'))<span>Steam purchase</span>@endif
                        @if(data_get($review, 'received_for_free'))<span>Received for free</span>@endif
                        @if(data_get($review, 'refunded'))<span>Refunded</span>@endif
                    </div>

                    @if(data_get($review, 'developer_response'))
                        <div class="mt-4 rounded-lg bg-zinc-100 p-3 text-sm dark:bg-zinc-800">
                            <p class="mb-1 font-medium">Developer response</p>
                            <p class="whitespace-pre-line">{{ data_get($review, 'developer_response') }}</p>
                        </div>
                    @endif
                </article>
            @empty
                <p class="rounded-lg border border-zinc-200 p-4 text-sm text-zinc-500 dark:border-zinc-700">No reviews found.</p>
            @endforelse
        </div>
    @endif
</div>
