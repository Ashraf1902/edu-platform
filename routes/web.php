<?php

use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\Teacher\AssignmentController as TeacherAssignmentController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\LessonController as TeacherLessonController;
use App\Http\Controllers\Teacher\SubmissionController as TeacherSubmissionController;
use App\Http\Controllers\Teacher\TestController as TeacherTestController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactStore'])->name('contact.store');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

// Paymob calls these directly (browser redirect + server-to-server webhook),
// so they must stay outside the `auth` middleware and outside CSRF protection
// (the CSRF exception is registered in bootstrap/app.php). Both are handled by
// CheckoutController, which verifies Paymob's HMAC and then fulfils the order.
Route::get('/payment/callback', [CheckoutController::class, 'callback'])
    ->name('payment.callback');
Route::post('/payment/webhook', [CheckoutController::class, 'webhook'])
    ->name('payment.webhook');
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/failed', [CheckoutController::class, 'failed'])->name('checkout.failed');
    Route::get('/checkout/mock/{order}', [CheckoutController::class, 'mockShow'])->name('checkout.mock');
    Route::post('/checkout/mock/{order}/confirm', [CheckoutController::class, 'mockConfirm'])->name('checkout.mock.confirm');
    Route::get('/checkout/{type}/{id}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{type}/{id}/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::get('/courses', [DashboardController::class, 'courses'])->name('courses');

        Route::get('/lessons', [DashboardController::class, 'lessons'])->name('lessons');
        Route::get('/lessons/{lesson}', [DashboardController::class, 'lessonShow'])->name('lessons.show');
        Route::post('/lessons/{lesson}/toggle', [DashboardController::class, 'toggleLesson'])->name('lessons.toggle');

        Route::get('/tests', [DashboardController::class, 'tests'])->name('tests');
        Route::get('/tests/{test}', [DashboardController::class, 'testShow'])->name('tests.show');
        Route::post('/tests/{test}/submit', [DashboardController::class, 'testSubmit'])->name('tests.submit');

        Route::get('/assignments', [DashboardController::class, 'assignments'])->name('assignments');
        Route::get('/assignments/{assignment}', [DashboardController::class, 'assignmentShow'])->name('assignments.show');
        Route::post('/assignments/{assignment}/submit', [DashboardController::class, 'assignmentSubmit'])->name('assignments.submit');
        Route::get('/results', [DashboardController::class, 'results'])->name('results');
        Route::get('/certificates', [DashboardController::class, 'certificates'])->name('certificates');

        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');

        Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
        Route::put('/settings/password', [DashboardController::class, 'updatePassword'])->name('settings.password');
        Route::put('/settings/notifications', [DashboardController::class, 'updateNotificationPrefs'])->name('settings.notifications');

        Route::get('/certificates', [DashboardController::class, 'certificates'])->name('certificates');
        Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');

        Route::post('/notifications/read-all', [DashboardController::class, 'markNotificationsRead'])->name('notifications.read');

        Route::get('/orders', [CheckoutController::class, 'orders'])->name('orders');
    });

    // Admin and Teacher routes are grouped under their respective middleware and prefixes.
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('index');
        Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
        Route::put('/settings/password', [AdminDashboardController::class, 'updatePassword'])->name('settings.password');

        Route::get('/teachers', [AdminTeacherController::class, 'index'])->name('teachers');
        Route::get('/teachers/create', [AdminTeacherController::class, 'create'])->name('teachers.create');
        Route::post('/teachers', [AdminTeacherController::class, 'store'])->name('teachers.store');
        Route::get('/teachers/{teacher}/edit', [AdminTeacherController::class, 'edit'])->name('teachers.edit');
        Route::put('/teachers/{teacher}', [AdminTeacherController::class, 'update'])->name('teachers.update');
        Route::delete('/teachers/{teacher}', [AdminTeacherController::class, 'destroy'])->name('teachers.destroy');

        Route::get('/students', [AdminStudentController::class, 'index'])->name('students');
        Route::get('/students/{student}', [AdminStudentController::class, 'show'])->name('students.show');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders');
        Route::put('/orders/{order}/refund', [AdminOrderController::class, 'markRefunded'])->name('orders.refund');

        Route::get('/plans', [AdminPlanController::class, 'index'])->name('plans');
        Route::get('/plans/create', [AdminPlanController::class, 'create'])->name('plans.create');
        Route::post('/plans', [AdminPlanController::class, 'store'])->name('plans.store');
        Route::get('/plans/{plan}/edit', [AdminPlanController::class, 'edit'])->name('plans.edit');
        Route::put('/plans/{plan}', [AdminPlanController::class, 'update'])->name('plans.update');
        Route::delete('/plans/{plan}', [AdminPlanController::class, 'destroy'])->name('plans.destroy');

        Route::get('/messages', [AdminContactMessageController::class, 'index'])->name('messages');
        Route::get('/messages/{message}', [AdminContactMessageController::class, 'show'])->name('messages.show');
        Route::post('/messages/{message}/reply', [AdminContactMessageController::class, 'reply'])->name('messages.reply');
        Route::delete('/messages/{message}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('/certificates', [AdminCertificateController::class, 'index'])->name('certificates');
        Route::get('/certificates/create', [AdminCertificateController::class, 'create'])->name('certificates.create');
        Route::post('/certificates', [AdminCertificateController::class, 'store'])->name('certificates.store');
        Route::delete('/certificates/{certificate}', [AdminCertificateController::class, 'destroy'])->name('certificates.destroy');
    });
    Route::middleware('teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/', [TeacherDashboardController::class, 'index'])->name('index');
        Route::get('/courses', [TeacherCourseController::class, 'index'])->name('courses');
        Route::get('/courses/create', [TeacherCourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [TeacherCourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}/edit', [TeacherCourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [TeacherCourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course}', [TeacherCourseController::class, 'destroy'])->name('courses.destroy');
        Route::get('/students', [TeacherDashboardController::class, 'students'])->name('students');

        Route::get('/lessons', [TeacherLessonController::class, 'index'])->name('lessons');
        Route::get('/lessons/create', [TeacherLessonController::class, 'create'])->name('lessons.create');
        Route::post('/lessons', [TeacherLessonController::class, 'store'])->name('lessons.store');
        Route::get('/lessons/{lesson}/edit', [TeacherLessonController::class, 'edit'])->name('lessons.edit');
        Route::put('/lessons/{lesson}', [TeacherLessonController::class, 'update'])->name('lessons.update');
        Route::delete('/lessons/{lesson}', [TeacherLessonController::class, 'destroy'])->name('lessons.destroy');

        Route::get('/assignments', [TeacherAssignmentController::class, 'index'])->name('assignments');
        Route::get('/assignments/create', [TeacherAssignmentController::class, 'create'])->name('assignments.create');
        Route::post('/assignments', [TeacherAssignmentController::class, 'store'])->name('assignments.store');
        Route::get('/assignments/{assignment}/edit', [TeacherAssignmentController::class, 'edit'])->name('assignments.edit');
        Route::put('/assignments/{assignment}', [TeacherAssignmentController::class, 'update'])->name('assignments.update');
        Route::delete('/assignments/{assignment}', [TeacherAssignmentController::class, 'destroy'])->name('assignments.destroy');
        Route::get('/assignments/{assignment}/submissions', [TeacherSubmissionController::class, 'index'])->name('assignments.submissions');

        Route::get('/submissions/{submission}/grade', [TeacherSubmissionController::class, 'edit'])->name('submissions.grade');
        Route::put('/submissions/{submission}/grade', [TeacherSubmissionController::class, 'update'])->name('submissions.update');

        Route::get('/tests', [TeacherTestController::class, 'index'])->name('tests');
        Route::get('/tests/create', [TeacherTestController::class, 'create'])->name('tests.create');
        Route::post('/tests', [TeacherTestController::class, 'store'])->name('tests.store');
        Route::get('/tests/{test}/edit', [TeacherTestController::class, 'edit'])->name('tests.edit');
        Route::put('/tests/{test}', [TeacherTestController::class, 'update'])->name('tests.update');
        Route::delete('/tests/{test}', [TeacherTestController::class, 'destroy'])->name('tests.destroy');
        Route::get('/tests/{test}/results', [TeacherTestController::class, 'results'])->name('tests.results');

        Route::get('/tests/{test}/questions', [TeacherTestController::class, 'questions'])->name('tests.questions');
        Route::post('/tests/{test}/questions', [TeacherTestController::class, 'storeQuestion'])->name('tests.questions.store');
        Route::get('/questions/{question}/edit', [TeacherTestController::class, 'editQuestion'])->name('questions.edit');
        Route::put('/questions/{question}', [TeacherTestController::class, 'updateQuestion'])->name('questions.update');
        Route::delete('/questions/{question}', [TeacherTestController::class, 'destroyQuestion'])->name('questions.destroy');

        Route::get('/profile', [TeacherDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [TeacherDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::get('/settings', [TeacherDashboardController::class, 'settings'])->name('settings');
        Route::put('/settings/password', [TeacherDashboardController::class, 'updatePassword'])->name('settings.password');
    });
});
