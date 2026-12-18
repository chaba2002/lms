<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\PhoneVerificationController;
use App\Http\Controllers\Frontend;
use App\Http\Controllers\Student\WishlistController;
use App\Http\Controllers\Instructor;
use App\Http\Controllers\Panel;
use App\Http\Controllers\Payment;
use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PUBLIC / FRONTEND ROUTES
// ==========================================
Route::get('/', [Frontend\HomeController::class, 'index'])->name('home');

Route::get('/courses', [Frontend\CourseCatalogController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [Frontend\CourseCatalogController::class, 'show'])->name('courses.show');
Route::get('/courses/{course:slug}/start', [Frontend\CourseCatalogController::class, 'start'])->name('courses.start');
Route::post('/courses/{course:slug}/enroll', [Frontend\CourseCatalogController::class, 'enroll'])
    ->middleware(['auth', 'role:student', 'phone.verified', 'throttle:10,1'])
    ->name('courses.enroll');
Route::get('/courses/{course:slug}/preview/{lesson}', [Frontend\LessonPreviewController::class, 'show'])
    ->scopeBindings()
    ->name('courses.preview');

Route::middleware('throttle:30,1')->group(function () {
    Route::get('/verify', [Frontend\CertificateVerificationController::class, 'index'])->name('certificates.verify');
    Route::post('/verify', [Frontend\CertificateVerificationController::class, 'lookup'])->name('certificates.lookup');
    Route::get('/verify/{code}', [Frontend\CertificateVerificationController::class, 'show'])->name('certificates.verify.show');
});

Route::get('/categories/{category:slug}', [Frontend\CategoryController::class, 'show'])->name('categories.show');

Route::get('/about', [Frontend\PageController::class, 'about'])->name('pages.about');
Route::get('/terms', [Frontend\PageController::class, 'terms'])->name('pages.terms');
Route::get('/privacy', [Frontend\PageController::class, 'privacy'])->name('pages.privacy');

Route::get('/contact', [Frontend\ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [Frontend\ContactController::class, 'store'])
    ->middleware('throttle:5,10')->name('contact.store');

// ==========================================
// 2. AUTHENTICATED USER COMMON ROUTES
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
    Route::put('/account/password', [AccountController::class, 'password'])->name('account.password');

    Route::get('/dashboard', fn () => redirect(auth()->user()->homePath()))->name('dashboard');

    Route::get('/phone/verify', [PhoneVerificationController::class, 'show'])->name('phone.verify');
    Route::post('/phone/verify', [PhoneVerificationController::class, 'verify'])
        ->middleware('throttle:10,1')->name('phone.verify.submit');
    Route::post('/phone/resend', [PhoneVerificationController::class, 'resend'])->name('phone.resend');

    Route::get('/security', fn () => view('security'))->name('security');
});

// ==========================================
// 3. SHARED COURSE, BUILDER, LESSON & QUIZ ROUTES (Admin / Super-Admin / Instructor)
// ==========================================
$courseRoutes = function () {
    Route::resource('courses', Panel\CourseController::class)->except('show');

    Route::controller(Panel\CourseWorkflowController::class)
        ->prefix('courses/{course}')->name('courses.')->group(function () {
            Route::post('submit', 'submit')->name('submit');
            Route::post('publish', 'publish')->name('publish');
            Route::post('draft', 'draft')->name('draft');
            Route::post('archive', 'archive')->name('archive');
        });

    Route::get('courses/{course}/builder', [Panel\CourseBuilderController::class, 'show'])
        ->name('courses.builder');

    Route::scopeBindings()
        ->prefix('courses/{course}/lessons/{lesson}')
        ->name('courses.lessons.')
        ->group(function () {
            Route::get('edit', [Panel\LessonController::class, 'edit'])->name('edit');
            Route::put('/', [Panel\LessonController::class, 'update'])->name('update');

            Route::post('video/upload', [Panel\LessonVideoController::class, 'prepare'])->name('video.prepare');
            Route::get('video/status', [Panel\LessonVideoController::class, 'status'])->name('video.status');
            Route::post('video/link', [Panel\LessonVideoController::class, 'link'])->name('video.link');
            Route::delete('video', [Panel\LessonVideoController::class, 'destroy'])->name('video.destroy');

            Route::post('resources', [Panel\LessonResourceController::class, 'store'])->name('resources.store');
            Route::get('resources/{resource}', [Panel\LessonResourceController::class, 'download'])->name('resources.download');
            Route::delete('resources/{resource}', [Panel\LessonResourceController::class, 'destroy'])->name('resources.destroy');
        });

    Route::scopeBindings()
        ->middleware('can:manage quizzes')
        ->prefix('courses/{course}/quizzes')->name('courses.quizzes.')
        ->group(function () {
            Route::get('/', [Panel\QuizController::class, 'index'])->name('index');
            Route::get('create', [Panel\QuizController::class, 'create'])->name('create');
            Route::post('/', [Panel\QuizController::class, 'store'])->name('store');
            Route::get('{quiz}/edit', [Panel\QuizController::class, 'edit'])->name('edit');
            Route::put('{quiz}', [Panel\QuizController::class, 'update'])->name('update');
            Route::delete('{quiz}', [Panel\QuizController::class, 'destroy'])->name('destroy');
            Route::post('{quiz}/publish', [Panel\QuizController::class, 'publish'])->name('publish');
            Route::post('{quiz}/unpublish', [Panel\QuizController::class, 'unpublish'])->name('unpublish');

            Route::get('{quiz}/questions/create', [Panel\QuestionController::class, 'create'])->name('questions.create');
            Route::post('{quiz}/questions', [Panel\QuestionController::class, 'store'])->name('questions.store');
            Route::get('{quiz}/questions/{question}/edit', [Panel\QuestionController::class, 'edit'])->name('questions.edit');
            Route::put('{quiz}/questions/{question}', [Panel\QuestionController::class, 'update'])->name('questions.update');
            Route::delete('{quiz}/questions/{question}', [Panel\QuestionController::class, 'destroy'])->name('questions.destroy');
        });
};

// ==========================================
// 4. ADMIN PANEL ROUTES
// ==========================================
Route::middleware(['auth', 'role:admin|super-admin', '2fa.staff'])
    ->prefix('admin')->name('admin.')->group(function () use ($courseRoutes) {

        Route::post('enrollments/{enrollment}/extend', [Admin\EnrollmentController::class, 'extend'])
    ->middleware('can:manage enrollments')->name('enrollments.extend');

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Kategoria za kozi
        Route::resource('categories', Admin\CategoryController::class)
            ->except('show')->middleware('can:manage categories');

        Route::resource('messages', Admin\ContactMessageController::class)
            ->only(['index', 'update', 'destroy'])->middleware('can:manage messages');

        // Kozi, Builder, Masomo na Mitihani (kupitia kigezo cha pamoja)
        $courseRoutes();

        // Oda na Malipo
        Route::middleware('can:view payments')->group(function () {
            Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
            Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');

            Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
            Route::get('payments/webhooks', [Admin\PaymentController::class, 'webhooks'])->name('payments.webhooks');
            Route::get('payments/webhooks/{log}', [Admin\PaymentController::class, 'webhookShow'])->name('payments.webhooks.show');
        });

        Route::middleware('can:manage settings')->group(function () {
            Route::get('settings', [Admin\SettingController::class, 'index'])->name('settings.index');
            Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
            Route::post('settings/reset', [Admin\SettingController::class, 'reset'])->name('settings.reset');
        });

        Route::middleware('can:manage payouts')->group(function () {
            Route::get('payouts', [Admin\PayoutController::class, 'index'])->name('payouts.index');
            Route::post('payouts/{payout}/approve', [Admin\PayoutController::class, 'approve'])->name('payouts.approve');
            Route::post('payouts/{payout}/reject', [Admin\PayoutController::class, 'reject'])->name('payouts.reject');
            Route::put('instructors/{instructor}/fee', [Admin\InstructorController::class, 'updateFee'])->name('instructors.fee');
        });

        Route::middleware('can:issue certificates')->group(function () {
            Route::get('certificates', [Admin\CertificateController::class, 'index'])->name('certificates.index');
            Route::post('certificates', [Admin\CertificateController::class, 'store'])->name('certificates.store');
            Route::get('certificates/{certificate}/download', [Admin\CertificateController::class, 'download'])->name('certificates.download');
            Route::post('certificates/{certificate}/revoke', [Admin\CertificateController::class, 'revoke'])->name('certificates.revoke');
            Route::post('certificates/{certificate}/restore', [Admin\CertificateController::class, 'restore'])->name('certificates.restore');
        });

        Route::resource('reviews', Admin\ReviewController::class)
            ->only(['index', 'update', 'destroy'])->middleware('can:moderate reviews');

        // Vitendo nyeti vya malipo
        Route::post('payments/{payment}/sync', [Admin\PaymentController::class, 'sync'])
            ->middleware('can:confirm payments')->name('payments.sync');
        Route::post('payments/{payment}/confirm', [Admin\PaymentController::class, 'confirm'])
            ->middleware('can:confirm payments')->name('payments.confirm');
        Route::post('payments/{payment}/refund', [Admin\PaymentController::class, 'refund'])
            ->middleware('can:refund payments')->name('payments.refund');

        // Uandikishaji (Enrollments)
        Route::resource('enrollments', Admin\EnrollmentController::class)
            ->only(['index', 'create', 'store', 'update', 'destroy'])
            ->middleware('can:manage enrollments');

        // Wanafunzi (Students)
        Route::resource('students', Admin\StudentController::class)
            ->only(['index', 'show'])->middleware('can:view students');
        Route::resource('students', Admin\StudentController::class)
            ->only(['edit', 'update'])->middleware('can:manage students');

        Route::scopeBindings()->middleware('can:manage students')->group(function () {
            Route::post('students/{student}/enrollments', [Admin\StudentEnrollmentController::class, 'store'])
                ->name('students.enrollments.store');
            Route::delete('students/{student}/enrollments/{enrollment}', [Admin\StudentEnrollmentController::class, 'destroy'])
                ->name('students.enrollments.destroy');
        });

        // Walimu (Instructors)
        Route::resource('instructors', Admin\InstructorController::class)
            ->except('show')->middleware('can:manage instructors');

        // Vitendo vya akaunti (zuia, ruhusu, badili nenosiri)
        Route::controller(Admin\UserAccountController::class)
            ->prefix('users/{user}')->name('users.')->group(function () {
                Route::post('block', 'block')->name('block');
                Route::post('unblock', 'unblock')->name('unblock');
                Route::post('reset-password', 'resetPassword')->name('reset-password');
            });
    });

// ==========================================
// 5. INSTRUCTOR PANEL ROUTES
// ==========================================
Route::middleware(['auth', 'role:instructor', '2fa.staff'])
    ->prefix('instructor')->name('instructor.')->group(function () use ($courseRoutes) {

        Route::get('/', [Instructor\DashboardController::class, 'index'])->name('dashboard');

        // Kozi za Mwalimu
        $courseRoutes();
        Route::get('earnings', [Instructor\EarningController::class, 'index'])->name('earnings.index');
        Route::post('payouts', [Instructor\EarningController::class, 'requestPayout'])
      ->middleware('throttle:5,1')->name('payouts.store');
         });

// ==========================================
// 6. STUDENT PORTAL ROUTES
// ==========================================
Route::middleware(['auth', 'role:student'])
    ->prefix('student')->name('student.')->group(function () {


        Route::get('affiliate', [Student\AffiliateController::class, 'index'])->name('affiliate.index');
        Route::post('affiliate/join', [Student\AffiliateController::class, 'join'])
            ->middleware('throttle:5,1')->name('affiliate.join');
        Route::post('affiliate/payouts', [Student\AffiliateController::class, 'requestPayout'])
            ->middleware('throttle:5,1')->name('affiliate.payouts.store');
         Route::get('catalog', [Student\CatalogController::class, 'index'])->name('catalog.index');

        Route::get('/', [Student\DashboardController::class, 'index'])->name('dashboard');
        Route::get('courses', [Student\MyCoursesController::class, 'index'])->name('courses.index');
        Route::get('orders', [Student\OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order:reference}', [Student\OrderController::class, 'show'])->name('orders.show');

        Route::get('learn/{course}', [Student\LearnController::class, 'resume'])->name('learn.resume');

        Route::scopeBindings()
            ->prefix('learn/{course}/lessons/{lesson}')
            ->name('lessons.')
            ->group(function () {
                Route::get('/', [Student\LearnController::class, 'show'])->name('show');

                Route::middleware('throttle:120,1')->group(function () {
                    Route::post('progress', [Student\LessonProgressController::class, 'position'])->name('position');
                    Route::post('complete', [Student\LessonProgressController::class, 'complete'])->name('complete');
                    Route::delete('complete', [Student\LessonProgressController::class, 'incomplete'])->name('incomplete');
                });
            });

        Route::get('quizzes/{quiz}', [Student\QuizAttemptController::class, 'intro'])->name('quizzes.show');
        Route::post('quizzes/{quiz}/start', [Student\QuizAttemptController::class, 'start'])->name('quizzes.start');
        Route::get('attempts/{attempt}', [Student\QuizAttemptController::class, 'take'])->name('attempts.show');
        Route::post('attempts/{attempt}', [Student\QuizAttemptController::class, 'submit'])->name('attempts.submit');
        Route::get('attempts/{attempt}/result', [Student\QuizAttemptController::class, 'result'])->name('attempts.result');

        Route::get('certificates', [Student\CertificateController::class, 'index'])->name('certificates.index');
        Route::get('certificates/{certificate}/download', [Student\CertificateController::class, 'download'])->name('certificates.download');

        Route::put('courses/{course}/review', [Student\ReviewController::class, 'store'])->name('reviews.store');
        Route::delete('courses/{course}/review', [Student\ReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('resources/{resource}', Student\LessonResourceDownloadController::class)->name('resources.download');

        Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/courses/{course}/wishlist', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

        Route::get('profile', [AccountController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [AccountController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [AccountController::class, 'password'])->name('profile.password');
    });

// ==========================================
// 7. CHECKOUT & PAYMENT ROUTES (Student)
// ==========================================
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/checkout/{course:slug}', [Payment\CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{course:slug}', [Payment\CheckoutController::class, 'store'])
        ->middleware('throttle:6,1')->name('checkout.store');

    Route::get('/payments/{order:reference}', [Payment\PaymentStatusController::class, 'show'])->name('payment.status');
    Route::get('/payments/{order:reference}/poll', [Payment\PaymentStatusController::class, 'poll'])
        ->middleware('throttle:60,1')->name('payment.poll');
    Route::post('/payments/{order:reference}/retry', [Payment\PaymentStatusController::class, 'retry'])
        ->middleware('throttle:6,1')->name('payment.retry');
    Route::get('/payments/{order:reference}/return', Payment\ReturnController::class)->name('payment.return');

});

// ==========================================
// 8. WEBHOOKS (Public / External)
// ==========================================
Route::post('/webhooks/clickpesa', Payment\WebhookController::class)
    ->middleware('throttle:120,1')->name('webhooks.clickpesa');