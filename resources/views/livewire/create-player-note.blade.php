<div class="bg-white rounded-lg shadow px-6 py-4 mb-6">
    <h2 class="text-lg font-semibold mb-3">Agregar nota</h2>

    @if (session('note-created'))
        <p class="mb-3 rounded bg-green-50 border border-green-200 text-green-700 px-4 py-2 text-sm">
            {{ session('note-created') }}
        </p>
    @endif

    <form wire:submit="save" class="space-y-3">
        <div>
            <label for="note" class="sr-only">Nota</label>
            <textarea
                id="note"
                wire:model="note"
                rows="3"
                maxlength="{{ \App\Models\PlayerNote::MAX_LENGTH }}"
                placeholder="Escribí una observación interna sobre este jugador…"
                class="w-full rounded-md border-gray-300 border p-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            ></textarea>

            @error('note')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <span class="text-xs text-gray-400">
                Máximo {{ \App\Models\PlayerNote::MAX_LENGTH }} caracteres.
            </span>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="save">Agregar nota</span>
                <span wire:loading wire:target="save">Guardando…</span>
            </button>
        </div>
    </form>
</div>
