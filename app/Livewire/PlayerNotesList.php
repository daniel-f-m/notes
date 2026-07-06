<?php

namespace App\Livewire;

use App\Models\Player;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class PlayerNotesList extends Component
{
    public Player $player;

    protected PlayerNoteRepositoryInterface $playerNotes;

    public function boot(PlayerNoteRepositoryInterface $playerNotes): void
    {
        $this->playerNotes = $playerNotes;
    }

    #[On('player-note-created')]
    public function refreshNotes(): void
    {
        // Receiving the event is enough: it triggers a re-render, and
        // render() always pulls fresh notes from the repository.
    }

    public function render(): View
    {
        return view('livewire.player-notes-list', [
            'notes' => $this->playerNotes->getForPlayer($this->player),
        ]);
    }
}
