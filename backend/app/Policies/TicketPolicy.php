<?php

namespace App\Policies;

use App\Models\Board;
use App\Models\User;
use App\Models\Ticket;
use App\Traits\AuthorizesProjectAccess;

class TicketPolicy
{
    use AuthorizesProjectAccess;

    public function view(User $user, Ticket $ticket): bool
    {
        return $this->canAccessTicketProject($user, $ticket) ||
            $this->canModifyTicket($user, $ticket);
    }

    public function create(User $user, Board $board): bool
    {
        return $this->canModifyBoard($user, $board);
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $this->canModifyTicket($user, $ticket);
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $this->canModifyTicket($user, $ticket);
    }

    public function assign(User $user, Ticket $ticket): bool
    {
        return $ticket?->board?->project?->user_id === $user->id || $this->canModifyTicket($user, $ticket);;
    }
}
