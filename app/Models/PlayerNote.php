<?php

namespace App\Models;

use Database\Factories\PlayerNoteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['player_id', 'author_id', 'note'])]
class PlayerNote extends Model
{
    /** @use HasFactory<PlayerNoteFactory> */
    use HasFactory;

    /**
     * Maximum note length, mirrored by the database column size.
     */
    public const int MAX_LENGTH = 500;

    /**
     * The player this note is about.
     *
     * @return BelongsTo<Player, $this>
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    /**
     * The support agent who wrote the note.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
