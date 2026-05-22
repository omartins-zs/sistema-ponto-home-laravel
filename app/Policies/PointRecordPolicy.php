<?php

namespace App\Policies;

use App\Models\User;

class PointRecordPolicy
{
    public function create(User $user): bool
    {
        return $user->can('ponto.marcar');
    }

    public function viewTeam(User $user): bool
    {
        return $user->can('ponto.equipe');
    }
}
