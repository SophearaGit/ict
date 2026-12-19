<?php
use App\Http\Controllers\Frontend\{CourseContentController, CourseController, CoursePageController, FrontendController, InstructorDashboardController, ProfileController, ProjectShowcaseController, RealTimeCoursesController, StudentDashboardController};
use App\Http\Controllers\Frontend\Staff\{IctCourseCurriculumController, IctInvoicePaymentController, CertificateController, IctCourseCategoryController, StudentReportController, IctCourseController, IctCourseOverviewController, IctScheduleController, StaffDashboardController, IctInvoiceController, StudentRegisterationController, IctStaffReportController, InternController, StaffController, StudentController, TeacherController, TecherAttendancesController, ProjectController, ProjectCategoryController};
use App\Http\Controllers\Frontend\Student\CourseEnrollmentController;
use App\Http\Controllers\Frontend\Student\PayWayPaymentController;
use App\Http\Controllers\Frontend\Teacher\StudentAttendanceController;
use App\Http\Controllers\Frontend\Staff\BlogController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
/*******************************************************
 * GLOBAL
 *******************************************************/
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/course', [CoursePageController::class, 'course'])->name('course');
Route::get('/course/{slug}', [CoursePageController::class, 'courseDetails'])->name('course.details');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/blogs', [FrontendController::class, 'blog'])->name('blog');
Route::get('/blogs/{slug}', [FrontendController::class, 'blogDetails'])->name('blog.details');
Route::get('ict/projects', [ProjectShowcaseController::class, 'index'])->name('projects');
Route::get('ict/projects/{slug}', [ProjectShowcaseController::class, 'show'])->name('projects.details');
/*******************************************************
 * PAYWAY WEBHOOK (public — called server-to-server by ABA, not the browser)
 * CSRF-exempt via bootstrap/app.php's validateCsrfTokens(except: [...])
 * since PayWay's server won't send a CSRF token.
 *******************************************************/
Route::post('/payment/payway/callback', [PayWayPaymentController::class, 'callback'])
    ->name('payway.callback');
/*******************************************************
 * STUDENT
 *******************************************************/
Route::middleware(['auth:web', 'verified', 'check_role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function (): void {
        /*
        |--------------------------------------------------------------------------
        | COURSE ENROLLMENT + PAYMENT
        |--------------------------------------------------------------------------
        */
        Route::get('/course/{course}/select-schedule', [CourseEnrollmentController::class, 'selectSchedule'])->name('course.select-schedule');
        Route::post('/course/{course}/enroll', [CourseEnrollmentController::class, 'startEnrollment'])->name('course.enroll');
        Route::get('/payment/{invoice}', [CourseEnrollmentController::class, 'paymentPage'])->name('payment.page');
        Route::post('/payment/{invoice}/switch-schedule', [CourseEnrollmentController::class, 'switchSchedule'])->name('payment.switch-schedule');
        Route::post('/payment/{invoice}/set-plan', [CourseEnrollmentController::class, 'setPlan'])->name('payment.set-plan');
        Route::get('/payment/{invoice}/status', [PayWayPaymentController::class, 'status'])->name('payment.status');
        Route::get('/payment/{invoice}/receipt', [PayWayPaymentController::class, 'downloadReceipt'])->name('payment.receipt');
        /*******************************************************
         * DASHBOARD
         *******************************************************/
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/my-courses/{course_id}', [StudentDashboardController::class, 'myCourseDetail'])->name('my.course.detail');
        /*******************************************************
         * INSTRUCTOR REQUEST
         *******************************************************/
        Route::get('/become-instructor', [StudentDashboardController::class, 'becomeInstructor'])->name('become.instructor');
        Route::post('/become-instructor/{user}', [StudentDashboardController::class, 'becomeInstructorSubmit'])->name('become.instructor.submit');
        /*******************************************************
         * PROFILE
         *******************************************************/
        Route::get('/profile-edit', [ProfileController::class, 'getEditProfile'])->name('profile.edit');
        Route::post('/profile-edit-submit', [ProfileController::class, 'profileEditSubmit'])->name('profile.edit.submit');
        Route::get('/security', [ProfileController::class, 'security'])->name('security');
        Route::post('/security-update', [ProfileController::class, 'securityUpdate'])->name('security.update');
        Route::get('/social-profile', [ProfileController::class, 'socialProfile'])->name('social.profile');
        Route::post('/social-profile-update', [ProfileController::class, 'socialProfileUpdate'])->name('social.profile.update');
        Route::get('/courses/{course}/schedules', [CourseController::class, 'schedules'])
            ->name('course.schedules');
    });
/*******************************************************
 * INSTRUCTOR
 *******************************************************/
Route::middleware(['auth:web', 'verified', 'check_role:instructor'])
    ->prefix('instructor')
    ->name('instructor.')
    ->group(function () {
        // NOTIFICATIONS
        Route::post('/notifications/read/{id}', [InstructorDashboardController::class, 'readNotification'])->name('notifications.read');
        Route::post('/notifications/read-all', [InstructorDashboardController::class, 'readAllNotifications'])->name('notifications.read-all');
        /*******************************************************
         * DASHBOARD
         *******************************************************/
        Route::get('/dashboard', [InstructorDashboardController::class, 'index'])->name('dashboard');
        /*******************************************************
         * PROFILE
         *******************************************************/
        Route::get('/profile-edit', [ProfileController::class, 'teacherProfileEdit'])->name('profile.edit');
        Route::post('/profile-edit-update', [ProfileController::class, 'teacherProfileUpdate'])->name('profile.edit.update');
        Route::get('/security', [ProfileController::class, 'teacherSecurity'])->name('security');
        Route::post('/security-update', [ProfileController::class, 'teacherSecurityUpdate'])->name('security.update');
        Route::get('/social-profile', [ProfileController::class, 'teacherSocialProfile'])->name('social.profile');
        Route::post('/social-profile-update', [ProfileController::class, 'teacherSocialProfileUpdate'])->name('social.profile.update');
        /*******************************************************
         * COURSE
         *******************************************************/
        Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
        Route::post('/courses/create', action: [CourseController::class, 'storeBasicInfo'])->name('courses.store_basic_info');
        Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');
        Route::post('/courses/update', action: [CourseController::class, 'update'])->name('courses.update');
        /*******************************************************
         * COURSE REAL TIME
         *******************************************************/
        Route::get('/courses/real-time', [RealTimeCoursesController::class, 'index'])->name('courses.real_time');
        Route::get('/courses/real-time/{course_id}', [RealTimeCoursesController::class, 'show'])->name('courses.real_time.show');
        /*******************************************************
         * STUDENT REPORT
         *******************************************************/
        Route::post('/student-report/update/{id}', [StudentReportController::class, 'update']);
        Route::post('/student-report/request-approval/{course}', [StudentReportController::class, 'requestApproval'])->name('student-report.request-approval');
        Route::post('/student-report/cancel-approval/{course}', [StudentReportController::class, 'cancelApproval'])->name('student-report.cancel-approval');
        Route::post('/student-attendance/save', [StudentAttendanceController::class, 'store'])->name('student-attendance.store');
        Route::get('/student-attendance', [StudentAttendanceController::class, 'getByDate'])->name('student-attendance.get');
        Route::post('/student-attendance/reset', [StudentAttendanceController::class, 'reset'])->name('student-attendance.reset');
        Route::get('/student-attendance/session-log', [StudentAttendanceController::class, 'sessionLog'])
            ->name('student-attendance.session-log');
        /*******************************************************
         * CHAPTER
         *******************************************************/
        Route::get('/course-content/{course_id}/create-chapter', [CourseContentController::class, 'createChapterModal'])->name('course-content.create-chapter');
        Route::post('/course-content/{course_id}/create-chapter', [CourseContentController::class, 'storeChapterModal'])->name('course-content.store-chapter');
        Route::get('/course-content/{chapter_id}/edit-chapter', [CourseContentController::class, 'editChapterModal'])->name('course-content.edit-chapter');
        Route::post('/course-content/{chapter_id}/edit-chapter', [CourseContentController::class, 'updateChapterModal'])->name('course-content.update-chapter');
        Route::delete('/course-content/{chapter_id}/delete-chapter', [CourseContentController::class, 'deleteChapterModal'])->name('course-content.delete-chapter');
        /*******************************************************
         * LESSON
         *******************************************************/
        Route::get('/course-content/create-lesson', [CourseContentController::class, 'createLessonModal'])->name('course-content.create-lesson');
        Route::post('/course-content/create-lesson', [CourseContentController::class, 'storeLessonModal'])->name('course-content.store-lesson');
        Route::get('/course-content/edit-lesson', [CourseContentController::class, 'editLessonModal'])->name('course-content.edit-lesson');
        Route::post('/course-content/{id}/update-lesson', [CourseContentController::class, 'updateLessonModal'])->name('course-content.update-lesson');
        Route::delete('/course-content/{id}/delete-lesson', [CourseContentController::class, 'deleteLessonModal'])->name('course-content.delete-lesson');
        Route::post('/course-chapter/{chapter_id}/sort-lesson', [CourseContentController::class, 'sortLesson'])->name('course-chapter.sort-lesson');
        /*******************************************************
         * LARAVEL FILE MANAGER
         *******************************************************/
        Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth']], function () {
            \UniSharp\LaravelFilemanager\Lfm::routes();
        });
    });
/*******************************************************
 * STAFF
 *******************************************************/
Route::middleware(['auth:web', 'verified', 'check_role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function (): void {
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
        /*******************************************************
         * COURSE OVERVIEW (LEARNING POINTS & REQUIREMENTS)
         *******************************************************/
        Route::put('/course-overview/{course}', [IctCourseOverviewController::class, 'update'])->name('course-overview.update');
        /*******************************************************
         * BLOG
         *******************************************************/
        Route::resource('/blogs', BlogController::class);
        Route::post('/blogs/fetch-thumbnail', [BlogController::class, 'fetchThumbnail'])->name('blogs.fetch-thumbnail');
        /*******************************************************
         * COURSE CURRICULUM (CHAPTERS & LESSONS)
         *******************************************************/
        Route::get('/curriculum', [IctCourseCurriculumController::class, 'index'])->name('curriculum.index');
        Route::get('/courses/{course}/curriculum', [IctCourseCurriculumController::class, 'show'])->name('courses.curriculum.show');
        Route::post('/courses/{course}/chapters', [IctCourseCurriculumController::class, 'storeChapter'])->name('courses.chapters.store');
        Route::put('/chapters/{chapter}', [IctCourseCurriculumController::class, 'updateChapter'])->name('courses.chapters.update');
        Route::delete('/chapters/{chapter}', [IctCourseCurriculumController::class, 'destroyChapter'])->name('courses.chapters.destroy');
        Route::post('/courses/{course}/chapters/reorder', [IctCourseCurriculumController::class, 'reorderChapters'])->name('courses.chapters.reorder');
        Route::post('/chapters/{chapter}/lessons', [IctCourseCurriculumController::class, 'storeLesson'])->name('courses.lessons.store');
        Route::put('/lessons/{lesson}', [IctCourseCurriculumController::class, 'updateLesson'])->name('courses.lessons.update');
        Route::delete('/lessons/{lesson}', [IctCourseCurriculumController::class, 'destroyLesson'])->name('courses.lessons.destroy');
        Route::post('/chapters/{chapter}/lessons/reorder', [IctCourseCurriculumController::class, 'reorderLessons'])->name('courses.lessons.reorder');
        /*******************************************************
         * TEACHER & STUDENT RESOURCE ROUTES
         *******************************************************/
        Route::resource('/teacher', TeacherController::class);
        Route::resource('/student', StudentController::class);
        Route::resource('/intern', InternController::class);
        Route::resource('/staff', StaffController::class)->except(['create', 'show', 'edit']);
        /*******************************************************
         * PROFILE
         *******************************************************/
        Route::get('/profile-edit', [ProfileController::class, 'StaffProfileEdit'])->name('profile.edit');
        Route::post('/profile-edit-update', [ProfileController::class, 'StaffProfileUpdate'])->name('profile.edit.update');
        Route::post('/social-profile-update', [ProfileController::class, 'StaffSocialProfileUpdate'])->name('social.profile.update');
        /*******************************************************
         * INVOICES
         *******************************************************/
        Route::get('/invoices', [IctInvoiceController::class, 'invoices'])->name('invoices');
        Route::get('/invoices/export', [IctInvoiceController::class, 'exportCsv'])->name('invoices.export');
        Route::get('/invoice-detail/{invoice_id}', [IctInvoiceController::class, 'getInvoiceDetail'])->name('invoice.detail');
        Route::put('/invoice/{invoice_id}/confirm-payment', [IctInvoiceController::class, 'updatePayment'])->name('invoice.confirm-payment');
        Route::delete('/invoice/{invoice_id}', [IctInvoiceController::class, 'destroy'])->name('invoice.destroy');
        /*******************************************************
         * STUDENT REGISTRATION
         *******************************************************/
        Route::get('/student-registration', [StudentRegisterationController::class, 'studentRegistration'])->name('student.registration');
        Route::post('/student-registration', [StudentRegisterationController::class, 'studentRegistrationSubmit'])->name('student.registration.submit');
        /*******************************************************
         * COURSE MANAGEMENT
         *******************************************************/
        Route::get('/courses', [IctCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [IctCourseController::class, 'create'])->name('courses.create');
        Route::post('/courses/create', [IctCourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}/edit', [IctCourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [IctCourseController::class, 'update'])
            ->name('courses.update');
        Route::get('/courses/{course}', [IctCourseController::class, 'show'])->name('courses.show');
        Route::get('/courses/{course}/duplicate', [IctCourseController::class, 'duplicate'])
            ->name('courses.duplicate');
        Route::delete('courses/{course}', [IctCourseController::class, 'destroy'])
            ->name('courses.destroy');
        Route::patch('/courses/{course}/toggle-featured', [IctCourseController::class, 'toggleFeatured'])
            ->name('courses.toggle-featured');
        Route::post('/courses/bulk-featured', [IctCourseController::class, 'bulkFeatured'])
            ->name('courses.bulk-featured');
        /*******************************************************
         * CATEGORY
         *******************************************************/
        Route::resource('/course-categories', IctCourseCategoryController::class);
        /*******************************************************
         * PROJECT MANAGEMENT
         *******************************************************/
        Route::resource('/projects', ProjectController::class);
        Route::patch('/projects/{project}/toggle-featured', [ProjectController::class, 'toggleFeatured'])
            ->name('projects.toggle-featured');
        Route::resource('/project-categories', ProjectCategoryController::class)->except(['create', 'edit']);
        /*******************************************************
         * STUDENT INVOICE DETAIL IN COURSE
         *******************************************************/
        Route::get('courses/{course}/students/{student}/invoice', [IctInvoicePaymentController::class, 'studentInvoice'])
            ->name('courses.student.invoice')
            ->scopeBindings();
        /*******************************************************
         * MOVE STUDENT TO ANOTHER COURSE & REMOVE STUDENT FROM COURSE
         *******************************************************/
        Route::post('/courses/{course_id}/move-student', [IctCourseController::class, 'moveStudent'])->name('courses.move-student');
        Route::post('/courses/{course_id}/remove-student', [IctCourseController::class, 'removeStudent'])->name('courses.remove-student');
        /*******************************************************
         * PRINT CERTIFICATE
         *******************************************************/
        Route::post('/certificates/print', [CertificateController::class, 'print'])->name('certificates.print');
        /*******************************************************
         * TEACHER ATTENDANCES
         *******************************************************/
        Route::post('/teacher-attendance/update', [TecherAttendancesController::class, 'update'])->name('teacher.attendance.update');
        Route::delete('/teacher-attendance/{attendance}', [TecherAttendancesController::class, 'destroy'])->name('teacher.attendance.destroy');
        Route::get('/courses/{course}/teacher-attendance', [TecherAttendancesController::class, 'manage'])->name('teacher.attendance.manage');
        Route::resource('/schedules', IctScheduleController::class);
        /*******************************************************
         * REPORTS
         *******************************************************/
        // Review routes: only staff with admin_approval_edit_staff = 1 may access these.
        Route::middleware('report.grant')->group(function (): void {
            Route::get('/reports/student', [IctStaffReportController::class, 'studentReports'])->name('reports.student');
            Route::get('/reports/staff', [IctStaffReportController::class, 'staffReports'])->name('reports.staff');
            Route::get('/reports/intern', [IctStaffReportController::class, 'internReports'])->name('reports.intern');
            // JSON events feed the review calendars fetch per-visible-range —
            // see IctStaffReportController::roleReportEvents().
            Route::get('/reports/{role}/events', [IctStaffReportController::class, 'roleReportEvents'])
                ->where('role', 'student|staff|intern')
                ->name('reports.events');
        });
        // Regular staff's own report CRUD (no grant required).
        Route::resource('/reports', IctStaffReportController::class);
        Route::patch('reports/{id}/date', [IctStaffReportController::class, 'updatePeriod'])->name('reports.updatePeriod');
        /*******************************************************
         * STUDENT REPORT
         *******************************************************/
        Route::post('/student-report/update/{id}', [StudentReportController::class, 'update']);
    });
/*******************************************************
 * 404 NOT FOUND
 *******************************************************/
Route::fallback(function (): Response {
    $data = [
        'page_title' => 'ICT | Page Not Found',
    ];
    return response()->view('errors.404', $data, Response::HTTP_NOT_FOUND);
})->name('404');
// Additional Routes
require __DIR__ . '/admin.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/intern.php';
