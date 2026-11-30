<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class OrderController extends Controller
{
    private function date(mixed $value): ?Carbon
    {
        if (! is_string($value)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value);
        } catch (\Throwable) {
            return null;
        }
    }

    public function index(Request $request)
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $from = $this->date($request->query('from'));
        $to = $this->date($request->query('to'));

        $query = Order::query()
            ->with('user')
            ->when(OrderStatus::tryFrom((string) $request->query('status')), fn ($qb, $s) => $qb->where('status', $s))
            ->when($q !== '', function ($qb) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $digits = ltrim(preg_replace('/\D+/', '', $q), '0');

                $qb->where(function ($w) use ($like, $digits) {
                    $w->where('reference', 'like', $like)
                        ->orWhere('course_title', 'like', $like)
                        ->orWhereHas('user', function ($u) use ($like, $digits) {
                            $u->where('name', 'like', $like);
                            if ($digits !== '') {
                                $u->orWhere('phone', 'like', '%'.$digits.'%');
                            }
                        });
                });
            })
            ->when($from, fn ($qb) => $qb->where('created_at', '>=', $from->startOfDay()))
            ->when($to, fn ($qb) => $qb->where('created_at', '<=', $to->copy()->endOfDay()));

        $paid = (clone $query)->where('status', OrderStatus::Paid);

        return view('admin.orders.index', [
            'orders' => $query->latest()->paginate(20)->withQueryString(),
            'totals' => [
                'revenue' => (int) $paid->sum('amount'),   // mapato yaliyothibitishwa tu (si yanayosubiri)
                'paid' => $paid->count(),
                'pending' => (clone $query)->where('status', OrderStatus::Pending)->count(),
            ],
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', [
            'order' => $order->load(['user', 'course', 'payments.actioner', 'enrollment']),
        ]);
    }
}
