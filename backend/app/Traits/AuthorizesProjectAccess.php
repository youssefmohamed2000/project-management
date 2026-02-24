<?php

namespace App\Traits;

use App\Models\{User, Project, Board, Ticket};

trait AuthorizesProjectAccess
{
    public function isProjectOwner(User $user, Project $project): bool
    {
        return $project->user_id === $user->id;
    }

    public function canModifyBoard(User $user, Board $board): bool
    {
        $project = $board->project()->first();

        if (!$project) return false;

        $isOwner = $this->isProjectOwner($user, $project);
        $isMember = $project->members()->where('users.id', $user->id)->exists();

        return $isOwner || $isMember;
    }

    public function canModifyTicket(User $user, Ticket $ticket): bool
    {
        return $user->id === $ticket->creator_id;
    }

    public function canAccessTicketProject(User $user, Ticket $ticket): bool
    {
        $project = $ticket?->board?->project;

        if (!$project) return false;

        return $project->user_id === $user->id ||
            $project->members()->where('users.id', $user->id)->exists();
    }
}
