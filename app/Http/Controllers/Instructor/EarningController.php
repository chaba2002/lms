<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\InstructorEarning;
use App\Models\Payout;
use App\Services\EarningService;
use DomainException;
use Illuminate\Http\Request;

class EarningController extends Controller
{
    public function index(Request $request, EarningService $earnings)
    {
        $user = $request->user();

        return view('instructor.earnings', [
            'sales' => InstructorEarning::with(['order.user', 'course'])
                ->where('instructor_id', $user->id)->latest()->paginate(20),
            'balance' => $earnings->sum($user, 'available'),
            'requested' => $earnings->sum($user, 'requested'),
            'paid' => $earnings->sum($user, 'paid'),
            'min' => (int) config('lms.instructor.min_payout', 10000),
            'payouts' => Payout::where('instructor_id', $user->id)->latest()->limit(10)->get(),
        ]);
    }

    public function requestPayout(Request $request, EarningService $earnings)
    {
        $data = $request->validate(['phone' => ['required', 'string', 'max:20']]);

        try {
            $earnings->requestPayout($request->user(), $data['phone']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'Ombi lako limetumwa. Admin atalikagua na kukulipa.');
    }
}