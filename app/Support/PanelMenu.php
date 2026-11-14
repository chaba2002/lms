<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

class PanelMenu
{
    /** Menu ya mtumiaji: vipengele vyenye route isiyopo bado au permission asiyoiona havionyeshwi. */
    public static function for(User $user): array
    {
        $items = match (true) {
            $user->isAdmin() => self::admin(),
            $user->hasRole('instructor') => self::instructor(),
            default => self::student(),
        };

        return array_values(array_filter($items, function ($i) use ($user) {
            return Route::has($i['route'])
                && (! isset($i['can']) || $user->can($i['can']));
        }));
    }

    private static function student(): array
    {
        return [
            ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'student.dashboard', 'active' => 'student.dashboard'],
            ['label' => 'Kozi zangu', 'icon' => 'books', 'route' => 'student.courses.index', 'active' => 'student.courses.*'],
            ['label' => 'Malipo yangu', 'icon' => 'receipt', 'route' => 'student.orders.index', 'active' => 'student.orders.*'],
            ['label' => 'Wasifu', 'icon' => 'user-circle', 'route' => 'student.profile.edit', 'active' => 'student.profile.*'],
        ];
    }

    private static function admin(): array
    {
        return [
            ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ['label' => 'Kozi', 'icon' => 'books', 'route' => 'admin.courses.index', 'active' => 'admin.courses.*', 'can' => 'view courses'],
            ['label' => 'Makundi', 'icon' => 'category', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'can' => 'view courses'],
            ['label' => 'Wanafunzi', 'icon' => 'users', 'route' => 'admin.students.index', 'active' => 'admin.students.*', 'can' => 'view students'],
            ['label' => 'Walimu', 'icon' => 'chalkboard', 'route' => 'admin.instructors.index', 'active' => 'admin.instructors.*', 'can' => 'manage instructors'],
            ['label' => 'Malipo', 'icon' => 'cash', 'route' => 'admin.payments.index', 'active' => 'admin.payments.*', 'can' => 'view payments'],
            ['label' => 'Ripoti', 'icon' => 'chart-bar', 'route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'can' => 'view reports'],
            ['label' => 'Ujumbe', 'icon' => 'mail', 'route' => 'admin.messages.index', 'active' => 'admin.messages.*', 'can' => 'manage messages'],
            ['label' => 'Mipangilio', 'icon' => 'settings', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'can' => 'manage settings'],
        ];
    }

    private static function instructor(): array
    {
        return [
            ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'instructor.dashboard', 'active' => 'instructor.dashboard'],
            ['label' => 'Kozi zangu', 'icon' => 'books', 'route' => 'instructor.courses.index', 'active' => 'instructor.courses.*', 'can' => 'view courses'],
        ];
    }
}