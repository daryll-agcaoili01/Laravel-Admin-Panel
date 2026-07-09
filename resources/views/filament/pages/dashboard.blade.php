<x-filament-panels::page>

<div class="space-y-6">

    @include('filament.pages.dashboard.stats')

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

        <div class="xl:col-span-8">

            @include('filament.pages.dashboard.my-polls')

        </div>

        <div class="xl:col-span-4 space-y-6">

            @include('filament.pages.dashboard.recent-votes')

            @include('filament.pages.dashboard.quick-actions')

        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

        <div class="xl:col-span-8">

            @include('filament.pages.dashboard.charts')

        </div>

        <div class="xl:col-span-4">

            @include('filament.pages.dashboard.activity')

        </div>

    </div>

</div>

</x-filament-panels::page>