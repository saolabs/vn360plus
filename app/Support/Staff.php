<?php

namespace App\Support;

use Saola\Core\Routing\Permission as P;
use Saola\Permission\Models\Role;

/** Một chỗ khai báo: khu quản trị có những module nào, mỗi vai trò được làm gì. */
final class Staff
{
    public const ADMIN = 'Quản trị';

    public const EDITOR = 'Biên tập viên';

    /** module => thao tác khả dụng */
    public const MODULES = [
        'users' => [P::READ, P::CREATE, P::UPDATE, P::DELETE],
        'posts' => [P::READ, P::DELETE, P::RESTORE],
        'comments' => [P::READ, P::DELETE, P::RESTORE],
        'reports' => [P::READ, P::UPDATE],
        'community' => [P::READ, P::CREATE, P::UPDATE, P::DELETE, P::RESTORE],
        // Các màn sẵn có của gói admin.
        'settings' => [P::READ, P::UPDATE],
        'system' => [P::READ, P::UPDATE],
        'media' => [P::READ, P::CREATE, P::UPDATE, P::DELETE],
        'languages' => [P::READ, P::UPDATE],
    ];

    /** Tên ability mỗi màn hỏi => thao tác cần có trong module đó. */
    public static function abilities(string $module): array
    {
        return match ($module) {
            // Giữ tên ability theo UserPolicy.
            'users' => ['users.viewAny' => P::READ, 'users.view' => P::READ, 'users.create' => P::CREATE, 'users.update' => P::UPDATE, 'users.delete' => P::DELETE],
            'settings' => ['view-site-settings' => P::READ, 'update-site-settings' => P::UPDATE],
            'system' => ['view-system-settings' => P::READ, 'update-system-settings' => P::UPDATE],
            'media' => ['view-media' => P::READ, 'upload-media' => P::CREATE, 'update-media' => P::UPDATE, 'delete-media' => P::DELETE],
            'languages' => ['view-admin-languages' => P::READ, 'manage-admin-languages' => P::UPDATE, 'export-admin-languages' => P::UPDATE,
                'import-admin-languages' => P::UPDATE, 'publish-admin-languages' => P::UPDATE],
            default => collect(self::MODULES[$module])->mapWithKeys(fn (P $op) => ["admin.{$module}.".($op === P::READ ? 'view' : $op->value) => $op])->all(),
        };
    }

    /** Biên tập viên làm mọi việc nội dung, trừ quản lý người dùng. */
    private const EDITOR_MODULES = ['posts', 'comments', 'reports', 'community'];

    /** Tạo (hoặc cập nhật) hai vai trò cùng ô quyền của chúng. Chạy lại nhiều lần vẫn đúng. */
    public static function syncRoles(): void
    {
        \Illuminate\Support\Facades\Artisan::call('saola:permission:sync', ['--context' => 'admin']);

        foreach ([self::ADMIN => array_keys(self::MODULES), self::EDITOR => self::EDITOR_MODULES] as $name => $modules) {
            $role = Role::firstOrCreate(['name' => $name]);
            $role->grantPermissionTo('admin', [], P::ACCESS);
            foreach (self::MODULES as $module => $operations) {
                $role->syncPermissions('admin', [$module], ...(in_array($module, $modules, true) ? $operations : []));
            }
        }
    }
}
