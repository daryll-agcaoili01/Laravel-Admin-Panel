<x-filament::section heading="Recent Votes">

    @foreach($recentVotes as $vote)

        <div class="py-3 border-b last:border-none">

            <div class="font-medium">

                {{ $vote->user->name }}

            </div>

            <div class="text-sm text-gray-500">

                {{ $vote->poll->title }}

            </div>

            <div class="text-xs text-gray-400">

                {{ $vote->created_at->diffForHumans() }}

            </div>

        </div>

    @endforeach

</x-filament::section>