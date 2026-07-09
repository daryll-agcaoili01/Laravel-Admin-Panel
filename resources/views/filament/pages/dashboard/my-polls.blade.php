<x-filament::section heading="My Polls">

    @forelse($polls as $poll)

        <div class="flex justify-between items-center py-4 border-b last:border-none">

            <div class="flex items-center gap-4">

                <div
                    class="w-10 h-10 rounded-lg bg-primary-100 text-primary-600 font-bold flex items-center justify-center">

                    {{ $loop->iteration }}

                </div>

                <div>

                    <h3 class="font-semibold">
                        {{ $poll->title }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ ucfirst($poll->type) }}
                    </p>

                </div>

            </div>

            <div class="flex items-center gap-3">

                <x-filament::badge
                    :color="$poll->status == 'active' ? 'success' : 'danger'">

                    {{ ucfirst($poll->status) }}

                </x-filament::badge>
                     <p class="text-sm text-gray-500">
                        {{ $poll->ends_at - now() }}
                    </p>               

                <x-filament::button
                    size="sm"
                    color="gray">

                    View Results

                </x-filament::button>

            </div>

        </div>

    @empty

        <x-filament::empty-state
            heading="No Polls Found"
            description="Create your first poll."/>

    @endforelse

</x-filament::section>