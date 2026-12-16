<?php
namespace App\Http\Controllers\Frontend\Staff;
use App\Http\Controllers\Controller;
use App\Models\ICTCourse;
use App\Models\TeacherAttendances;
use Illuminate\Http\Request;
class TecherAttendancesController extends Controller
{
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
}
