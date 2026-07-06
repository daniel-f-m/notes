<?php

namespace App\Livewire;

use App\Models\Player;
use App\Models\PlayerNote;
use App\Models\User;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreatePlayerNote extends Component
{
    use AuthorizesRequests;

    public Player $player;

    public string $note = '';

    protected PlayerNoteRepositoryInterface $playerNotes;

    public function boot(PlayerNoteRepositoryInterface $playerNotes): void
    {
        $this->playerNotes = $playerNotes;
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'note' => ['required', 'string', 'max:'.PlayerNote::MAX_LENGTH],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'note.required' => 'La nota no puede estar vacía.',
            'note.max' => 'La nota no puede superar los :max caracteres.',
        ];
    }

    public function save(): void
    {
        $this->authorize('player-notes.create');

        $validated = $this->validate();

        /** @var User $author */
        $author = Auth::user();

        $this->playerNotes->createForPlayer($this->player, $author, $validated['note']);

        $this->reset('note');

        $this->dispatch('player-note-created');

        session()->flash('note-created', 'Nota agregada correctamente.');
    }

    public function render(): View
    {
        return view('livewire.create-player-note');
    }
}
