<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Board;
use App\Models\Ticket;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CustomDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::factory(50)->create();

        $customUsers = $users->take(5);

        foreach ($customUsers as $user) {
            $project = Project::factory()->create([
                'user_id' => $user->id,
            ]);

            $members = $users->random(3);
            $project->members()->sync($members->pluck('id'));

            $boards = Board::factory(3)->create([
                'project_id' => $project->id,
            ]);

            foreach ($boards as $board) {
                $tickets = Ticket::factory(5)->create([
                    'board_id' => $board->id,
                    'creator_id' => $users->random(1)->first()->id,
                ]);

                foreach ($tickets as $ticket) {
                    $ticket->members()->sync($users->random(2)->pluck('id'));
                }
            }
        }
    }
}
