
<x-filament-widgets::widget>
    <x-filament::section heading="My Polls">

        @foreach($this->getPolls() as $poll)
        @php
    $color = match ($poll->status) {
        'active' => 'success',
        'closed' => 'danger',
        'draft' => 'gray',
        'archived' => 'warning',
        default => 'gray',
    };
@endphp

<div class="flex md:flex lg:flex items-center justify-between w-full">

    <div class="flex items-center gap-4 flex-1 min-w-0">

        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100">
            {{ $loop->iteration }}
        </div>

        <div class="min-w-0">
            <h3 class="font-semibold truncate">
                {{ $poll->title }}
            </h3>

            <p class="text-sm text-gray-500">
                {{ ucfirst($poll->type) }}
            </p>
        </div>

    </div>

    <div class="flex items-center gap-2 flex-nowrap whitespace-nowrap">

        <x-filament::badge :color="$color">
            {{ ucfirst($poll->status) }}
        </x-filament::badge>

        <span class="text-sm text-gray-500">
            Ends in {{ now()->diffForHumans($poll->ends_at, true) }}
        </span>

        <x-filament::button size="sm">
            View Results
        </x-filament::button>

    </div>

</div>

        @endforeach

    </x-filament::section>
</x-filament-widgets::widget>