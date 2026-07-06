<x-layouts.app :title="'Notas de ' . $player->name">
    <div class="mb-6 flex items-end justify-between">
        <div>
            <a href="{{ route('players.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">
                ← Volver a jugadores
            </a>
            <h1 class="text-2xl font-semibold mt-1">{{ $player->name }}</h1>
            <p class="text-sm text-gray-500">{{ $player->email }}</p>
        </div>
    </div>

    @can('player-notes.create')
        <livewire:create-player-note :player="$player" />
    @endcan

    <livewire:player-notes-list :player="$player" />
</x-layouts.app>
