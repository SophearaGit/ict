<?php
namespace App\Http\Controllers\Frontend\Staff;
use App\Http\Controllers\Controller;
use App\Models\ICTCourse;
use App\Models\TeacherAttendances;
use App\Services\Course\CourseDetailService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
class TecherAttendancesController extends Controller
{
    /**
     * Full-page, single-screen view for managing one course's teacher
     * attendance — the same table/data as the "Teacher's Attendance" tab
     * on the course detail page, just given a whole page instead of a
     * tab, for staff who want more room to work (filter, duplicate,
     * delete, save) without the rest of the course detail page around it.
     */
    public function manage(Request $request, ICTCourse $course, CourseDetailService $service): View
    {
        return view(
            'frontend.staff.pages.course-management.course-detail.teacher-attendance-manage',
            $service->getData($course, $request)
        );
    }

    public function update(Request $request)
    {
        $courseId = $request->course_id;
        $teacherId = $request->teacher_id;
        $scheduleId = $request->schedule_id;
        // Guard — block submission if course is already completed
        $course = ICTCourse::find($courseId);
        if (!$course || $course->status !== 'active') {
            return back()->with('error', 'This course is already completed and no longer accepts attendance.');
        }
        // Rows missing Time In/Out used to be silently dropped here —
        // the request still came back with 'success' regardless, so a
        // staff member filling in the new row's note or late minutes but
        // forgetting the times would see "Attendance saved successfully!"
        // while nothing was actually written, then get the exact same
        // blank "NEW" row back on reload. Looked exactly like "I can't
        // add more attendance" / "my note won't save". Now any row the
        // staff actually touched (an existing row, or a note/late-minutes
        // entry) still gets skipped if times are missing, but we tell
        // them which row and why instead of lying about success.
        $incompleteRows = [];
        foreach ($request->attendances as $index => $attendance) {
            if (
                empty($attendance['start_time']) ||
                empty($attendance['end_time'])
            ) {
                $touched = !empty($attendance['id'])
                    || trim((string) ($attendance['late_reason'] ?? '')) !== ''
                    || (int) ($attendance['late_minutes'] ?? 0) > 0;
                if ($touched) {
                    $incompleteRows[] = $index + 1;
                }
                continue;
            }
            if (!empty($attendance['id'])) {
                TeacherAttendances::where('id', $attendance['id'])
                    ->update([
                        'date' => $attendance['date'],
                        'start_time' => $attendance['start_time'],
                        'end_time' => $attendance['end_time'],
                        'total_hours' => $attendance['total_hours'],
                        'actual_hours' => $attendance['actual_hours'],
                        'room' => $attendance['room'] ?? null,
                        'status' => 'present',
                        'late_minutes' => $attendance['late_minutes'] ?? 0,
                        'late_reason' => $attendance['late_reason'] ?? null,
                        'course_id' => $courseId,
                        'teacher_id' => $teacherId,
                        'schedule_id' => $scheduleId,
                    ]);
            } else {
                TeacherAttendances::create([
                    'date' => $attendance['date'],
                    'start_time' => $attendance['start_time'],
                    'end_time' => $attendance['end_time'],
                    'total_hours' => $attendance['total_hours'],
                    'actual_hours' => $attendance['actual_hours'],
                    'room' => $attendance['room'] ?? null,
                    'status' => 'present',
                    'late_minutes' => $attendance['late_minutes'] ?? 0,
                    'late_reason' => $attendance['late_reason'] ?? null,
                    'course_id' => $courseId,
                    'teacher_id' => $teacherId,
                    'schedule_id' => $scheduleId,
                ]);
            }
        }
        if (!empty($incompleteRows)) {
            $label = count($incompleteRows) > 1 ? 'Rows' : 'Row';
            return back()->with(
                'error',
                "{$label} " . implode(', ', $incompleteRows) . ' need(s) both Time In and Time Out before they can be saved — nothing in ' . (count($incompleteRows) > 1 ? 'those rows' : 'that row') . ' was saved.'
            );
        }
        return back()->with('success', 'Attendance saved successfully!');
    }

    /**
     * Delete a single teacher attendance record.
     *
     * Validation:
     *  - The record must exist (handled by implicit route-model binding —
     *    a bad/old id 404s automatically instead of silently no-op'ing).
     *  - Its course must still be active. Once a course is completed its
     *    attendance history is locked, same rule as update() above, so
     *    staff can't quietly rewrite the record after the fact.
     */
    public function destroy(TeacherAttendances $attendance)
    {
        $course = $attendance->course;
        if (!$course || $course->status !== 'active') {
            return response()->json([
                'message' => 'This course is already completed — its attendance history can no longer be changed.',
            ], 409);
        }
        $attendance->delete();
        return response()->json([
            'message' => 'Attendance record deleted successfully.',
        ]);
    }
}
