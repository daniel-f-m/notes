<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Contracts\View\View;

class PlayerNotesController extends Controller
{
    public function __invoke(Player $player): View
    {
        return view('players.notes', [
            'player' => $player,
        ]);
    }
}
