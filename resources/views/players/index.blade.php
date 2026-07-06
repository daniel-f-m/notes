<x-layouts.app title="Jugadores">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-lg font-semibold">Jugadores</h1>
        </div>

        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left text-gray-600 uppercase text-xs tracking-wide">
                    <th class="px-6 py-3">Nombre</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3 text-right">Notas</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($players as $player)
                    <tr>
                        <td class="px-6 py-3 font-medium">{{ $player->name }}</td>
                        <td class="px-6 py-3 text-gray-500">{{ $player->email }}</td>
                        <td class="px-6 py-3 text-right text-gray-500">{{ $player->notes_count }}</td>
                        <td class="px-6 py-3 text-right">
                            <a
                                href="{{ route('players.notes', $player) }}"
                                class="text-indigo-600 hover:text-indigo-500 font-medium"
                            >
                                Ver notas
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>
