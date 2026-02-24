<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;
use App\Traits\AuthorizesProjectAccess;

class ProjectPolicy
{
    use AuthorizesProjectAccess;

    public function view(User $user, Project $project): bool
    {
        return $this->isProjectOwner($user, $project) ||
            $project->members()->where('users.id', $user->id)->exists();
    }

    public function update(User $user, Project $project): bool
    {
        return $this->isProjectOwner($user, $project);
    }

    public function delete(User $user, Project $project): bool
    {
        return $this->isProjectOwner($user, $project);
    }

    public function assign(User $user, Project $project): bool
    {
        return $this->isProjectOwner($user, $project);;
    }
}
