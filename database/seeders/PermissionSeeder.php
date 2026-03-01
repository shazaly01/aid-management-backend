<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إعادة تعيين ذاكرة الصلاحيات المؤقتة لضمان تطبيق التغييرات فوراً
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $guardName = 'api';

        // 2. قائمة شاملة بكافة الصلاحيات المطلوبة للنظام
        $permissions = [
            'dashboard.view',

            // إدارة المستخدمين
            'user.view', 'user.create', 'user.update', 'user.delete',
            'role.view', 'role.create', 'role.update', 'role.delete',

            'area.view', 'area.create', 'area.update', 'area.delete',

            'message.view', 'message.create', 'message.delete',

            // المستفيدون (صلاحيات كاملة)
            'beneficiary.view', 'beneficiary.create', 'beneficiary.update', 'beneficiary.delete',

            // المساعدات العينية
            'in_kind_assistance.view', 'in_kind_assistance.create', 'in_kind_assistance.update', 'in_kind_assistance.delete',

            // المساعدات المالية
            'financial_assistance.view', 'financial_assistance.create', 'financial_assistance.update', 'financial_assistance.delete',

            // الخزائن والعمليات المالية (حساسة جداً)
            'treasury.view', 'treasury.create', 'treasury.update', 'treasury.delete',
            'treasury_transaction.view', 'treasury_transaction.create', 'treasury_transaction.update', 'treasury_transaction.delete',

            // النسخ الاحتياطي والإعدادات
            'backup.view', 'backup.create', 'backup.delete', 'backup.download',
            'setting.view', 'setting.update',
        ];

        // إنشاء الصلاحيات في قاعدة البيانات
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => $guardName]);
        }

        // --- 3. إنشاء الأدوار وتوزيع الصلاحيات بدقة ---

        // أ. دور Super Admin (يملك كل شيء عبر Gate::before فلا داعي لمنحه صلاحيات يدوياً)
        Role::create(['name' => 'Super Admin', 'guard_name' => $guardName]);

        // ب. دور Admin (مدير النظام - يملك كل الصلاحيات المسجلة)
        $adminRole = Role::create(['name' => 'Admin', 'guard_name' => $guardName]);
        $adminRole->givePermissionTo(Permission::all());

        // ج. دور Data Entry (مدخل بيانات) - **هنا التعديل الجوهري**
        $dataEntryRole = Role::create(['name' => 'Data Entry', 'guard_name' => $guardName]);

        // نحدد له فقط ما يحتاجه لإدخال البيانات، ونحرمه من الخزائن والتقارير المالية
        $dataEntryRole->givePermissionTo([
            'dashboard.view',
            'area.view',
            'beneficiary.view', 'beneficiary.create', 'beneficiary.update',
            'in_kind_assistance.view', 'in_kind_assistance.create',
            'financial_assistance.view', 'financial_assistance.create',
            'message.view', 'message.create',
        ]);

        // د. دور Auditor (المراجع) - يرى كل شيء ولا يغير شيئاً
        $auditorRole = Role::create(['name' => 'Auditor', 'guard_name' => $guardName]);

        // المراجع يحصل على أي صلاحية تحتوي على كلمة view فقط
        $viewPermissions = Permission::where('name', 'like', '%.view')->pluck('name');
        $auditorRole->givePermissionTo($viewPermissions);
    }
}
