<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\EnrollmentService;
use App\Services\PaymentService;
use DomainException;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show(Request $request, Course $course, EnrollmentService $enrollments)
    {
        abort_unless($course->isPubliclyVisible(), 404);

        if ($course->effectivePrice() <= 0) {
            return redirect()->route('courses.show', $course);
        }

        if ($enrollments->hasAccess($request->user(), $course)) {
            return redirect()->route('student.learn.resume', $course)->with('status', 'Tayari umejiunga na kozi hii.');
        }

        return view('payments.checkout', [
            'course' => $course->load('instructor', 'media'),
            'phone' => '0'.substr($request->user()->phone, 3),
        ]);
    }

    public function store(Request $request, Course $course, PaymentService $payments)
    {
        $data = $request->validate(
            ['phone' => ['required', 'string', 'max:20']],
            ['phone.required' => 'Weka namba ya simu itakayolipa.'],
        );

        try {
            $order = $payments->createOrder($request->user(), $course);
            $payments->startPayment($order, $data['phone']);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('payment.status', $order);
    }
}
