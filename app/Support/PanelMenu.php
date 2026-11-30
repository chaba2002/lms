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
            ['label' => 'Gundua kozi', 'icon' => 'search', 'route' => 'student.catalog.index', 'active' => 'student.catalog.*'],
            ['label' => 'Kozi zangu', 'icon' => 'books', 'route' => 'student.courses.index', 'active' => 'student.courses.*'],
            ['label' => 'Malipo yangu', 'icon' => 'receipt', 'route' => 'student.orders.index', 'active' => 'student.orders.*'],
            ['label' => 'Vyeti vyangu', 'icon' => 'certificate', 'route' => 'student.certificates.index', 'active' => 'student.certificates.*'],
            ['label' => 'Affiliate', 'icon' => 'share', 'route' => 'student.affiliate.index', 'active' => 'student.affiliate.*'],
            ['label' => 'Wasifu', 'icon' => 'user-circle', 'route' => 'student.profile.edit', 'active' => 'student.profile.*'],

        ];
    }

    private static function admin(): array
    {
        return [
            ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ['label' => 'Kozi', 'icon' => 'books', 'route' => 'admin.courses.index', 'active' => 'admin.courses.*', 'can' => 'view courses'],
            ['label' => 'Makundi', 'icon' => 'category', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'can' => 'manage categories'],
            ['label' => 'Wanafunzi', 'icon' => 'users', 'route' => 'admin.students.index', 'active' => 'admin.students.*', 'can' => 'view students'],
            ['label' => 'Walimu', 'icon' => 'chalkboard', 'route' => 'admin.instructors.index', 'active' => 'admin.instructors.*', 'can' => 'manage instructors'],
            ['label' => 'Malipo', 'icon' => 'cash', 'route' => 'admin.payments.index', 'active' => 'admin.payments.*', 'can' => 'view payments'],
            ['label' => 'Ripoti', 'icon' => 'chart-bar', 'route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'can' => 'view reports'],
            ['label' => 'Ujumbe', 'icon' => 'mail', 'route' => 'admin.messages.index', 'active' => 'admin.messages.*', 'can' => 'manage messages'],
            ['label' => 'Oda', 'icon' => 'shopping-cart', 'route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'can' => 'view payments'],
            ['label' => 'Malipo ya walimu', 'icon' => 'coin', 'route' => 'admin.payouts.index', 'active' => 'admin.payouts.*', 'can' => 'manage payouts'],
            ['label' => 'Uandikishaji', 'icon' => 'user-check', 'route' => 'admin.enrollments.index', 'active' => 'admin.enrollments.*', 'can' => 'manage enrollments'],
            ['label' => 'Vyeti', 'icon' => 'certificate', 'route' => 'admin.certificates.index', 'active' => 'admin.certificates.*', 'can' => 'issue certificates'],
            ['label' => 'Maoni', 'icon' => 'star', 'route' => 'admin.reviews.index', 'active' => 'admin.reviews.*', 'can' => 'moderate reviews'],
            ['label' => 'Mipangilio', 'icon' => 'settings', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'can' => 'manage settings'],
        ];
    }

    private static function instructor(): array
    {
        return [
            ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'instructor.dashboard', 'active' => 'instructor.dashboard'],
            ['label' => 'Kozi zangu', 'icon' => 'books', 'route' => 'instructor.courses.index', 'active' => 'instructor.courses.*', 'can' => 'view courses'],
            ['label' => 'Mapato', 'icon' => 'cash', 'route' => 'instructor.earnings.index', 'active' => 'instructor.earnings.*'],
        ];
    }
}
