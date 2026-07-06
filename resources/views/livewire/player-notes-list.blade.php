<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold">Historial de notas</h2>
    </div>

    @if ($notes->isEmpty())
        <p class="px-6 py-8 text-center text-gray-500">
            Este jugador todavía no tiene notas registradas.
        </p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left text-gray-600 uppercase text-xs tracking-wide">
                        <th class="px-6 py-3 whitespace-nowrap">Fecha</th>
                        <th class="px-6 py-3 whitespace-nowrap">Autor</th>
                        <th class="px-6 py-3 w-full">Nota</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($notes as $note)
                        <tr wire:key="note-{{ $note->id }}" class="align-top">
                            <td class="px-6 py-3 whitespace-nowrap text-gray-500">
                                {{ $note->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap font-medium">
                                {{ $note->author->name }}
                            </td>
                            <td class="px-6 py-3 text-gray-700 break-words">
                                {{ $note->note }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
