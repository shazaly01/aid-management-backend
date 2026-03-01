<?php

namespace App\Policies;

use App\Models\Area;
use App\Models\User;

class AreaPolicy
{
    /**
     * تحديد من يمكنه عرض قائمة المناطق.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('area.view');
    }

    /**
     * تحديد من يمكنه عرض تفاصيل منطقة معينة.
     */
    public function view(User $user, Area $area): bool
    {
        return $user->can('area.view');
    }

    /**
     * تحديد من يمكنه إنشاء منطقة جديدة.
     */
    public function create(User $user): bool
    {
        return $user->can('area.create');
    }

    /**
     * تحديد من يمكنه تحديث منطقة موجودة.
     */
    public function update(User $user, Area $area): bool
    {
        return $user->can('area.update');
    }

    /**
     * تحديد من يمكنه حذف منطقة.
     */
    public function delete(User $user, Area $area): bool
    {
        return $user->can('area.delete');
    }
}
