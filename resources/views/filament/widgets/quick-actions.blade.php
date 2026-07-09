<x-filament-widgets::widget>
    <x-filament::section heading="Quick Actions">

        <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-4 bg-red-500">

            <x-filament::button
                tag="a"
                :href="\App\Filament\Resources\Polls\PollResource::getUrl('create')"
                icon="heroicon-o-plus">
                Create Poll
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="\App\Filament\Resources\Candidates\CandidateResource::getUrl('create')"
                color="success"
                icon="heroicon-o-user-plus">
                Add Candidate
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="\App\Filament\Resources\RespondentGroups\RespondentGroupResource::getUrl('index')"
                color="warning"
                icon="heroicon-o-users">
                Respondents
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="\App\Filament\Resources\Votes\VotesResource::getUrl('index')"
                color="gray"
                icon="heroicon-o-chart-bar">
                View Reports
            </x-filament::button>

        </div>

    </x-filament::section>
</x-filament-widgets::widget>