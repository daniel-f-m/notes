<?php

namespace App\Repositories;

use App\Models\Player;
use App\Models\PlayerNote;
use App\Models\User;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentPlayerNoteRepository implements PlayerNoteRepositoryInterface
{
    public function getForPlayer(Player $player): Collection
    {
        return $player->notes()
            ->with('author')
            ->latest()
            ->latest('id')
            ->get();
    }

    public function createForPlayer(Player $player, User $author, string $note): PlayerNote
    {
        return $player->notes()->create([
            'author_id' => $author->id,
            'note' => $note,
        ]);
    }
}
