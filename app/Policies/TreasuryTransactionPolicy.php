<?php

namespace App\Policies;

use App\Models\TreasuryTransaction;
use App\Models\User;

class TreasuryTransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('treasury_transaction.view');
    }

    public function view(User $user, TreasuryTransaction $transaction): bool
    {
        return $user->can('treasury_transaction.view');
    }

    public function create(User $user): bool
    {
        return $user->can('treasury_transaction.create');
    }

    public function update(User $user, TreasuryTransaction $transaction): bool
    {
        return $user->can('treasury_transaction.update');
    }

    public function delete(User $user, TreasuryTransaction $transaction): bool
    {
        return $user->can('treasury_transaction.delete');
    }
}
