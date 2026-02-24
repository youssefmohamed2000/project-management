<?php

namespace App\Listeners;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Events\UsersAssignedToTicket;
use App\Mail\TicketAssigned;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTicketAssignmentEmail
{
    public function handle(UsersAssignedToTicket $event): void
    {
        $users = User::whereIn('id', $event->users)->get();

        $users->flatMap(
            fn(User $user) => Mail::to($user->email)->queue(new TicketAssigned($event->ticket, $user))
        );
    }
}
