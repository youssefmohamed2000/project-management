<?php

namespace App\Listeners;

use App\Models\User;
use App\Mail\ProjectAssigned;
use Illuminate\Support\Facades\Mail;
use App\Events\UsersAssignedToProject;

class SendProjectAssignmentEmail
{
    public function handle(UsersAssignedToProject $event): void
    {
        $users = User::whereIn('id', $event->users)->get();

        $users->flatMap(
            fn(User $user) => Mail::to($user->email)->queue(new ProjectAssigned($event->project, $user))
        );
    }
}
