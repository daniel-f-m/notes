<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Idempotent: the Docker entrypoint runs it on every container boot.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $agent = User::where('email', 'agent@example.com')->first()
            ?? User::factory()->create([
                'name' => 'Agente de Soporte',
                'email' => 'agent@example.com',
            ]);
        $agent->assignRole('support-agent');

        if (User::where('email', 'viewer@example.com')->doesntExist()) {
            User::factory()->create([
                'name' => 'Usuario Solo Lectura',
                'email' => 'viewer@example.com',
            ]);
        }

        if (Player::doesntExist()) {
            Player::factory()
                ->count(5)
                ->create()
                ->each(function (Player $player) use ($agent): void {
                    PlayerNote::factory()
                        ->count(random_int(0, 3))
                        ->for($player)
                        ->create(['author_id' => $agent->id]);
                });
        }
    }
}
