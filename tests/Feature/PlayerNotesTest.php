<?php

namespace Tests\Feature;

use App\Livewire\CreatePlayerNote;
use App\Livewire\PlayerNotesList;
use App\Models\Player;
use App\Models\PlayerNote;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PlayerNotesTest extends TestCase
{
    use RefreshDatabase;

    private User $agent;

    private Player $player;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->agent = User::factory()->create();
        $this->agent->assignRole('support-agent');

        $this->player = Player::factory()->create();
    }

    public function test_an_authorized_user_can_create_a_note(): void
    {
        Livewire::actingAs($this->agent)
            ->test(CreatePlayerNote::class, ['player' => $this->player])
            ->set('note', 'El jugador solicitó autoexclusión temporal.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('note', '')
            ->assertDispatched('player-note-created');

        $this->assertDatabaseHas('player_notes', [
            'player_id' => $this->player->id,
            'author_id' => $this->agent->id,
            'note' => 'El jugador solicitó autoexclusión temporal.',
        ]);
    }

    public function test_the_note_field_is_required(): void
    {
        Livewire::actingAs($this->agent)
            ->test(CreatePlayerNote::class, ['player' => $this->player])
            ->set('note', '')
            ->call('save')
            ->assertHasErrors(['note' => 'required']);

        $this->assertDatabaseCount('player_notes', 0);
    }

    public function test_the_note_field_cannot_exceed_the_maximum_length(): void
    {
        Livewire::actingAs($this->agent)
            ->test(CreatePlayerNote::class, ['player' => $this->player])
            ->set('note', str_repeat('a', PlayerNote::MAX_LENGTH + 1))
            ->call('save')
            ->assertHasErrors(['note' => 'max']);

        $this->assertDatabaseCount('player_notes', 0);
    }

    public function test_a_user_without_the_permission_cannot_create_a_note(): void
    {
        $viewer = User::factory()->create();

        Livewire::actingAs($viewer)
            ->test(CreatePlayerNote::class, ['player' => $this->player])
            ->set('note', 'Intento sin permiso.')
            ->call('save')
            ->assertForbidden();

        $this->assertDatabaseCount('player_notes', 0);
    }

    public function test_the_notes_page_shows_date_author_and_content_of_each_note(): void
    {
        $note = PlayerNote::factory()
            ->for($this->player)
            ->create([
                'author_id' => $this->agent->id,
                'note' => 'Verificación de identidad completada.',
            ]);

        $this->actingAs($this->agent)
            ->get(route('players.notes', $this->player))
            ->assertOk()
            ->assertSeeLivewire(PlayerNotesList::class)
            ->assertSee('Verificación de identidad completada.')
            ->assertSee($this->agent->name)
            ->assertSee($note->created_at->format('d/m/Y H:i'));
    }

    public function test_the_note_form_is_hidden_from_users_without_the_permission(): void
    {
        $viewer = User::factory()->create();

        $this->actingAs($viewer)
            ->get(route('players.notes', $this->player))
            ->assertOk()
            ->assertSeeLivewire(PlayerNotesList::class)
            ->assertDontSeeLivewire(CreatePlayerNote::class);
    }

    public function test_the_list_refreshes_when_the_note_created_event_is_dispatched(): void
    {
        $list = Livewire::actingAs($this->agent)
            ->test(PlayerNotesList::class, ['player' => $this->player])
            ->assertDontSee('Nueva nota vía evento.');

        PlayerNote::factory()
            ->for($this->player)
            ->create([
                'author_id' => $this->agent->id,
                'note' => 'Nueva nota vía evento.',
            ]);

        $list->dispatch('player-note-created')
            ->assertSee('Nueva nota vía evento.');
    }

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('players.notes', $this->player))
            ->assertRedirect(route('login'));
    }
}
