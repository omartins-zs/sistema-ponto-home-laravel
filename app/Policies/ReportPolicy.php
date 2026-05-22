<?php

namespace App\Policies;

use App\Models\User;

class ReportPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('relatorio.proprio')
            || $user->can('relatorio.filtrar')
            || $user->can('relatorio.todos');
    }

    public function filter(User $user): bool
    {
        return $user->can('relatorio.filtrar') || $user->can('relatorio.todos');
    }
}
