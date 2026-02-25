<?php

namespace App\Policies;

use App\Models\InKindAssistance;
use App\Models\User;

class InKindAssistancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('in_kind_assistance.view');
    }

    public function view(User $user, InKindAssistance $assistance): bool
    {
        return $user->can('in_kind_assistance.view');
    }

    public function create(User $user): bool
    {
        return $user->can('in_kind_assistance.create');
    }

    public function update(User $user, InKindAssistance $assistance): bool
    {
        return $user->can('in_kind_assistance.update');
    }

    public function delete(User $user, InKindAssistance $assistance): bool
    {
        return $user->can('in_kind_assistance.delete');
    }
}
