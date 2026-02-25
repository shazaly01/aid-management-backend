<?php

namespace App\Policies;

use App\Models\FinancialAssistance;
use App\Models\User;

class FinancialAssistancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('financial_assistance.view');
    }

    public function view(User $user, FinancialAssistance $assistance): bool
    {
        return $user->can('financial_assistance.view');
    }

    public function create(User $user): bool
    {
        return $user->can('financial_assistance.create');
    }

    public function update(User $user, FinancialAssistance $assistance): bool
    {
        return $user->can('financial_assistance.update');
    }

    public function delete(User $user, FinancialAssistance $assistance): bool
    {
        return $user->can('financial_assistance.delete');
    }
}
