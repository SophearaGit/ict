<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ICTCourseEnrollments;
use App\Models\ICTCourse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\ICTPayments;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
class AdminDashboardController extends Controller
{
    public function readNotification($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        if ($notification->notifiable_id !== auth()->id()) {
            abort(403);
        }
        $notification->markAsRead();
        return back();
    }
    public function readAllNotifications()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    }
    public function index(Request $request): View
    {
        // Month filter — defaults to current month
        if ($request->filled('month')) {
            $from = Carbon::parse($request->month)->startOfMonth();
            $to = Carbon::parse($request->month)->endOfMonth();
        } else {
            $from = Carbon::now()->startOfMonth();
            $to = Carbon::now()->endOfMonth();
        }
        $selectedMonth = $from->format('Y-m');
        // Courses active in this month
        $courseQuery = ICTCourse::where('start_date', '<=', $to)->where('end_date', '>=', $from);
        $totalCourses = $courseQuery->count();
        $pendingCourses = (clone $courseQuery)->where('status', 'draft')->count();
        // Revenue — payments made during this month
        $totalRevenue = ICTPayments::whereBetween('created_at', [$from, $to])->sum('amount');
        // Compare vs previous month
        $prevFrom = $from->copy()->subMonth()->startOfMonth();
        $prevTo = $from->copy()->subMonth()->endOfMonth();
        $prevRevenue = ICTPayments::whereBetween('created_at', [$prevFrom, $prevTo])->sum('amount');
        $revenueChange = $totalRevenue - $prevRevenue;
        // ── Students registered this month ──────────────────────────────────
        // FIX: previously this counted only students whose ACCOUNT was created
        // this month (User::created_at). That missed existing students who
        // were enrolled into a NEW course this month by staff. Now we count
        // distinct students who have at least one enrollment ENROLLED this
        // month (via enrolled_at), regardless of when their account was made.
        $totalStudents = ICTCourseEnrollments::whereBetween('enrolled_at', [$from, $to])
            ->whereHas('student', fn($q) => $q->where('role', 'student')->whereNull('document'))
            ->distinct('student_id')
            ->count('student_id');
        // Instructors registered this month
        $totalInstructors = User::where('role', 'instructor')
            ->where('document', '!=', '')
            ->whereBetween('created_at', [$from, $to])
            ->count();
        // Instructors list
        $newInstructorsList = User::where('role', 'instructor')
            ->where('document', '!=', '')
            ->whereBetween('created_at', [$from, $to])
            ->with(['courses' => fn($q) => $q->withCount('enrollments')])
            ->take(8)
            ->get()
            ->map(
                fn($instructor) => [
                    'name' => $instructor->name,
                    'image' => $instructor->image === 'no-img.jpg' ? asset('/default-images/user/both.jpg') : asset($instructor->image),
                    'course_count' => $instructor->courses->count(),
                    'student_count' => $instructor->courses->sum('enrollments_count'),
                ],
            );
        // ── Students list (for quick-view modal) ────────────────────────────
        // FIX: switched from filtering on User::created_at to filtering on
        // whether the student has an Enrollment created this month. This
        // surfaces existing students who registered for a new course this
        // month, not just brand-new accounts. The eager-loaded `enrollments`
        // relation is also constrained to this month so the modal only shows
        // the course(s) they registered for in the selected period, not their
        // entire enrollment history.
        $newStudentsList = User::where('role', 'student')
            ->whereNull('document')
            ->whereHas('enrollments', function ($q) use ($from, $to) {
                $q->whereBetween('enrolled_at', [$from, $to]);
            })
            ->with(['enrollments' => function ($q) use ($from, $to) {
                $q->whereBetween('enrolled_at', [$from, $to])
                    ->with('course.instructor');
            }])
            ->get()
            ->sortByDesc(fn($student) => $student->enrollments->max('enrolled_at'))
            ->values()
            ->map(
                fn($student) => [
                    'id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'phone' => $student->phone ?? '-',
                    'image' => $student->image && $student->image !== 'no-img.jpg'
                        ? asset($student->image)
                        : asset('/default-images/user/both.jpg'),
                    // Reflects the enrollment date for this month, not the
                    // (possibly much older) account creation date.
                    'registered' => optional($student->enrollments->max('enrolled_at'))->format('M d, Y'),
                    'courses' => $student->enrollments
                        ->filter(fn($e) => $e->course)
                        ->map(fn($e) => [
                            'id' => $e->course->id,
                            'title' => $e->course->title,
                            'thumbnail' => $e->course->thumbnail
                                ? asset($e->course->thumbnail)
                                : asset('/default-images/staff/no-course-img.png'),
                            'teacher' => $e->course->instructor?->name ?? 'N/A',
                            'teacher_image' => $e->course->instructor?->image === 'no-img.jpg'
                                ? asset('/default-images/user/both.jpg')
                                : asset($e->course->instructor?->image ?? '/default-images/user/both.jpg'),
                            'status' => $e->course->status, // 'active' | 'inactive' | 'draft'
                        ])
                        ->values(),
                ],
            );
        // Recent courses active in this month
        $recentCourses = ICTCourse::with('instructor')->where('start_date', '<=', $to)->where('end_date', '>=', $from)->latest('start_date')->take(8)->get()->map(
            fn($course) => [
                'id' => $course->id,
                'title' => $course->title,
                'thumbnail' => $course->thumbnail ? asset($course->thumbnail) : asset('default-images/staff/no-course-img.png'),
                'instructor_name' => $course->instructor?->name ?? 'N/A',
                'instructor_image' => $course->instructor?->image === 'no-img.jpg' ? asset('/default-images/user/both.jpg') : asset($course->instructor?->image ?? '/default-images/user/both.jpg'),
            ],
        );
        // Activity
        $activities = auth('admin')
            ->user()
            ->notifications()
            ->whereBetween('created_at', [$from, $to])
            ->latest()
            ->take(5)
            ->get()
            ->map(
                fn($n) => [
                    'title' => $n->data['title'],
                    'message' => $n->data['message'],
                    'image' => $n->data['teacher_image'] ?? ($n->data['admin_image'] ?? asset('/default-images/user/both.jpg')),
                    'time' => $n->created_at->diffForHumans(),
                    'is_read' => !is_null($n->read_at),
                ],
            );
        // Today's courses — active courses that span today
        $todaysCourses = ICTCourse::with(['instructor', 'schedule'])
            ->withCount('enrollments')
            ->whereDate('start_date', '<=', Carbon::today())
            ->whereDate('end_date', '>=', Carbon::today())
            ->where('status', 'active')
            ->latest('start_date')
            ->get()
            ->map(
                fn($course) => [
                    'id' => $course->id,
                    'title' => $course->title,
                    'khmer_title' => $course->khmer_title,
                    'thumbnail' => $course->thumbnail ? asset($course->thumbnail) : asset('default-images/staff/no-course-img.png'),
                    'instructor_name' => $course->instructor?->name ?? 'N/A',
                    'instructor_image' => $course->instructor?->image === 'no-img.jpg' ? asset('/default-images/user/both.jpg') : asset($course->instructor?->image ?? '/default-images/user/both.jpg'),
                    'start_date' => $course->start_date,
                    'end_date' => $course->end_date,
                    'duration' => $course->duration,
                    'status' => $course->status,
                    'enrollments_count' => $course->enrollments_count,
                    'price' => $course->price,
                    // Prorated by each invoice line item's share of its invoice
                    // total, matching RealTimeCoursesController@realtimeIndex — a
                    // plain $course->payments()->sum('amount') only counts invoices
                    // where this course is the invoice's single primary course_id,
                    // so it misses (or overcounts) courses that share an invoice
                    // with other courses.
                    'total_revenue' => DB::table('i_c_t_invoice_items')
                        ->join('i_c_t_invoices', 'i_c_t_invoice_items.invoice_id', '=', 'i_c_t_invoices.id')
                        ->join('i_c_t_payments', 'i_c_t_invoices.id', '=', 'i_c_t_payments.invoice_id')
                        ->where('i_c_t_invoice_items.course_id', $course->id)
                        ->selectRaw('COALESCE(SUM(i_c_t_payments.amount * (i_c_t_invoice_items.total / NULLIF(i_c_t_invoices.total_amount, 0))), 0) as total')
                        ->value('total'),
                    'schedule_days' => $course->schedule?->short_days,
                    'schedule_shift' => $course->schedule?->shift_label,
                    'schedule_time' => $course->schedule?->formatted_time,
                ],
            );
        $data = [
            'page_title' => 'ICT | ADMIN | DASHBOARD',
            'selected_month' => $selectedMonth,
            'total_revenue' => number_format($totalRevenue, 2),
            'change' => number_format(abs($revenueChange), 2),
            'is_up' => $revenueChange >= 0,
            'total_courses' => number_format($totalCourses),
            'pending_courses' => $pendingCourses,
            'total_students' => number_format($totalStudents),
            'new_students' => $totalStudents,
            'total_instructors' => number_format($totalInstructors),
            'new_instructors' => $totalInstructors,
            'new_instructors_list' => $newInstructorsList,
            'recent_courses' => $recentCourses,
            'activities' => $activities,
            'todays_courses' => $todaysCourses,
            'new_students_list' => $newStudentsList,
        ];
        return view('admin.pages.dashboard', $data);
    }
}
