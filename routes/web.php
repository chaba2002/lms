<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Instructor;
use App\Http\Controllers\Panel;
use App\Http\Controllers\Student;
 use App\Http\Controllers\Frontend;
use App\Http\Controllers\Panel\LessonResourceController;
use App\Http\Controllers\Panel\LessonVideoController;
use App\Http\Controllers\Auth\PhoneVerificationController;


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect(auth()->user()->homePath()))->name('dashboard');

    Route::get('/phone/verify', [PhoneVerificationController::class, 'show'])->name('phone.verify');
    Route::post('/phone/verify', [PhoneVerificationController::class, 'verify'])
        ->middleware('throttle:10,1')->name('phone.verify.submit');
    Route::post('/phone/resend', [PhoneVerificationController::class, 'resend'])->name('phone.resend');

    Route::get('/security', fn () => view('security'))->name('security');
});

// Paneli za muda (tutazibadilisha na layout ya Tabler hatua ya 3)
Route::middleware(['auth', 'role:admin|super-admin'])->prefix('admin')->group(function () {
    Route::get('/', fn () => view('panels.stub', ['title' => 'Admin']))->name('admin.dashboard');
});

Route::middleware(['auth', 'role:instructor'])->prefix('instructor')->group(function () {
    Route::get('/', fn () => view('panels.stub', ['title' => 'Mwalimu']))->name('instructor.dashboard');
});


Route::middleware(['auth', 'role:student', 'phone.verified'])->prefix('student')->group(function () {
    Route::get('/', fn () => view('panels.stub', ['title' => 'Mwanafunzi']))->name('student.dashboard');
});

Route::middleware(['auth', 'role:admin|super-admin', '2fa.staff'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    });

Route::middleware(['auth', 'role:instructor', '2fa.staff'])
    ->prefix('instructor')->name('instructor.')->group(function () {
        Route::get('/', [Instructor\DashboardController::class, 'index'])->name('dashboard');
    });

$courseRoutes = function () {
    Route::resource('courses', Panel\CourseController::class)->except('show');

    Route::controller(Panel\CourseWorkflowController::class)
        ->prefix('courses/{course}')->name('courses.')->group(function () {
            Route::post('submit', 'submit')->name('submit');
            Route::post('publish', 'publish')->name('publish');
            Route::post('draft', 'draft')->name('draft');
            Route::post('archive', 'archive')->name('archive');
        });
};

Route::middleware(['auth', 'role:admin|super-admin', '2fa.staff'])
    ->prefix('admin')->name('admin.')->group(function () use ($courseRoutes) {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', Admin\CategoryController::class)
            ->except('show')->middleware('can:manage categories');

        $courseRoutes();

        // Wanafunzi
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

// Walimu
Route::resource('instructors', Admin\InstructorController::class)
    ->except('show')->middleware('can:manage instructors');

// Vitendo vya akaunti (wanafunzi na walimu)
Route::controller(Admin\UserAccountController::class)
    ->prefix('users/{user}')->name('users.')->group(function () {
        Route::post('block', 'block')->name('block');
        Route::post('unblock', 'unblock')->name('unblock');
        Route::post('reset-password', 'resetPassword')->name('reset-password');
    });
    });

Route::middleware(['auth', 'role:instructor', '2fa.staff'])
    ->prefix('instructor')->name('instructor.')->group(function () use ($courseRoutes) {
        Route::get('/', [Instructor\DashboardController::class, 'index'])->name('dashboard');

        $courseRoutes();
    });

    Route::get('courses/{course}/builder', [Panel\CourseBuilderController::class, 'show'])->name('courses.builder');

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
        Route::delete('resources/{resource}', [Panel\LessonResourceController::class, 'destroy'])->name('resources.destroy');
    });

    Route::middleware(['auth', 'role:student', 'phone.verified'])
    ->prefix('student')->name('student.')->group(function () {
        Route::get('/', [Student\DashboardController::class, 'index'])->name('dashboard');
        Route::get('courses', [Student\MyCoursesController::class, 'index'])->name('courses.index');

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

        Route::get('resources/{resource}', Student\LessonResourceDownloadController::class)->name('resources.download');

        Route::get('profile', [Student\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [Student\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [Student\ProfileController::class, 'password'])->name('profile.password');
    });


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

Route::get('/categories/{category:slug}', [Frontend\CategoryController::class, 'show'])->name('categories.show');

Route::get('/about', [Frontend\PageController::class, 'about'])->name('pages.about');
Route::get('/terms', [Frontend\PageController::class, 'terms'])->name('pages.terms');
Route::get('/privacy', [Frontend\PageController::class, 'privacy'])->name('pages.privacy');

Route::get('/contact', [Frontend\ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [Frontend\ContactController::class, 'store'])
    ->middleware('throttle:5,10')->name('contact.store');