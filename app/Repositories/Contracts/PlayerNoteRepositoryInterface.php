<?php

namespace App\Repositories\Contracts;

use App\Models\Player;
use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface PlayerNoteRepositoryInterface
{
    /**
     * All notes about the given player, newest first, with their author loaded.
     *
     * @return Collection<int, PlayerNote>
     */
    public function getForPlayer(Player $player): Collection;

    /**
     * Persist a new note about a player, written by the given author.
     */
    public function createForPlayer(Player $player, User $author, string $note): PlayerNote;
}
