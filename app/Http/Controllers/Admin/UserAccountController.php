<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountService;
use DomainException;
use Illuminate\Http\Request;

class UserAccountController extends Controller
{
    /** Wanafunzi na walimu tu. Admin/super-admin hawawezi kuguswa hapa (403). */
    private function authorizeTarget(Request $request, User $user): void
    {
        $ability = match (true) {
            $user->hasRole('student') => 'manage students',
            $user->hasRole('instructor') => 'manage instructors',
            default => null,
        };

        abort_if($ability === null || ! $request->user()->can($ability), 403);
    }

    public function block(Request $request, User $user, AccountService $accounts)
    {
        return $this->changeStatus($request, $user, $accounts, 'blocked', "Akaunti ya {$user->name} imezuiwa.");
    }

    public function unblock(Request $request, User $user, AccountService $accounts)
    {
        return $this->changeStatus($request, $user, $accounts, 'active', "Akaunti ya {$user->name} imefunguliwa.");
    }

    public function resetPassword(Request $request, User $user, AccountService $accounts)
    {
        $this->authorizeTarget($request, $user);

        $password = $accounts->resetPassword($user);

        return back()
            ->with('status', "Nenosiri la {$user->name} limewekwa upya.")
            ->with('temp_password', $password)
            ->with('temp_note', 'Mpe mtumiaji kwa njia salama (si hadharani). Halitaonyeshwa tena, na anashauriwa alibadilishe mara moja kwenye "Akaunti yangu".');
    }

    private function changeStatus(Request $request, User $user, AccountService $accounts, string $status, string $message)
    {
        $this->authorizeTarget($request, $user);

        try {
            $accounts->setStatus($request->user(), $user, $status);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', $message);
    }
}