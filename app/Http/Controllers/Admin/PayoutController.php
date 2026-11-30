<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use App\Services\EarningService;
use DomainException;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'requested');

        return view('admin.payouts.index', [
            'payouts' => Payout::with('instructor')
                ->when(in_array($status, ['requested', 'paid', 'rejected'], true), fn ($q) => $q->where('status', $status))
                ->latest()->paginate(20)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function approve(Request $request, Payout $payout, EarningService $earnings)
    {
        $data = $request->validate(['reference' => ['nullable', 'string', 'max:100']]);

        try {
            $earnings->approve($payout, $request->user(), $data['reference'] ?? null);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'Imerekodiwa kuwa imelipwa. Hakikisha umemtumia mwalimu pesa nje ya mfumo.');
    }

    public function reject(Request $request, Payout $payout, EarningService $earnings)
    {
        $data = $request->validate(['note' => ['required', 'string', 'min:5', 'max:500']]);

        try {
            $earnings->reject($payout, $request->user(), $data['note']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'Ombi limekataliwa na salio limerudishwa kwa mwalimu.');
    }
}