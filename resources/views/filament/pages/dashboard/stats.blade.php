<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

    <x-filament::section>
        <div class="flex justify-between items-center">

            <div>
                <p class="text-sm text-gray-500">Total Polls</p>
                <h2 class="text-3xl font-bold">{{ $stats['polls'] }}</h2>
            </div>

            <x-heroicon-o-clipboard-document-list class="text-sm h-[20px] text-primary-500"/>

        </div>
    </x-filament::section>

    <x-filament::section>
        <div class="flex justify-between items-center">

            <div>
                <p class="text-sm text-gray-500">Active Polls</p>
                <h2 class="text-3xl font-bold">{{ $stats['active'] }}</h2>
            </div>

            <x-heroicon-o-bolt class="w-5 h-5 text-success-500"/>

        </div>
    </x-filament::section>

    <x-filament::section>
        <div class="flex justify-between items-center">

            <div>
                <p class="text-sm text-gray-500">Respondents</p>
                <h2 class="text-3xl font-bold">{{ $stats['voters'] }}</h2>
            </div>

            <x-heroicon-o-users class="w-1 h-1 text-info-500"/>

        </div>
    </x-filament::section>

    <x-filament::section>
        <div class="flex justify-between items-center">

            <div>
                <p class="text-sm text-gray-500">Votes Cast</p>
                <h2 class="text-3xl font-bold">{{ $stats['votes'] }}</h2>
            </div>

            <x-heroicon-o-check-circle class="w-10 h-10 text-warning-500"/>

        </div>
    </x-filament::section>

    <x-filament::section>
        <div class="flex justify-between items-center">

            <div>
                <p class="text-sm text-gray-500">Turnout</p>
                <h2 class="text-3xl font-bold">
                    {{ $stats['voters'] ? round(($stats['votes']/$stats['voters'])*100,1) : 0 }}%
                </h2>
            </div>

            <x-heroicon-o-chart-bar class="w-10 h-10 text-danger-500"/>

        </div>
    </x-filament::section>

</div>