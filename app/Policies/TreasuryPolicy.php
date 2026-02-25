<?php

namespace App\Policies;

use App\Models\Treasury;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TreasuryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        // تأكد أن مدخل البيانات لا يملك هذه الصلاحية في الـ Seeder
        return $user->hasPermissionTo('treasury.view');
    }

    public function view(User $user, Treasury $treasury): bool
    {
        return $user->hasPermissionTo('treasury.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('treasury.create');
    }

    public function update(User $user, Treasury $treasury): bool
    {
        return $user->hasPermissionTo('treasury.update');
    }

    public function delete(User $user, Treasury $treasury): bool
    {
        // حماية إضافية: منع الحذف إذا لم يكن المستخدم Super Admin أو Admin
        return $user->hasPermissionTo('treasury.delete');
    }
}
