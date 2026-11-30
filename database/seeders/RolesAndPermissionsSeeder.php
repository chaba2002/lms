<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view courses', 'create courses', 'edit courses', 'delete courses', 'publish courses',
            'view students', 'manage students',
            'manage instructors',
            'manage enrollments',
            'view payments', 'refund payments',
            'manage quizzes',
            'issue certificates',
            'view reports',
            'manage settings',
            'confirm payments',
            'moderate reviews',
            'manage payouts',
            'manage categories',
            'manage messages',
        ];

        foreach ($permissions as $p) {
            Permission::findOrCreate($p, 'web');
        }

        Role::findOrCreate('super-admin', 'web')->syncPermissions($permissions);

        Role::findOrCreate('admin', 'web')
            ->syncPermissions(array_diff($permissions, ['manage settings']));

        Role::findOrCreate('instructor', 'web')->syncPermissions([
            'view courses', 'create courses', 'edit courses',
            'manage quizzes', 'view students',
        ]);

        Role::findOrCreate('student', 'web'); // ufikiaji wake ni kwa enrollment (Policies), si permissions

        $cfg = config('lms.super_admin');

        if ($cfg['email'] && $cfg['password']) {
            $user = User::firstOrCreate(
                ['email' => strtolower($cfg['email'])],
                [
                    'name' => $cfg['name'],
                    'phone' => PhoneNumber::normalize($cfg['phone']),
                    'password' => $cfg['password'],
                ]
            );

            $user->forceFill(['phone_verified_at' => now()])->save();
            $user->syncRoles('super-admin');
        }
    }
}
