<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AffiliateCommission;
use App\Models\Course;
use App\Services\AffiliateService;
use DomainException;
use Illuminate\Http\Request;

class AffiliateController extends Controller
{
    public function index(Request $request, AffiliateService $affiliate)
    {
        $user = $request->user();
        $code = $user->affiliate_code;

        return view('student.affiliate.index', [
            'code' => $code,
            'default' => (float) config('lms.affiliate.default_percent', 10),
            'min' => (int) config('lms.affiliate.min_payout', 10000),
            'holdDays' => (int) config('lms.affiliate.hold_days', 7),
            'courses' => $code ? Course::published()->orderBy('title')->get() : collect(),
            'available' => $code ? $affiliate->available($user) : 0,
            'onHold' => $code ? $affiliate->onHold($user) : 0,
            'requested' => $code ? $affiliate->sum($user, 'requested') : 0,
            'paid' => $code ? $affiliate->sum($user, 'paid') : 0,
            'commissions' => $code
                ? AffiliateCommission::with(['order.user', 'course'])->where('affiliate_id', $user->id)->latest()->paginate(15)
                : null,
        ]);
    }

    public function join(Request $request, AffiliateService $affiliate)
    {
        $affiliate->join($request->user());

        return redirect()->route('student.affiliate.index')->with('status', 'Karibu kwenye mpango wa affiliate!');
    }

    public function requestPayout(Request $request, AffiliateService $affiliate)
    {
        $data = $request->validate(['phone' => ['required', 'string', 'max:20']]);

        try {
            $affiliate->requestPayout($request->user(), $data['phone']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'Ombi lako limetumwa. Admin atalikagua na kukulipa.');
    }
}