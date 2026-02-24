<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Board;
use App\Models\Project;
use App\Traits\AuthorizesProjectAccess;

class BoardPolicy
{
    use AuthorizesProjectAccess;

    public function create(User $user, Project $project): bool
    {
        return $user->id === $project->user_id ||
            $project->members()->where('users.id', $user->id)->exists();
    }

    public function update(User $user, Board $board): bool
    {
        return $this->canModifyBoard($user, $board);
    }

    public function delete(User $user, Board $board): bool
    {
        return $this->canModifyBoard($user, $board);
    }
}
