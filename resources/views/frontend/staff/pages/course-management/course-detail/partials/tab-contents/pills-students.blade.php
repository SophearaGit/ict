<div class="tab-pane fade" id="pills-students" role="tabpanel" aria-labelledby="pills-students-tab" tabindex="0">
    {{-- ── TOP BAR ── --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h4 class="mb-0">
            Students
            <span class="badge text-bg-secondary fs-2 rounded-4 py-1 px-2 ms-1">
                {{ $course->students->count() }}
            </span>
        </h4>
        <div class="d-flex align-items-center gap-2">
            {{-- Select All --}}
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" id="selectAllStudents">
                <label class="form-check-label fs-3 text-muted" for="selectAllStudents">
                    All
                </label>
            </div>
        </div>
    </div>

    {{-- ── BULK ACTION TOOLBAR (appears when ≥1 checked) ── --}}
    <div id="bulkActionBar" class="d-none mb-3">
        <div class="d-flex align-items-center flex-wrap gap-2 p-3 rounded-3 border border-primary bg-light-primary">
            <span class="fw-semibold fs-3 text-primary me-1">
                <i class="ti ti-users me-1"></i>
                <span id="selectedCount">0</span> selected
            </span>
            <div class="vr mx-1"></div>
            {{-- Print --}}
            <button type="button" id="printCertificatesBtn" class="btn btn-sm btn-outline-primary">
                <span class="btn-default-state">
                    <i class="ti ti-certificate me-1"></i> Print Certificate
                </span>
                <span class="btn-loading-state d-none">
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Generating...
                </span>
            </button>
            {{-- Move --}}
            <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal"
                data-bs-target="#moveCourseModal">
                <i class="ti ti-arrow-right me-1"></i> Move to Course
            </button>
            {{-- Remove --}}
            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                data-bs-target="#removeStudentModal">
                <i class="ti ti-user-minus me-1"></i> Remove
            </button>
            {{-- Clear selection --}}
            <button type="button" id="clearSelection" class="btn btn-sm btn-link text-muted ms-auto p-0">
                <i class="ti ti-x fs-4"></i>
            </button>
        </div>
    </div>

    {{-- ── STUDENT CARDS ── --}}
    <div class="row">
        @forelse ($course->students as $student)
            <div class="col-sm-6 col-lg-4">
                <div class="card hover-img position-relative student-card" data-student-id="{{ $student->id }}"
                    data-name="{{ $student->name }}" data-khmer-name="{{ $student->khmer_name }}"
                    data-email="{{ $student->email }}" data-phone="{{ $student->phone }}"
                    data-alternate-phone="{{ $student->alternate_phone }}" data-gender="{{ $student->gender }}"
                    data-dob="{{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('Y-m-d') : '' }}">
                    {{-- Quick edit --}}
                    <button type="button"
                        class="btn btn-sm btn-light-primary rounded-circle p-0 d-flex align-items-center justify-content-center quick-edit-student-btn position-absolute top-0 start-0 m-2"
                        style="width:28px;height:28px;z-index:2;" title="Quick edit">
                        <i class="ti ti-pencil fs-4"></i>
                    </button>
                    {{-- Checkbox --}}
                    <div class="form-check position-absolute top-0 end-0 m-2" style="z-index:2;">
                        <input class="form-check-input student-checkbox" type="checkbox" value="{{ $student->id }}"
                            data-name="{{ $student->name }}">
                    </div>
                    {{-- Selected overlay --}}
                    <div class="selected-overlay position-absolute top-0 start-0 w-100 h-100 d-none"
                        style="background:rgba(var(--bs-primary-rgb),0.06); border:2px solid var(--bs-primary); border-radius: inherit; pointer-events:none; z-index:1;">
                    </div>
                    <div class="card-body p-4 text-center border-bottom">
                        <img src="{{ asset($student->image == 'no-img.jpg' ? 'default-images/user/both.jpg' : $student->image) }}"
                            alt="{{ $student->name }}" class="rounded-circle mb-3" width="80" height="80"
                            style="object-fit:cover;">
                        <h5 class="fw-semibold mb-0 text-capitalize">
                            {{ Str::limit($student->name, 20) }}
                        </h5>
                        <span class="text-dark fs-2">
                            {{ $student->email }}
                        </span>
                    </div>
                    <ul class="px-2 py-2 bg-light list-unstyled d-flex align-items-center justify-content-center mb-0">
                        <li>
                            <a class="text-primary d-flex align-items-center justify-content-center p-2 fs-5 rounded-circle fw-semibold"
                                href="{{ $student->facebook ? $student->facebook : 'javascript:void(0)' }}"
                                target="_blank">
                                <i class="ti ti-brand-facebook"></i>
                            </a>
                        </li>
                        <li>
                            <a class="text-danger d-flex align-items-center justify-content-center p-2 fs-5 rounded-circle fw-semibold"
                                href="{{ $student->instagram ? $student->instagram : 'javascript:void(0)' }}"
                                target="_blank">
                                <i class="ti ti-brand-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a class="text-info d-flex align-items-center justify-content-center p-2 fs-5 rounded-circle fw-semibold"
                                href="{{ $student->github ? $student->github : 'javascript:void(0)' }}"
                                target="_blank">
                                <i class="ti ti-brand-github"></i>
                            </a>
                        </li>
                        <li>
                            <a class="text-secondary d-flex align-items-center justify-content-center p-2 fs-5 rounded-circle fw-semibold"
                                href="{{ $student->x ? $student->x : 'javascript:void(0)' }}" target="_blank">
                                <i class="ti ti-brand-twitter"></i>
                            </a>
                        </li>
                        <li>
                            <a class="text-success d-flex align-items-center justify-content-center p-2 fs-5 rounded-circle fw-semibold"
                                href="{{ route('staff.courses.student.invoice', ['course' => $course->id, 'student' => $student->id]) }}"
                                title="View Invoice & Payments">
                                <i class="ti ti-file-invoice"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="ti ti-users fs-1 text-muted d-block mb-2"></i>
                        <h5 class="mb-0 text-muted">No students enrolled in this course.</h5>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- ══════════════════════════════════════════
         QUICK EDIT STUDENT MODAL
    ══════════════════════════════════════════ --}}
    <div class="modal fade" id="qeStudentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="qeStudentForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="ti ti-user-edit me-1"></i> Quick Edit Student
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" id="qeStudentName" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Full Name (Khmer)</label>
                                <input type="text" name="khmer_name" id="qeStudentKhmerName" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" id="qeStudentEmail" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date of Birth</label>
                                <input type="text" name="dob" id="qeStudentDob" class="form-control" autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender</label>
                                <select name="gender" id="qeStudentGender" class="form-select" required>
                                    <option value="">Select gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" id="qeStudentPhone" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Alternate Phone</label>
                                <input type="text" name="alternate_phone" id="qeStudentAlternatePhone" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="qeStudentSubmitBtn">
                            <span class="btn-default-state">Save Changes</span>
                            <span class="btn-loading-state d-none">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                Saving...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         PRICE DIFFERENCE CONFIRMATION MODAL
    ══════════════════════════════════════════ --}}
    <div class="modal fade" id="priceDiffModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title text-warning">
                        <i class="ti ti-coins me-2"></i>Price difference
                    </h5>
                </div>
                <div class="modal-body">
                    <p class="fs-3 text-muted mb-2">
                        The destination course costs more.
                    </p>
                    <div class="d-flex align-items-center justify-content-between bg-light rounded p-2 mb-3">
                        <span class="fs-3 text-muted">Current price</span>
                        <span class="fw-semibold text-dark" id="currentPriceDisplay">$0</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between bg-light rounded p-2 mb-3">
                        <span class="fs-3 text-muted">New price</span>
                        <span class="fw-semibold text-dark" id="newPriceDisplay">$0</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between rounded p-2 mb-1"
                        style="background: rgba(var(--bs-warning-rgb), 0.12);">
                        <span class="fs-3 fw-semibold text-warning">Difference</span>
                        <span class="fw-semibold text-warning" id="diffDisplay">$0</span>
                    </div>
                    <p class="fs-3 text-muted mt-3 mb-0">
                        Do you want to charge the student for the difference?
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0 d-flex gap-2">
                    <button type="button" class="btn btn-light btn-sm flex-fill" id="priceDiffCancel">
                        <i class="ti ti-x me-1"></i> Cancel
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" id="priceDiffNo">
                        No, just move
                    </button>
                    <button type="button" class="btn btn-warning btn-sm flex-fill text-white" id="priceDiffYes">
                        <i class="ti ti-coins me-1"></i> Yes, charge
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         MOVE TO COURSE MODAL
    ══════════════════════════════════════════ --}}
    <div class="modal fade" id="moveCourseModal" tabindex="-1" aria-labelledby="moveCourseModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                            style="width:44px; height:44px; background: rgba(var(--bs-warning-rgb), .12);">
                            <i class="ti ti-arrow-right fs-4 text-warning"></i>
                        </span>
                        <div>
                            <h5 class="modal-title mb-0" id="moveCourseModalLabel">Move students</h5>
                            <p class="text-muted fs-3 mb-0">Transfer enrollment to a different course</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('staff.courses.move-student', $course->id) }}" id="moveForm">
                    @csrf
                    <input type="hidden" name="charge_difference" id="chargeDifferenceInput" value="0">
                    <div class="modal-body pt-3">
                        {{-- FROM --}}
                        <div class="d-flex align-items-center gap-2 mb-3 p-2 rounded-3 bg-light">
                            <i class="ti ti-school fs-4 text-muted"></i>
                            <span class="fs-3 text-muted">Moving from</span>
                            <span class="fw-semibold fs-3 text-dark">{{ $course->title }}</span>
                        </div>

                        {{-- Selected student chips --}}
                        <label class="form-label fw-semibold fs-3 text-muted mb-2">
                            <span id="moveStudentCount">0</span> student(s) selected
                        </label>
                        <div id="moveStudentNames" class="d-flex flex-wrap gap-1 p-2 mb-3 rounded-3 border"
                            style="max-height:120px; overflow-y:auto;"></div>
                        {{-- Hidden student_ids[] inputs injected by JS --}}
                        <div id="moveStudentInputs"></div>

                        <hr class="my-3 opacity-25">

                        {{-- DESTINATION --}}
                        <label class="form-label fw-semibold" for="targetCourseTrigger">
                            <i class="ti ti-map-pin-2 me-1 text-warning"></i> Destination course
                        </label>

                        {{-- No available courses notice (hidden by default) --}}
                        <div id="noCoursesNotice"
                            class="alert alert-warning d-flex align-items-start gap-2 fs-3 py-2 d-none">
                            <i class="ti ti-info-circle fs-5 mt-1 flex-shrink-0"></i>
                            <span>All available courses are already enrolled by the selected student(s).</span>
                        </div>

                        @php
                            // Same rich card data the "Select Courses" picker on Student
                            // Registration uses (title/schedule/teacher/enrollment/date),
                            // computed here so the Move modal's destination picker can look
                            // and behave the same way instead of a plain <select> dropdown.
                            $destCourseMeta = function ($c) {
                                $schedule = $c->schedule;
                                $scheduleText = '';
                                if ($schedule) {
                                    $days = collect(explode('-', $schedule->study_day))->map(fn($d) => ucfirst($d))->implode(' • ');
                                    $shift = ucfirst($schedule->shift);
                                    $start = \Carbon\Carbon::parse($schedule->start_time)->format('g:i');
                                    $end = \Carbon\Carbon::parse($schedule->end_time)->format('g:i A');
                                    $scheduleText = "{$days} · {$shift} ({$start}–{$end})";
                                }
                                $isOpen = $c->status === 'active';
                                $dateLabel = $isOpen ? 'Starts' : 'Started';
                                $dateText = $c->start_date ? "{$dateLabel} " . $c->start_date->format('M j, Y') : '';
                                $teacherName = $c->instructor->name ?? 'No Teacher Assigned';
                                $teacherImage = ($c->instructor && $c->instructor->image && $c->instructor->image !== 'no-img.jpg')
                                    ? asset($c->instructor->image)
                                    : asset('/default-images/user/both.jpg');
                                $enrolledCount = $c->students_count ?? 0;
                                $hasCapacity = (bool) $c->capacity;
                                $capacityText = $hasCapacity
                                    ? "{$enrolledCount} / {$c->capacity} enrolled"
                                    : \Illuminate\Support\Str::plural('student', $enrolledCount) . ' enrolled';
                                $enrollPercent = $hasCapacity ? (int) min(100, round(($enrolledCount / max(1, $c->capacity)) * 100)) : 0;
                                $isFull = $hasCapacity && $enrolledCount >= $c->capacity;
                                return compact('scheduleText', 'dateText', 'teacherName', 'teacherImage', 'capacityText', 'hasCapacity', 'enrollPercent', 'isFull');
                            };
                            $destCourses = \App\Models\ICTCourse::with(['schedule', 'instructor'])->withCount('students')->where('id', '!=', $course->id)->where('status', '!=', 'draft')->orderBy('title')->get();
                        @endphp

                        {{-- Hidden native select — stays the real form field; every
                             existing handler (enrollment filter, price preview, submit
                             guard) keeps reading/writing it untouched. The card picker
                             below is just a nicer way to set its value. --}}
                        <select name="target_course_id" id="targetCourseSelect" class="form-select d-none">
                            <option value="">— Choose course —</option>
                            @foreach ($destCourses as $c)
                                @php($m = $destCourseMeta($c))
                                <option value="{{ $c->id }}" data-price="{{ $c->price }}" data-title="{{ $c->title }}"
                                    data-schedule="{{ $m['scheduleText'] }}" data-date="{{ $m['dateText'] }}"
                                    data-status="{{ $c->status }}" data-teacher-name="{{ $m['teacherName'] }}"
                                    data-teacher-image="{{ $m['teacherImage'] }}" data-capacity-text="{{ $m['capacityText'] }}"
                                    data-has-capacity="{{ $m['hasCapacity'] ? '1' : '0' }}"
                                    data-enroll-percent="{{ $m['enrollPercent'] }}" data-enroll-full="{{ $m['isFull'] ? '1' : '0' }}">
                                    {{ $c->title }} (${{ number_format($c->price, 2) }})
                                </option>
                            @endforeach
                        </select>

                        {{-- Styled trigger that opens the card picker --}}
                        <button type="button" class="dest-course-trigger" id="targetCourseTrigger">
                            <span id="targetCourseTriggerLabel">— Choose course —</span>
                            <i class="ti ti-chevron-down"></i>
                        </button>

                        {{-- Live price preview --}}
                        <div id="movePricePreview" class="d-none mt-3 p-3 rounded-3"
                            style="background: rgba(var(--bs-warning-rgb), .08);">
                            <div class="d-flex align-items-center justify-content-between fs-3">
                                <span class="text-muted">New course price</span>
                                <span class="fw-semibold text-dark" id="movePreviewPrice">$0.00</span>
                            </div>
                            <div id="movePreviewDiffRow"
                                class="d-flex align-items-center justify-content-between fs-3 mt-1 d-none">
                                <span class="text-warning">
                                    <i class="ti ti-alert-triangle me-1"></i>Price difference per student
                                </span>
                                <span class="fw-semibold text-warning" id="movePreviewDiff">+$0.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="moveSubmitBtn" class="btn btn-warning text-white">
                            <i class="ti ti-arrow-right me-1"></i> Move student(s)
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ══════════════════════════════════════════
             DESTINATION COURSE PICKER
             Same card-grid look as the "Select Courses" picker on Student
             Registration (search box, Open/Closed groups, teacher +
             schedule + enrollment on each card), but single-pick: clicking
             a card sets #targetCourseSelect's value and closes
             immediately, the same way the registration page's single-pick
             student picker works.

             IMPORTANT: this lives INSIDE #moveCourseModal (a sibling of
             .modal-dialog, not a page-level sibling of the modal itself),
             because Bootstrap's modal focus-trap watches document-wide
             focus events and yanks focus back inside .modal-content
             whenever it lands on an element the trap doesn't consider
             "inside" the modal — which is anything outside
             #moveCourseModal's own DOM subtree. Placed outside, the
             search input below could never actually receive keyboard
             focus while Move Students was open. ── --}}
        <div class="course-modal-backdrop d-none" id="destCourseModalBackdrop">
            <div class="course-modal" role="dialog" aria-modal="true" aria-labelledby="destCourseModalTitle">
                <div class="course-modal-header">
                    <div>
                        <h5 id="destCourseModalTitle">Select Destination Course</h5>
                        <p>Choose which course to move the selected student(s) into</p>
                    </div>
                    <button type="button" class="course-modal-close" id="destCourseModalClose" aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                <div class="course-modal-search">
                    <i class="ti ti-search"></i>
                    <input type="text" id="destCourseModalSearch" placeholder="Search by course, schedule, or date…"
                        autocomplete="off">
                </div>
                <div class="course-modal-body" id="destCourseModalBody"></div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         REMOVE STUDENT MODAL
    ══════════════════════════════════════════ --}}
    <div class="modal fade" id="removeStudentModal" tabindex="-1" aria-labelledby="removeStudentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title text-danger" id="removeStudentModalLabel">
                        <i class="ti ti-alert-triangle me-2"></i>Remove students from course
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('staff.courses.remove-student', $course->id) }}"
                    id="removeForm">
                    @csrf
                    <div class="modal-body">
                        <p class="text-muted fs-3 mb-1">
                            The following students will be removed from
                            <strong class="text-dark">{{ $course->title }}</strong>:
                        </p>
                        <div id="removeStudentNames" class="mb-3 d-flex flex-wrap gap-1"></div>
                        {{-- Hidden student_ids[] inputs injected by JS --}}
                        <div id="removeStudentInputs"></div>
                        <div class="alert alert-danger d-flex align-items-start gap-2 py-2 fs-3 mb-0">
                            <i class="ti ti-info-circle fs-5 mt-1 flex-shrink-0"></i>
                            <span>This action cannot be undone. Attendance records will remain intact.</span>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="ti ti-trash me-1"></i> Yes, remove
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════
     BULK ACTION SCRIPTS
══════════════════════════════════════════ --}}
@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        /* ══════════════════════════════════════════════════════════
           Destination course picker — same card-grid look as the
           "Select Courses" picker on Student Registration (copied
           class-for-class from that page so both stay visually
           identical without a shared partial to keep in sync).
        ══════════════════════════════════════════════════════════ */
        .dest-course-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            padding: .575rem .9rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #212529;
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            cursor: pointer;
            text-align: left;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }
        .dest-course-trigger:hover {
            border-color: #adb5bd;
        }
        .dest-course-trigger:focus {
            outline: none;
            border-color: #86b7fe;
            box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .15);
        }
        .dest-course-trigger i {
            color: #6c757d;
            flex-shrink: 0;
        }
        .course-opt-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: .5rem;
        }
        .course-opt-title {
            font-size: .85rem;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.3;
        }
        .course-opt-price {
            font-family: 'DM Mono', monospace;
            font-size: .76rem;
            font-weight: 600;
            color: #0369a1;
            background: #e0f2fe;
            padding: .1rem .55rem;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .course-opt-meta {
            font-size: .72rem;
            color: #64748b;
            margin-top: .3rem;
            display: flex;
            align-items: center;
            gap: .3rem;
        }
        .cm-teacher {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-top: .55rem;
            padding-top: .55rem;
            border-top: 1px solid #f1f5f9;
        }
        .cm-teacher-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            border: 1.5px solid #fff;
            box-shadow: 0 0 0 1.5px #e2e8f0;
        }
        .cm-teacher-name {
            font-size: .74rem;
            color: #334155;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cm-teacher.is-unassigned .cm-teacher-name {
            color: #94a3b8;
            font-weight: 500;
            font-style: italic;
        }
        .cm-meter {
            margin-top: .5rem;
        }
        .cm-meter-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            font-size: .71rem;
            color: #64748b;
            margin-bottom: .3rem;
        }
        .cm-meter-label {
            display: flex;
            align-items: center;
            gap: .3rem;
        }
        .cm-meter-count {
            font-family: 'DM Mono', monospace;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
        }
        .cm-meter-track {
            height: 6px;
            border-radius: 999px;
            background: #eef2f6;
            overflow: hidden;
        }
        .cm-meter-fill {
            height: 100%;
            border-radius: 999px;
            background: #0ea5e9;
        }
        .cm-meter-fill.is-full {
            background: #f59e0b;
        }
        .cm-enroll-text {
            font-size: .72rem;
            color: #64748b;
            margin-top: .5rem;
            display: flex;
            align-items: center;
            gap: .3rem;
        }
        .course-opt-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: .4rem;
        }
        .course-opt-date {
            font-size: .7rem;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: .3rem;
        }
        .course-opt-status {
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            padding: .15rem .55rem;
            border-radius: 999px;
        }
        .course-opt-status.is-open {
            background: #dcfce7;
            color: #16a34a;
        }
        .course-opt-status.is-closed {
            background: #fee2e2;
            color: #dc2626;
        }
        .course-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .55);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 24px;
        }
        .course-modal {
            background: #fff;
            border-radius: 22px;
            width: 100%;
            max-width: 1240px;
            max-height: 85vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 30px 80px rgba(15, 23, 42, .35);
            overflow: hidden;
            font-family: 'DM Sans', sans-serif;
        }
        .course-modal-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.5rem 1.75rem 1.1rem;
            border-bottom: 1px solid #f1f3f5;
            flex-shrink: 0;
        }
        .course-modal-header h5 {
            margin: 0 0 .2rem;
            font-size: 1.1rem;
            font-weight: 700;
            color: #0f172a;
        }
        .course-modal-header p {
            margin: 0;
            font-size: .8rem;
            color: #94a3b8;
        }
        .course-modal-close {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: none;
            background: #f1f5f9;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background .15s, color .15s;
            flex-shrink: 0;
            font-size: 1rem;
        }
        .course-modal-close:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
        .course-modal-search {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin: 1.1rem 1.75rem 0;
            padding: .75rem 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
            flex-shrink: 0;
        }
        .course-modal-search:focus-within {
            border-color: #0ea5e9;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, .1);
        }
        .course-modal-search i {
            color: #94a3b8;
        }
        .course-modal-search input {
            border: none;
            background: transparent;
            outline: none;
            flex: 1;
            font-size: .9rem;
            font-family: 'DM Sans', sans-serif;
            color: #0f172a;
        }
        .course-modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 1.1rem 1.75rem 1.5rem;
        }
        .cm-group-label {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: #0ea5e9;
            margin: 1.4rem 0 .65rem;
        }
        .cm-group-label:first-child {
            margin-top: 0;
        }
        .cm-group-label.is-closed {
            color: #dc2626;
        }
        .cm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: .75rem;
        }
        .cm-empty {
            text-align: center;
            padding: 2.5rem 1rem;
            color: #94a3b8;
            font-size: .85rem;
        }
        .cm-card {
            position: relative;
            border: 1.5px solid #e8edf3;
            border-radius: 16px;
            padding: 1rem 1.1rem;
            cursor: pointer;
            transition: border-color .15s, background .15s, box-shadow .15s, transform .15s;
            background: #fff;
        }
        .cm-card:hover {
            border-color: #38bdf8;
            box-shadow: 0 8px 22px rgba(15, 23, 42, .07);
            transform: translateY(-1px);
        }
        .cm-card.is-selected {
            border-color: #0ea5e9;
            background: #f0f9ff;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, .12);
        }
        .cm-card.is-selected:hover {
            transform: none;
        }
        .cm-card.is-closed.is-selected {
            border-color: #dc2626;
            background: #fef2f2;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, .1);
        }
        .cm-card .course-opt-row {
            padding-right: 1.85rem;
        }
        .cm-check {
            position: absolute;
            right: .9rem;
            top: 1rem;
            width: 20px;
            height: 20px;
            border-radius: 6px;
            border: 2px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            color: #fff;
            font-size: 12px;
            transition: all .15s;
            flex-shrink: 0;
        }
        .cm-card.is-selected .cm-check {
            background: #0ea5e9;
            border-color: #0ea5e9;
        }
        .cm-card.is-closed.is-selected .cm-check {
            background: #dc2626;
            border-color: #dc2626;
        }
        .cm-check i {
            opacity: 0;
            transform: scale(.6);
            transition: all .12s;
        }
        .cm-card.is-selected .cm-check i {
            opacity: 1;
            transform: scale(1);
        }
        body.dest-course-modal-open {
            overflow: hidden;
        }
        @media (max-width: 640px) {
            .course-modal-backdrop {
                padding: 0;
            }
            .course-modal {
                max-width: 100%;
                max-height: 100dvh;
                height: 100dvh;
                border-radius: 0;
            }
            .cm-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Enrollment map: { studentId: [courseId, courseId, ...], ... }
        const enrollmentMap = @json($enrollmentMap);

        (function() {

            const bar = document.getElementById('bulkActionBar');
            const countLabel = document.getElementById('selectedCount');
            const selectAll = document.getElementById('selectAllStudents');
            const clearBtn = document.getElementById('clearSelection');
            const checkboxes = () => [...document.querySelectorAll('.student-checkbox')];
            const selected = () => checkboxes().filter(cb => cb.checked);

            const currentCoursePrice = {{ (float) $course->price }};

            // ── toolbar visibility ──
            function syncBar() {
                const s = selected();
                const total = checkboxes().length;
                countLabel.textContent = s.length;
                bar.classList.toggle('d-none', s.length === 0);
                selectAll.indeterminate = s.length > 0 && s.length < total;
                selectAll.checked = total > 0 && s.length === total;
            }

            // ── card highlight ──
            function syncCardHighlight(cb) {
                const overlay = cb.closest('.student-card')?.querySelector('.selected-overlay');
                if (overlay) overlay.classList.toggle('d-none', !cb.checked);
            }

            // ── wire checkboxes ──
            document.querySelectorAll('.student-checkbox').forEach(cb => {
                cb.addEventListener('change', function() {
                    syncCardHighlight(this);
                    syncBar();
                });
            });

            selectAll?.addEventListener('change', function() {
                checkboxes().forEach(cb => {
                    cb.checked = this.checked;
                    syncCardHighlight(cb);
                });
                syncBar();
            });

            clearBtn?.addEventListener('click', function() {
                checkboxes().forEach(cb => {
                    cb.checked = false;
                    syncCardHighlight(cb);
                });
                if (selectAll) selectAll.checked = false;
                syncBar();
            });

            // ── populate modals ──
            function populateModal(namesEl, inputsEl) {
                const s = selected();
                namesEl.innerHTML = s.map(cb =>
                    `<span class="badge bg-light-primary text-primary fw-normal fs-2 py-1 px-2">
                        <i class="ti ti-user me-1"></i>${cb.dataset.name ?? cb.value}
                    </span>`
                ).join('');
                inputsEl.innerHTML = s.map(cb =>
                    `<input type="hidden" name="student_ids[]" value="${cb.value}">`
                ).join('');
            }

            // ── filter move dropdown: hide courses where ALL selected students are already enrolled ──
            function filterMoveDropdown() {
                const selectedIds = selected().map(cb => parseInt(cb.value));
                const selectEl = document.getElementById('targetCourseSelect');
                const noCoursesEl = document.getElementById('noCoursesNotice');
                const submitBtn = document.getElementById('moveSubmitBtn');

                let availableCount = 0;

                [...selectEl.options].forEach(opt => {
                    const courseId = parseInt(opt.value);
                    if (!courseId) return; // skip placeholder

                    // A course is blocked only if EVERY selected student is already enrolled in it
                    const allEnrolled = selectedIds.length > 0 && selectedIds.every(studentId =>
                        (enrollmentMap[studentId] ?? []).includes(courseId)
                    );

                    opt.disabled = allEnrolled;
                    opt.style.display = allEnrolled ? 'none' : '';

                    if (!allEnrolled) availableCount++;
                });

                // Reset select2 to reflect hidden options
                $('#targetCourseSelect').val(null).trigger('change');

                // Show warning and disable submit if no courses are available
                const triggerEl = document.getElementById('targetCourseTrigger');
                if (availableCount === 0) {
                    noCoursesEl.classList.remove('d-none');
                    triggerEl?.classList.add('d-none');
                    submitBtn.disabled = true;
                } else {
                    noCoursesEl.classList.add('d-none');
                    triggerEl?.classList.remove('d-none');
                    submitBtn.disabled = false;
                }
            }

            // ── move modal: populate + filter ──
            document.getElementById('moveCourseModal')?.addEventListener('show.bs.modal', function() {
                populateModal(
                    document.getElementById('moveStudentNames'),
                    document.getElementById('moveStudentInputs')
                );
                document.getElementById('moveStudentCount').textContent = selected().length;
                document.getElementById('movePricePreview').classList.add('d-none');
                filterMoveDropdown();
            });

            // ── move modal: live price preview on destination change ──
            $('#targetCourseSelect').on('change', function() {
                const preview = document.getElementById('movePricePreview');
                const diffRow = document.getElementById('movePreviewDiffRow');
                const triggerLabel = document.getElementById('targetCourseTriggerLabel');

                if (!this.value) {
                    preview.classList.add('d-none');
                    if (triggerLabel) triggerLabel.textContent = '— Choose course —';
                    return;
                }

                const chosen = this.options[this.selectedIndex];
                if (triggerLabel) {
                    triggerLabel.textContent = chosen?.dataset.title || chosen?.textContent.trim();
                }
                const newPrice = parseFloat(chosen?.dataset.price ?? 0);
                const diff = newPrice - currentCoursePrice;

                document.getElementById('movePreviewPrice').textContent = '$' + newPrice.toFixed(2);

                if (diff > 0) {
                    document.getElementById('movePreviewDiff').textContent = '+$' + diff.toFixed(2);
                    diffRow.classList.remove('d-none');
                } else {
                    diffRow.classList.add('d-none');
                }

                preview.classList.remove('d-none');
            });

            // ── remove modal: populate ──
            document.getElementById('removeStudentModal')?.addEventListener('show.bs.modal', function() {
                populateModal(
                    document.getElementById('removeStudentNames'),
                    document.getElementById('removeStudentInputs')
                );
            });

            // ── intercept Move form submit → check price difference ──
            document.getElementById('moveForm')?.addEventListener('submit', function(e) {
                const select = document.getElementById('targetCourseSelect');
                if (!select.value) {
                    e.preventDefault();
                    iziToast.warning({
                        title: '',
                        message: 'Please choose a destination course first.',
                        position: 'bottomRight'
                    });
                    return;
                }
                const chosen = select.options[select.selectedIndex];
                const newPrice = parseFloat(chosen?.dataset.price ?? 0);
                const diff = newPrice - currentCoursePrice;

                if (diff > 0) {
                    e.preventDefault();

                    document.getElementById('currentPriceDisplay').textContent = '$' + currentCoursePrice
                        .toFixed(2);
                    document.getElementById('newPriceDisplay').textContent = '$' + newPrice.toFixed(2);
                    document.getElementById('diffDisplay').textContent = '$' + diff.toFixed(2);

                    bootstrap.Modal.getInstance(document.getElementById('moveCourseModal'))?.hide();
                    new bootstrap.Modal(document.getElementById('priceDiffModal')).show();
                }
                // if no price diff, form submits normally with charge_difference = 0
            });

            // ── price diff modal buttons ──
            document.getElementById('priceDiffYes')?.addEventListener('click', function() {
                document.getElementById('chargeDifferenceInput').value = '1';
                bootstrap.Modal.getInstance(document.getElementById('priceDiffModal'))?.hide();
                document.getElementById('moveForm').submit();
            });

            document.getElementById('priceDiffNo')?.addEventListener('click', function() {
                document.getElementById('chargeDifferenceInput').value = '0';
                bootstrap.Modal.getInstance(document.getElementById('priceDiffModal'))?.hide();
                document.getElementById('moveForm').submit();
            });

            document.getElementById('priceDiffCancel')?.addEventListener('click', function() {
                bootstrap.Modal.getInstance(document.getElementById('priceDiffModal'))?.hide();
                new bootstrap.Modal(document.getElementById('moveCourseModal')).show();
            });

            // ── print certificates ──
            document.getElementById('printCertificatesBtn')?.addEventListener('click', function() {
                const s = selected();
                if (s.length === 0) {
                    alert('Please select at least one student.');
                    return;
                }

                const btn = this;
                const defaultState = btn.querySelector('.btn-default-state');
                const loadingState = btn.querySelector('.btn-loading-state');

                btn.disabled = true;
                defaultState.classList.add('d-none');
                loadingState.classList.remove('d-none');

                fetch("{{ route('staff.certificates.print') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            students: s.map(cb => cb.value),
                            course_id: '{{ $course->id }}'
                        })
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('Certificate generation failed (' + res.status + ')');
                        return res.blob();
                    })
                    .then(blob => window.open(window.URL.createObjectURL(blob), '_blank'))
                    .catch(err => {
                        console.error(err);
                        alert('Something went wrong generating the certificate. Please try again.');
                    })
                    .finally(() => {
                        btn.disabled = false;
                        loadingState.classList.add('d-none');
                        defaultState.classList.remove('d-none');
                    });
            });

            // ── quick edit student ──
            const qeStudentModalEl = document.getElementById('qeStudentModal');
            const qeStudentModalInstance = new bootstrap.Modal(qeStudentModalEl);
            const qeStudentFormEl = document.getElementById('qeStudentForm');
            const qeStudentSubmitBtn = document.getElementById('qeStudentSubmitBtn');
            const updateUrlTemplate = "{{ route('staff.student.update', ':id') }}";
            let currentEditStudentId = null;

            const dobPicker = flatpickr('#qeStudentDob', {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'M d, Y',
                maxDate: 'today',
                allowInput: true,
                disableMobile: true,
                onReady: function(selectedDates, dateStr, instance) {
                    instance.altInput.setAttribute('placeholder', 'Select date');
                }
            });

            document.querySelectorAll('.quick-edit-student-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const card = this.closest('.student-card');
                    currentEditStudentId = card.dataset.studentId;

                    document.getElementById('qeStudentName').value = card.dataset.name || '';
                    document.getElementById('qeStudentKhmerName').value = card.dataset.khmerName || '';
                    document.getElementById('qeStudentEmail').value = card.dataset.email || '';
                    document.getElementById('qeStudentPhone').value = card.dataset.phone || '';
                    document.getElementById('qeStudentAlternatePhone').value = card.dataset.alternatePhone || '';
                    document.getElementById('qeStudentGender').value = card.dataset.gender || '';
                    dobPicker.setDate(card.dataset.dob || null, false);

                    qeStudentModalInstance.show();
                });
            });

            qeStudentFormEl.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!currentEditStudentId) return;

                const defaultState = qeStudentSubmitBtn.querySelector('.btn-default-state');
                const loadingState = qeStudentSubmitBtn.querySelector('.btn-loading-state');
                qeStudentSubmitBtn.disabled = true;
                defaultState.classList.add('d-none');
                loadingState.classList.remove('d-none');

                fetch(updateUrlTemplate.replace(':id', currentEditStudentId), {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            name: document.getElementById('qeStudentName').value,
                            khmer_name: document.getElementById('qeStudentKhmerName').value,
                            email: document.getElementById('qeStudentEmail').value,
                            phone: document.getElementById('qeStudentPhone').value,
                            alternate_phone: document.getElementById('qeStudentAlternatePhone').value,
                            gender: document.getElementById('qeStudentGender').value,
                            dob: document.getElementById('qeStudentDob').value,
                        })
                    })
                    .then(res => {
                        if (!res.ok) return res.json().then(data => { throw new Error(data.message || 'Update failed'); });
                        return res.json().catch(() => ({}));
                    })
                    .then(() => {
                        qeStudentModalInstance.hide();
                        location.reload();
                    })
                    .catch(err => {
                        console.error(err);
                        alert(err.message || 'Something went wrong saving changes. Please try again.');
                    })
                    .finally(() => {
                        qeStudentSubmitBtn.disabled = false;
                        loadingState.classList.add('d-none');
                        defaultState.classList.remove('d-none');
                    });
            });

        })();

        // ══════════════════════════════════════════════════════════
        // DESTINATION COURSE PICKER
        // Mirrors the "Select Courses" card-grid picker on Student
        // Registration: reads data-* attributes straight off
        // #targetCourseSelect's <option>s (built once per Move-modal
        // open by filterMoveDropdown() above, which already marks
        // already-enrolled courses via opt.disabled/style.display),
        // groups them into Open/Closed, and lets staff click a card to
        // choose — which just sets the hidden select's value and fires
        // its existing "change" handler, so price preview and the
        // submit guard keep working untouched.
        (function() {
            function escapeHtml(str) {
                return $('<div>').text(str == null ? '' : str).html();
            }

            function buildDestCourseModalBody() {
                const selectEl = document.getElementById('targetCourseSelect');
                const currentVal = selectEl.value;
                const groups = [{
                    label: 'Open Batches — accepting enrollment',
                    open: true
                }, {
                    label: 'Closed Batches — enroll only if intentional',
                    open: false
                }];
                let html = '';

                groups.forEach(function(group) {
                    let groupHtml = '';
                    [...selectEl.options].forEach(function(opt) {
                        if (!opt.value) return; // skip placeholder
                        if (opt.disabled || opt.style.display === 'none') return; // filtered out (already enrolled)

                        const isOpenOpt = (opt.dataset.status || '') === 'active';
                        if (isOpenOpt !== group.open) return;

                        const id = opt.value;
                        const price = parseFloat(opt.dataset.price) || 0;
                        const title = opt.dataset.title || opt.textContent.trim();
                        const schedule = opt.dataset.schedule || '';
                        const date = opt.dataset.date || '';
                        const teacherName = opt.dataset.teacherName || '';
                        const teacherImage = opt.dataset.teacherImage || '';
                        const capacityText = opt.dataset.capacityText || '';
                        const hasCapacity = opt.dataset.hasCapacity === '1';
                        const enrollPercent = Math.max(0, Math.min(100, parseInt(opt.dataset.enrollPercent, 10) || 0));
                        const isFull = opt.dataset.enrollFull === '1';
                        const isUnassigned = !teacherName || teacherName === 'No Teacher Assigned';
                        const searchIndex = (title + ' ' + schedule + ' ' + date + ' ' + teacherName).toLowerCase();

                        const teacherRow = teacherName ?
                            '<div class="cm-teacher' + (isUnassigned ? ' is-unassigned' : '') + '">' +
                            '<img src="' + escapeHtml(teacherImage) + '" alt="" class="cm-teacher-avatar">' +
                            '<span class="cm-teacher-name">' + escapeHtml(teacherName) + '</span>' +
                            '</div>' : '';

                        const enrollRow = hasCapacity ?
                            '<div class="cm-meter">' +
                            '<div class="cm-meter-row">' +
                            '<span class="cm-meter-label"><i class="ti ti-users"></i> Enrolled</span>' +
                            '<span class="cm-meter-count">' + escapeHtml(capacityText) + '</span>' +
                            '</div>' +
                            '<div class="cm-meter-track"><div class="cm-meter-fill' + (isFull ? ' is-full' : '') +
                            '" style="width:' + enrollPercent + '%"></div></div>' +
                            '</div>' :
                            (capacityText ? '<div class="cm-enroll-text"><i class="ti ti-users"></i> ' + escapeHtml(
                                capacityText) + '</div>' : '');

                        groupHtml += '<div class="cm-card' + (group.open ? '' : ' is-closed') + (currentVal === id ?
                                ' is-selected' : '') + '" data-id="' + escapeHtml(id) + '" data-search="' +
                            escapeHtml(searchIndex) + '">' +
                            '<span class="cm-check"><i class="ti ti-check"></i></span>' +
                            '<div class="course-opt-row">' +
                            '<span class="course-opt-title">' + escapeHtml(title) + '</span>' +
                            '<span class="course-opt-price">$' + price.toFixed(2) + '</span>' +
                            '</div>' +
                            teacherRow +
                            (schedule ? '<div class="course-opt-meta"><i class="ti ti-clock"></i> ' + escapeHtml(
                                schedule) + '</div>' : '') +
                            enrollRow +
                            '<div class="course-opt-foot">' +
                            '<span class="course-opt-date">' +
                            (date ? '<i class="ti ti-calendar-event"></i> ' + escapeHtml(date) : '') +
                            '</span>' +
                            '<span class="course-opt-status ' + (group.open ? 'is-open' : 'is-closed') + '">' +
                            (group.open ? 'Open' : 'Closed') + '</span>' +
                            '</div>' +
                            '</div>';
                    });

                    if (groupHtml) {
                        html += '<div class="cm-group-label' + (group.open ? '' : ' is-closed') + '">' +
                            escapeHtml(group.label) + '</div>';
                        html += '<div class="cm-grid">' + groupHtml + '</div>';
                    }
                });

                $('#destCourseModalBody').html(html || '<div class="cm-empty">No available courses to move to.</div>');
            }

            function openDestCourseModal() {
                buildDestCourseModalBody();
                $('#destCourseModalSearch').val('');
                $('#destCourseModalBackdrop').removeClass('d-none');
                $('body').addClass('dest-course-modal-open');
                setTimeout(function() {
                    $('#destCourseModalSearch').trigger('focus');
                }, 50);
            }

            function closeDestCourseModal() {
                $('#destCourseModalBackdrop').addClass('d-none');
                $('body').removeClass('dest-course-modal-open');
            }

            $('#targetCourseTrigger').on('click', openDestCourseModal);

            $('#destCourseModalBody').on('click', '.cm-card', function() {
                const id = $(this).attr('data-id');
                $('#targetCourseSelect').val(id).trigger('change');
                closeDestCourseModal();
            });

            $('#destCourseModalSearch').on('input', function() {
                const q = $(this).val().toLowerCase().trim();
                $('#destCourseModalBody .cm-group-label').each(function() {
                    const $grid = $(this).next('.cm-grid');
                    let anyVisible = false;
                    $grid.find('.cm-card').each(function() {
                        const match = !q || ($(this).attr('data-search') || '').indexOf(q) !== -1;
                        $(this).toggle(match);
                        if (match) anyVisible = true;
                    });
                    $(this).toggle(anyVisible);
                });
            });

            $('#destCourseModalClose').on('click', closeDestCourseModal);
            $('#destCourseModalBackdrop').on('click', function(e) {
                if (e.target === this) closeDestCourseModal();
            });
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && !$('#destCourseModalBackdrop').hasClass('d-none')) {
                    closeDestCourseModal();
                }
            });
        })();
    </script>
@endpush
