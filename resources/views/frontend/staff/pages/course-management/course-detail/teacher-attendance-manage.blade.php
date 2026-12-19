@extends('frontend.staff.layout.master')
@section('page_title', 'ICT | STAFF | TEACHER ATTENDANCE')
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@include('frontend.staff.pages.course-management.course-detail.style.style')
<style>
  /* ── Teacher's Attendance sheet — clean redesign ── */
  .attendance-toolbar__icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(var(--bs-primary-rgb), .1);
    color: var(--bs-primary);
    font-size: 1.2rem;
  }
  .attendance-toolbar {
    padding-bottom: 14px;
    border-bottom: 1px solid #eef0f2;
  }
  .attendance-summary__chip {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 10px;
    background: #f8f9fb;
    border: 1px solid #eef0f2;
    font-size: .8125rem;
    color: #666;
  }
  .attendance-summary__chip i {
    color: var(--bs-primary);
    font-size: 1rem;
  }
  .attendance-summary__chip strong {
    color: #111;
    margin-left: 2px;
  }
  .attendance-summary__chip--warn i,
  .attendance-summary__chip--warn strong {
    color: #d97706;
  }
  /* ── Filter bar / date range (flatpickr) ── */
  .filter-bar {
    background: #f8f9fb !important;
    border: 1px solid #eef0f2 !important;
  }
  .fp-field {
    position: relative;
  }
  .fp-field i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--bs-primary);
    font-size: 1rem;
    pointer-events: none;
    z-index: 2;
  }
  .fp-field input {
    padding-left: 34px !important;
    background: #fff;
    cursor: pointer;
  }
  .fp-field input::placeholder {
    color: #9aa1ac;
  }
  /* ── Table shell ── */
  .attendance-scroll {
    max-height: 60vh;
    overflow: auto;
    border: 1px solid #eef0f2;
    border-radius: 12px;
  }
  .attendance-sheet-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin: 0;
    min-width: 1020px;
  }
  .attendance-sheet-table thead th {
    position: sticky;
    top: 0;
    z-index: 2;
    background: #f8f9fb;
    color: #4b5563;
    font-weight: 600;
    font-size: .72rem;
    text-transform: uppercase;
    letter-spacing: .04em;
    padding: 12px 8px;
    text-align: center;
    white-space: nowrap;
    border-bottom: 1px solid #eef0f2;
  }
  .attendance-sheet-table thead th i {
    color: var(--bs-primary);
    margin-right: 4px;
    font-size: .85rem;
  }
  .attendance-sheet-table tbody td {
    padding: 7px 6px;
    border-bottom: 1px solid #f2f3f5;
    vertical-align: middle;
  }
  .attendance-sheet-table tbody tr {
    transition: background .12s ease;
  }
  .attendance-sheet-table tbody tr:hover {
    background: #fafbff;
  }
  .attendance-sheet-table tr.row-late {
    background: rgba(217, 119, 6, .06);
  }
  .attendance-sheet-table tr.row-late td:first-child {
    box-shadow: inset 3px 0 0 #d97706;
  }
  .attendance-sheet-table tr.table-active {
    background: rgba(var(--bs-primary-rgb), .05);
  }
  .attendance-sheet-table tr.table-active td:first-child {
    box-shadow: inset 3px 0 0 var(--bs-primary);
    font-weight: 600;
  }
  /* ── Compact input skin shared by all cells ── */
  .attendance-sheet-table .cell-field {
    position: relative;
    display: flex;
    align-items: center;
  }
  .attendance-sheet-table .cell-field i {
    position: absolute;
    left: 9px;
    color: #9aa1ac;
    font-size: .95rem;
    pointer-events: none;
    z-index: 2;
  }
  .attendance-sheet-table .cell-field input,
  .attendance-sheet-table .cell-field textarea {
    width: 100%;
    padding: 7px 8px 7px 30px;
    font-size: .8125rem;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #fff;
    transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
  }
  .attendance-sheet-table .cell-field input:not(:disabled):not([readonly]):hover,
  .attendance-sheet-table .cell-field textarea:not(:disabled):not([readonly]):hover {
    border-color: #cfd4db;
  }
  .attendance-sheet-table .cell-field input:not(:disabled):not([readonly]):focus,
  .attendance-sheet-table .cell-field textarea:not(:disabled):not([readonly]):focus {
    outline: none;
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 3px rgba(var(--bs-primary-rgb), .12);
    background: #fff;
  }
  .attendance-sheet-table .cell-field input:disabled,
  .attendance-sheet-table .cell-field input[readonly] {
    background: #f3f4f6;
    color: #6b7280;
    cursor: not-allowed;
  }
  .attendance-sheet-table .cell-field.is-time input {
    text-align: center;
    padding-left: 30px;
  }
  .attendance-sheet-table .cell-field.is-date input {
    text-align: left;
    padding-left: 30px;
  }
  .attendance-sheet-table .cell-field.is-time input:not(:disabled),
  .attendance-sheet-table .cell-field.is-date input:not(:disabled) {
    cursor: pointer;
  }
  .attendance-sheet-table .cell-field.center input {
    text-align: center;
  }
  /* Date lock / unlock control */
  .date-lock-wrap,
  .new-row-date-wrap {
    position: relative;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .date-lock-wrap .cell-field,
  .new-row-date-wrap .cell-field {
    flex: 1 1 auto;
  }
  .btn-date-lock {
    all: unset;
    box-sizing: border-box;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #f3f4f6;
    color: #9aa1ac;
    cursor: pointer;
    transition: background .12s ease, color .12s ease;
  }
  .btn-date-lock:hover {
    background: rgba(var(--bs-primary-rgb), .1);
    color: var(--bs-primary);
  }
  .btn-date-lock.is-unlocked {
    background: rgba(16, 185, 129, .12);
    color: #059669;
  }
  .btn-duplicate-row {
    all: unset;
    box-sizing: border-box;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #f3f4f6;
    color: #9aa1ac;
    cursor: pointer;
    transition: background .12s ease, color .12s ease;
  }
  .btn-duplicate-row:hover {
    background: rgba(var(--bs-primary-rgb), .1);
    color: var(--bs-primary);
  }
  .btn-delete-row {
    all: unset;
    box-sizing: border-box;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #f3f4f6;
    color: #9aa1ac;
    cursor: pointer;
    transition: background .12s ease, color .12s ease;
    margin-left: 6px;
  }
  .btn-delete-row:hover {
    background: rgba(220, 53, 69, .12);
    color: #dc3545;
  }
  @keyframes rowFlash {
    0% {
      background-color: rgba(var(--bs-primary-rgb), .16);
    }
    100% {
      background-color: transparent;
    }
  }
  .row-flash td {
    animation: rowFlash 1s ease;
  }
  /* Note column — roomy, multi-line */
  .attendance-sheet-table th:nth-last-child(2),
  .attendance-sheet-table td:nth-last-child(2) {
    min-width: 220px;
  }
  .attendance-sheet-table .cell-field.is-note {
    align-items: flex-start;
  }
  .attendance-sheet-table .cell-field.is-note i {
    top: 11px;
    transform: none;
  }
  .attendance-sheet-table .cell-field.is-note textarea {
    min-height: 56px;
    max-height: 160px;
    line-height: 1.4;
    padding-top: 8px;
    resize: vertical;
    font-family: inherit;
  }
  /* Late minutes stepper — reset to be immune to theme button/input styles */
  .late-stepper {
    display: flex;
    align-items: stretch;
    width: 100%;
    min-width: 108px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
  }
  .late-stepper button {
    all: unset;
    box-sizing: border-box;
    flex: 0 0 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 34px;
    background: #f8f9fb;
    color: #6b7280;
    font-size: 1rem;
    line-height: 1;
    cursor: pointer;
    user-select: none;
    transition: background .12s ease, color .12s ease;
  }
  .late-stepper button:first-child {
    box-shadow: inset -1px 0 0 #e5e7eb;
  }
  .late-stepper button:last-child {
    box-shadow: inset 1px 0 0 #e5e7eb;
  }
  .late-stepper button:hover {
    background: rgba(var(--bs-primary-rgb), .1);
    color: var(--bs-primary);
  }
  .late-stepper input.late-minutes-input {
    all: unset;
    box-sizing: border-box;
    flex: 1 1 auto;
    width: 100%;
    min-width: 0;
    text-align: center;
    font-size: .8125rem;
    font-weight: 600;
    color: #111827;
    padding: 6px 2px;
    background: #fff;
    -moz-appearance: textfield;
  }
  .late-stepper input.late-minutes-input::-webkit-outer-spin-button,
  .late-stepper input.late-minutes-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
  .late-stepper:focus-within {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 3px rgba(var(--bs-primary-rgb), .12);
  }
  .late-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 6px;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: .66rem;
    font-weight: 600;
    white-space: nowrap;
  }
  .late-badge.ok {
    background: rgba(16, 185, 129, .12);
    color: #059669;
  }
  .late-badge.warn {
    background: rgba(217, 119, 6, .12);
    color: #d97706;
  }
  .hours-pill {
    width: 100%;
    text-align: center;
    font-weight: 600;
    background: #f8f9fb !important;
  }
  /* ── Full screen mode ── */
  #attendanceCard.is-fullscreen {
    position: fixed;
    inset: 0;
    z-index: 2000;
    border-radius: 0;
    margin: 0;
    overflow-y: auto;
    background: #fff;
    box-shadow: none;
    padding: 20px;
  }
  #attendanceCard.is-fullscreen .attendance-scroll {
    max-height: none;
    overflow: visible;
  }
  body.attendance-fullscreen-open {
    overflow: hidden;
  }
  @media print {
    body * {
      visibility: hidden;
    }
    #attendanceCard,
    #attendanceCard * {
      visibility: visible;
    }
    #attendanceCard {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      box-shadow: none;
    }
    .attendance-toolbar,
    .attendance-summary,
    .filter-bar,
    .attendance-actions {
      display: none !important;
    }
  }
  /* ── Flatpickr theming to match the sheet ── */
  .flatpickr-calendar {
    box-shadow: 0 10px 30px rgba(0, 0, 0, .12);
    border-radius: 12px;
    overflow: hidden;
  }
  .flatpickr-time {
    border-top: none !important;
  }
  .flatpickr-time input,
  .flatpickr-time .flatpickr-am-pm {
    font-weight: 600;
    color: #111827;
  }
  .flatpickr-day.selected,
  .flatpickr-day.startRange,
  .flatpickr-day.endRange {
    background: var(--bs-primary);
    border-color: var(--bs-primary);
  }
  .flatpickr-day.inRange {
    background: rgba(var(--bs-primary-rgb), .12);
    box-shadow: -5px 0 0 rgba(var(--bs-primary-rgb), .12), 5px 0 0 rgba(var(--bs-primary-rgb), .12);
    border-color: transparent;
  }
  /* ── Small screens: cards instead of a squeezed table ── */
  @media (max-width: 900px) {
    .attendance-scroll {
      overflow: visible;
      border: none;
      max-height: none;
    }
    .attendance-sheet-table {
      min-width: 0;
      width: 100%;
      border-spacing: 0;
    }
    .attendance-sheet-table thead {
      display: none;
    }
    .attendance-sheet-table tbody {
      display: block;
    }
    .attendance-sheet-table tr {
      display: flex;
      flex-wrap: wrap;
      background: #fff;
      border: 1px solid #eef0f2;
      border-radius: 14px;
      padding: 14px 16px 4px;
      margin-bottom: 12px;
      box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
    }
    .attendance-sheet-table tr.table-active {
      border-color: rgba(var(--bs-primary-rgb), .35);
      background: #f8f9ff;
    }
    .attendance-sheet-table tr.row-late {
      border-color: rgba(217, 119, 6, .3);
    }
    .attendance-sheet-table tr.row-late td:first-child,
    .attendance-sheet-table tr.table-active td:first-child {
      box-shadow: none;
    }
    .attendance-sheet-table td {
      display: block;
      border: none !important;
      padding: 0;
    }
    .attendance-sheet-table .cell-id {
      display: none !important;
    }
    .attendance-sheet-table .cell-no {
      order: 1;
      flex: 1 1 auto;
      font-weight: 700;
      font-size: .95rem;
      display: flex;
      align-items: center;
      padding-bottom: 10px !important;
    }
    .attendance-sheet-table .cell-actions {
      order: 2;
      flex: 0 0 auto;
      margin-left: auto;
      padding-bottom: 10px !important;
      display: flex;
      align-items: flex-start;
      gap: 8px;
    }
    .attendance-sheet-table .cell-date {
      order: 3;
    }
    .attendance-sheet-table .cell-timein {
      order: 4;
    }
    .attendance-sheet-table .cell-timeout {
      order: 5;
    }
    .attendance-sheet-table .cell-th {
      order: 6;
      flex: 1 1 calc(50% - 8px);
      margin-right: 16px;
    }
    .attendance-sheet-table .cell-ath {
      order: 7;
      flex: 1 1 calc(50% - 8px);
    }
    .attendance-sheet-table .cell-late {
      order: 8;
    }
    .attendance-sheet-table .cell-note {
      order: 9;
    }
    .attendance-sheet-table td[data-label] {
      flex-basis: 100%;
      padding: 10px 0 !important;
      border-top: 1px dashed #eef0f2 !important;
    }
    .attendance-sheet-table td[data-label]::before {
      content: attr(data-label);
      display: block;
      font-size: .68rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .04em;
      color: #9aa1ac;
      margin-bottom: 6px;
    }
    .btn-duplicate-row {
      width: auto;
      padding: 0 10px;
      gap: 5px;
    }
    .btn-duplicate-row__label {
      display: inline;
      font-size: .72rem;
      font-weight: 600;
    }
    .btn-delete-row {
      width: auto;
      padding: 0 10px;
      gap: 5px;
    }
    .btn-delete-row__label {
      display: inline;
      font-size: .72rem;
      font-weight: 600;
    }
  }
  @media (min-width: 901px) {
    .btn-duplicate-row__label {
      display: none;
    }
    .btn-delete-row__label {
      display: none;
    }
  }
  /* ── Standalone page ──
     This page is only ever reached through its own dedicated route (the
     "Back to Course" / "Open Full Page" link), never as a tab inside the
     course detail page, so it hides the staff dashboard's sidebar and top
     header entirely and lets the attendance card use the whole page —
     there's no dashboard navigation to protect here, and the card's own
     toolbar already carries a "Back to Course" link. */
  .left-sidebar,
  .app-header {
    display: none !important;
  }
  #main-wrapper .body-wrapper {
    margin-left: 0 !important;
    margin-right: 0 !important;
  }
  /* The theme's .container-fluid caps out at max-width:1200px (behaving
     like a normal Bootstrap .container), which left big empty gutters on
     each side once the sidebar was gone. Let it use the whole viewport. */
  .body-wrapper > .container-fluid {
    max-width: 100% !important;
    padding-top: 20px !important;
    padding-left: 24px !important;
    padding-right: 24px !important;
  }
</style>
@endpush
@section('content')
{{-- ── Standalone page: no separate breadcrumb card here — this page
       hides the dashboard chrome entirely (see the CSS below), so the
       attendance card's own toolbar carries the one "Back to Course"
       action instead. ── --}}
<div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.06);">
        <div class="card-body">
          <div class="sheet" id="attendanceCard">
            {{-- Toolbar --}}
            <div class="attendance-toolbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
              <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="attendance-toolbar__icon">
                  <i class="ti ti-calendar-check"></i>
                </div>
                <div>
                  <div class="title mb-0">{{ $course->title }}</div>
                  <div class="sub-title">Teacher's Attendance</div>
                </div>
                <span
                                            class="badge bg-light-primary text-primary fw-semibold rounded-pill px-3 py-2">
                {{ $course->teacherAttendances->count() }} sessions
                </span>
              </div>
              <div class="d-flex align-items-center gap-2">
                <a href="{{ route('staff.courses.show', $course->id) }}" class="btn btn-sm btn-outline-secondary" title="Back to the course page">
                  <i class="ti ti-arrow-left"></i>
                  <span class="d-none d-lg-inline ms-1">Back to Course</span>
                </a>
              </div>
            </div>
            {{-- Meta bar — who/what on the left, live totals on the right, one row instead of two --}}
            <div class="attendance-meta d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
              <div class="info-strip mb-0">
                <div class="info-strip__item">
                  <i class="ti ti-user"></i>
                  <span><strong
                                                    class="text-capitalize">{{ $course->instructor->name ?? 'N/A' }}</strong></span>
                </div>
                @if ($course->schedule)
                <div class="info-strip__item">
                  <i class="ti ti-clock"></i>
                  <span>{{ ucfirst($course->schedule->shift) }} ({{ \Carbon\Carbon::parse($course->schedule->start_time)->format('g:i') }}&ndash;{{ \Carbon\Carbon::parse($course->schedule->end_time)->format('g:i A') }})</span>
                </div>
                @endif
              </div>
              <div class="attendance-summary d-flex flex-wrap gap-2">
                <div class="attendance-summary__chip">
                  <i class="ti ti-clock-hour-4"></i>
                  <span>Total Hours: <strong id="sumTotalHours">0</strong></span>
                </div>
                <div class="attendance-summary__chip">
                  <i class="ti ti-hourglass-high"></i>
                  <span>Actual Hours: <strong id="sumActualHours">0</strong></span>
                </div>
                <div class="attendance-summary__chip attendance-summary__chip--warn">
                  <i class="ti ti-clock-exclamation"></i>
                  <span>Late Minutes: <strong id="sumLateMinutes">0</strong></span>
                </div>
              </div>
            </div>
            {{-- Legend --}}
            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
              <span class="attendance-legend__item"><span class="status-dot status-late"></span> Highlighted row = late arrival</span>
            </div>
            {{-- Filter --}}
            <form method="GET" class="mb-4">
              <div class="filter-bar p-3 rounded-3 bg-light border">
                <div class="row g-2 align-items-end">
                  <div class="col-12 col-md-7">
                    <label class="form-label fw-semibold mb-1">
                      <i class="ti ti-calendar me-1"></i> Date Range
                    </label>
                    <div class="fp-field">
                      <i class="ti ti-calendar-event"></i>
                      <input type="text" class="form-control" id="date-range-picker" placeholder="Select a date range" autocomplete="off" readonly>
                    </div>
                    <input type="hidden" name="from_date" id="from_date" value="{{ request('from_date', now()->startOfMonth()->format('Y-m-d')) }}">
                    <input type="hidden" name="to_date" id="to_date" value="{{ request('to_date', now()->endOfMonth()->format('Y-m-d')) }}">
                  </div>
                  <div class="col-12 col-md-5">
                    <div class="d-flex gap-2">
                      <button class="btn btn-primary w-100">
                        <i class="ti ti-search me-1"></i>Filter
                      </button>
                      <a href="{{ route('staff.teacher.attendance.manage', $course->id) }}" class="btn btn-outline-secondary w-100">Reset</a>
                    </div>
                  </div>
                </div>
              </div>
            </form>
            {{-- Attendance Table --}}
            <form action="{{ route('staff.teacher.attendance.update') }}" method="POST" id="attendanceForm">
              @csrf
              <input type="hidden" name="course_id" value="{{ $course->id }}">
              <input type="hidden" name="teacher_id" value="{{ $course->instructor->id ?? '' }}">
              <input type="hidden" name="schedule_id" value="{{ $course->schedule->id ?? '' }}">
              <div class="attendance-scroll">
                <table id="attendanceTable" class="attendance-sheet-table">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th><i class="ti ti-calendar"></i>Date</th>
                      <th><i class="ti ti-login-2"></i>Time In</th>
                      <th><i class="ti ti-logout"></i>Time Out</th>
                      <th><i class="ti ti-clock-hour-4"></i>T H</th>
                      <th><i class="ti ti-hourglass"></i>A T H</th>
                      <th><i class="ti ti-alarm"></i>នាទីខ្វះ</th>
                      <th><i class="ti ti-note"></i>Note</th>
                      <th class="text-center" style="width:48px;"></th>
                    </tr>
                  </thead>
                  <tbody id="attendanceBody">
                    @php $attendances = $course->teacherAttendances; @endphp
                    @foreach ($attendances as $index => $attendance)
                    <tr class="{{ $attendance->late_minutes > 0 ? 'row-late' : '' }}">
                      <td class="cell-no" style="padding:10px">{{ $index + 1 }}</td>
                      {{-- Hidden ID --}}
                      <td class="cell-id" style="display:none;">
                        <input type="hidden" name="attendances[{{ $index }}][id]" value="{{ $attendance->id }}">
                      </td>
                      {{-- DATE — locked by default, unlock button alongside --}}
                      <td class="cell-date" data-label="Date">
                        <div class="date-lock-wrap">
                          <div class="cell-field is-date">
                            <i class="ti ti-calendar"></i>
                            <input type="text" name="attendances[{{ $index }}][date]" value="{{ $attendance->date }}" class="text-dark date-input js-date-picker" autocomplete="off" disabled>
                          </div>
                          <button type="button" class="btn-date-lock" title="Click to unlock date for editing" aria-label="Toggle date lock">
                            <i class="ti ti-lock"></i>
                          </button>
                        </div>
                      </td>
                      <td class="cell-timein" data-label="Time In">
                        <div class="cell-field is-time">
                          <i class="ti ti-clock"></i>
                          <input type="text" class="js-time-picker" name="attendances[{{ $index }}][start_time]" value="{{ \Carbon\Carbon::parse($attendance->start_time)->format('H:i') }}" autocomplete="off">
                        </div>
                      </td>
                      <td class="cell-timeout" data-label="Time Out">
                        <div class="cell-field is-time">
                          <i class="ti ti-clock"></i>
                          <input type="text" class="js-time-picker" name="attendances[{{ $index }}][end_time]" value="{{ \Carbon\Carbon::parse($attendance->end_time)->format('H:i') }}" autocomplete="off">
                        </div>
                      </td>
                      <td class="cell-th" data-label="Total Hours">
                        <input type="text" name="attendances[{{ $index }}][total_hours]" value="{{ number_format($attendance->total_hours) }}" class="form-control form-control-sm total-hours hours-pill" readonly>
                      </td>
                      <td class="cell-ath" data-label="Actual Hours">
                        <input type="text" name="attendances[{{ $index }}][actual_hours]" value="{{ number_format($attendance->actual_hours) }}" class="form-control form-control-sm actual-hours hours-pill" readonly>
                      </td>
                      <td class="cell-late" data-label="Late Minutes">
                        <div class="late-stepper">
                          <button type="button" class="js-late-minus" tabindex="-1">−</button>
                          <input type="number" min="0" name="attendances[{{ $index }}][late_minutes]" value="{{ $attendance->late_minutes }}" class="late-minutes-input">
                          <button type="button" class="js-late-plus" tabindex="-1">+</button>
                        </div>
                        <span
                                                                class="late-badge {{ $attendance->late_minutes > 0 ? 'warn' : 'ok' }} js-late-badge">
                                                                <i
                                                                    class="ti {{ $attendance->late_minutes > 0 ? 'ti-alert-triangle' : 'ti-check' }}"></i>
                                                                {{ $attendance->late_minutes > 0 ? 'Late' : 'On time' }}
                                                            </span>
                      </td>
                      <td class="cell-note" data-label="Note">
                        <div class="cell-field is-note">
                          <i class="ti ti-note"></i>
                          <textarea rows="2" name="attendances[{{ $index }}][late_reason]" placeholder="Optional note">{{ $attendance->late_reason }}</textarea>
                        </div>
                      </td>
                      <td class="cell-actions text-center">
                        <button type="button" class="btn-duplicate-row" title="Duplicate this record into the new row below" aria-label="Duplicate this record">
                          <i class="ti ti-copy"></i>
                          <span class="btn-duplicate-row__label">Duplicate</span>
                        </button>
                        <button type="button" class="btn-delete-row" data-id="{{ $attendance->id }}" data-url="{{ route('staff.teacher.attendance.destroy', $attendance->id) }}" title="Delete this attendance record" aria-label="Delete this attendance record">
                          <i class="ti ti-trash"></i>
                          <span class="btn-delete-row__label">Delete</span>
                        </button>
                      </td>
                    </tr>
                    @endforeach
                    {{-- ── NEW ROW — date is freely editable, defaults to today ── --}}
                    @php $nextIndex = $attendances->count(); @endphp
                    <tr class="table-active">
                      <td class="cell-no" style="padding:10px">
                        {{ $nextIndex + 1 }}
                        <span class="badge bg-light-primary text-primary rounded-pill ms-1"
                                                            style="font-size:9px;">NEW</span>
                      </td>
                      <td class="cell-id" style="display:none;">
                        <input type="hidden" name="attendances[{{ $nextIndex }}][id]" value="">
                      </td>
                      {{-- No lock button on the new row — always editable --}}
                      <td class="cell-date" data-label="Date">
                        <div class="new-row-date-wrap">
                          <div class="cell-field is-date">
                            <i class="ti ti-calendar"></i>
                            <input type="text" name="attendances[{{ $nextIndex }}][date]" value="{{ now()->format('Y-m-d') }}" class="js-date-picker" autocomplete="off">
                          </div>
                        </div>
                      </td>
                      <td class="cell-timein" data-label="Time In">
                        <div class="cell-field is-time">
                          <i class="ti ti-clock"></i>
                          <input type="text" class="js-time-picker" name="attendances[{{ $nextIndex }}][start_time]" autocomplete="off">
                        </div>
                      </td>
                      <td class="cell-timeout" data-label="Time Out">
                        <div class="cell-field is-time">
                          <i class="ti ti-clock"></i>
                          <input type="text" class="js-time-picker" name="attendances[{{ $nextIndex }}][end_time]" autocomplete="off">
                        </div>
                      </td>
                      <td class="cell-th" data-label="Total Hours">
                        <input type="text" name="attendances[{{ $nextIndex }}][total_hours]" class="form-control form-control-sm total-hours hours-pill" readonly>
                      </td>
                      <td class="cell-ath" data-label="Actual Hours">
                        <input type="text" name="attendances[{{ $nextIndex }}][actual_hours]" class="form-control form-control-sm actual-hours hours-pill" readonly>
                      </td>
                      <td class="cell-late" data-label="Late Minutes">
                        <div class="late-stepper">
                          <button type="button" class="js-late-minus" tabindex="-1">−</button>
                          <input type="number" min="0" name="attendances[{{ $nextIndex }}][late_minutes]" value="0" class="late-minutes-input">
                          <button type="button" class="js-late-plus" tabindex="-1">+</button>
                        </div>
                        <span class="late-badge ok js-late-badge">
                                                            <i class="ti ti-check"></i> On time
                                                        </span>
                      </td>
                      <td class="cell-note" data-label="Note">
                        <div class="cell-field is-note">
                          <i class="ti ti-note"></i>
                          <textarea rows="2" name="attendances[{{ $nextIndex }}][late_reason]" placeholder="Optional note"></textarea>
                        </div>
                      </td>
                      <td class="cell-actions"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="attendance-actions d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary px-4">
                  <i class="ti ti-device-floppy me-1"></i> Save Attendance
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
  /* ── Flatpickr: date-range filter ── */
  (function() {
    const fromInput = document.getElementById('from_date');
    const toInput = document.getElementById('to_date');
    const display = document.getElementById('date-range-picker');
    if (!display || typeof flatpickr === 'undefined') return;
    flatpickr(display, {
      mode: 'range',
      dateFormat: 'Y-m-d',
      altInput: true,
      altFormat: 'M j, Y',
      altInputClass: 'form-control',
      defaultDate: [fromInput.value, toInput.value],
      onChange: function(selectedDates, dateStr) {
        const [from, to] = dateStr.split(' to ');
        if (from) fromInput.value = from;
        if (to) toInput.value = to;
      }
    });
  })();
  /* ── Flatpickr: per-row date (respects the lock — disabled inputs won't open) ── */
  (function() {
    if (typeof flatpickr === 'undefined') return;
    document.querySelectorAll('.js-date-picker').forEach(el => {
      const fp = flatpickr(el, {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'M j, Y',
        altInputClass: 'text-dark',
        clickOpens: !el.disabled
      });
      if (fp.altInput) fp.altInput.disabled = el.disabled;
    });
  })();
  /* ── Flatpickr: per-row time in / time out (12h with AM/PM) ── */
  (function() {
    if (typeof flatpickr === 'undefined') return;
    flatpickr('.js-time-picker', {
      enableTime: true,
      noCalendar: true,
      dateFormat: 'H:i',
      altInput: true,
      altFormat: 'h:i K',
      altInputClass: 'js-time-alt',
      time_24hr: false,
      minuteIncrement: 5
    });
  })();
  /* ── Late-minutes stepper ── */
  (function() {
    document.querySelectorAll('#attendanceTable .late-stepper').forEach(stepper => {
      const input = stepper.querySelector('.late-minutes-input');
      const minus = stepper.querySelector('.js-late-minus');
      const plus = stepper.querySelector('.js-late-plus');
      if (!input) return;
      const step = (delta) => {
        const val = Math.max(0, (parseInt(input.value) || 0) + delta);
        input.value = val;
        input.dispatchEvent(new Event('input', {
          bubbles: true
        }));
      };
      minus?.addEventListener('click', () => step(-5));
      plus?.addEventListener('click', () => step(5));
    });
  })();
  /* ── Hours auto-calculation + live summary ── */
  (function() {
    function calculateRow(row) {
      const start = row.querySelector('input[name*="[start_time]"]');
      const end = row.querySelector('input[name*="[end_time]"]');
      const total = row.querySelector('.total-hours');
      const actual = row.querySelector('.actual-hours');
      if (!start || !end || !total || !actual) return;
      function calc() {
        if (!start.value || !end.value) return;
        let diff = (new Date(`1970-01-01T${end.value}:00`) - new Date(
          `1970-01-01T${start.value}:00`)) / 3600000;
        if (diff < 0) diff += 24;
        total.value = diff.toFixed(2);
        // accumulate from the previous row's actual hours
        const prevRow = row.previousElementSibling;
        const prevATH = prevRow ? parseFloat(prevRow.querySelector('.actual-hours')?.value) ||
          0 : 0;
        actual.value = (prevATH + diff).toFixed(2);
        recomputeSummary();
      }
      start.addEventListener('change', calc);
      end.addEventListener('change', calc);
    }
    document.querySelectorAll('#attendanceTable tbody tr').forEach(r => calculateRow(r));
    const table = document.getElementById('attendanceTable');
    const sumTotal = document.getElementById('sumTotalHours');
    const sumActual = document.getElementById('sumActualHours');
    const sumLate = document.getElementById('sumLateMinutes');
    function recomputeSummary() {
      if (!table || !sumTotal || !sumActual || !sumLate) return;
      let totalHours = 0,
        actualHoursMax = 0,
        lateMinutes = 0;
      table.querySelectorAll('tbody tr').forEach(row => {
        const th = parseFloat(row.querySelector('.total-hours')?.value) || 0;
        const ah = parseFloat(row.querySelector('.actual-hours')?.value) || 0;
        const lm = parseInt(row.querySelector('.late-minutes-input')?.value) || 0;
        totalHours += th;
        actualHoursMax = Math.max(actualHoursMax, ah);
        lateMinutes += lm;
        if (!row.classList.contains('table-active')) {
          row.classList.toggle('row-late', lm > 0);
        }
        const badge = row.querySelector('.js-late-badge');
        if (badge) {
          badge.classList.toggle('warn', lm > 0);
          badge.classList.toggle('ok', lm <= 0);
          badge.innerHTML = lm > 0 ?
            '<i class="ti ti-alert-triangle"></i> Late' :
            '<i class="ti ti-check"></i> On time';
        }
      });
      const fmt = n => (Math.round(n * 100) / 100).toString();
      sumTotal.textContent = fmt(totalHours);
      sumActual.textContent = fmt(actualHoursMax);
      sumLate.textContent = lateMinutes;
    }
    table?.addEventListener('input', recomputeSummary);
    table?.addEventListener('change', recomputeSummary);
    recomputeSummary();
  })();
  /* ── Date lock / unlock toggle ── */
  document.querySelectorAll('.btn-date-lock').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const wrap = this.closest('.date-lock-wrap');
      const input = wrap.querySelector('.date-input');
      const icon = this.querySelector('i');
      const locked = input.disabled; // currently locked → we unlock
      if (locked) {
        // Unlock
        input.disabled = false;
        if (input._flatpickr?.altInput) input._flatpickr.altInput.disabled = false;
        input._flatpickr?.set('clickOpens', true);
        input._flatpickr?.open();
        icon.className = 'ti ti-lock-open';
        this.title = 'Click to lock date';
        this.classList.add('is-unlocked');
      } else {
        // Lock again
        input._flatpickr?.close();
        input.disabled = true;
        if (input._flatpickr?.altInput) input._flatpickr.altInput.disabled = true;
        input._flatpickr?.set('clickOpens', false);
        icon.className = 'ti ti-lock';
        this.title = 'Click to unlock date for editing';
        this.classList.remove('is-unlocked');
      }
    });
  });
  /* ── Re-enable disabled date inputs before form submit
         so their values are included in the POST payload ── */
  document.getElementById('attendanceForm').addEventListener('submit', function() {
    this.querySelectorAll('.date-input:disabled').forEach(function(input) {
      input.disabled = false;
    });
  });
  /* ── Duplicate row: copy time in/out + late minutes into the new row,
         and predict the new row's date from the course's schedule — the
         next date on/after the duplicated row's date whose weekday
         matches one of the course's scheduled class days. Note is left
         alone, since it's usually specific to that one session. ── */
  const scheduleStudyDay = @json(optional($course->schedule)->study_day ?? '');
  const WEEKDAY_ABBR = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];
  function scheduledWeekdays(studyDay) {
    if (!studyDay) return [];
    return studyDay.split('-')
      .map(function(token) { return token.trim().toLowerCase().slice(0, 3); })
      .map(function(abbr) { return WEEKDAY_ABBR.indexOf(abbr); })
      .filter(function(i) { return i !== -1; });
  }
  function nextScheduledDate(fromDateStr, studyDay) {
    const weekdays = scheduledWeekdays(studyDay);
    if (!weekdays.length || !fromDateStr) return null;
    const parts = fromDateStr.split('-').map(Number);
    const y = parts[0], m = parts[1], d = parts[2];
    if (!y || !m || !d) return null;
    const next = new Date(y, m - 1, d);
    for (let i = 0; i < 14; i++) {
      next.setDate(next.getDate() + 1);
      if (weekdays.indexOf(next.getDay()) !== -1) {
        const yyyy = next.getFullYear();
        const mm = String(next.getMonth() + 1).padStart(2, '0');
        const dd = String(next.getDate()).padStart(2, '0');
        return yyyy + '-' + mm + '-' + dd;
      }
    }
    return null;
  }
  document.querySelectorAll('.btn-duplicate-row').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const sourceRow = this.closest('tr');
      const newRow = document.querySelector('#attendanceTable tbody tr:last-child');
      if (!sourceRow || !newRow || sourceRow === newRow) return;
      const srcDate = sourceRow.querySelector('input[name*="[date]"]');
      const srcStart = sourceRow.querySelector('input[name*="[start_time]"]');
      const srcEnd = sourceRow.querySelector('input[name*="[end_time]"]');
      const srcLate = sourceRow.querySelector('.late-minutes-input');
      const dstDate = newRow.querySelector('input[name*="[date]"]');
      const dstStart = newRow.querySelector('input[name*="[start_time]"]');
      const dstEnd = newRow.querySelector('input[name*="[end_time]"]');
      const dstLate = newRow.querySelector('.late-minutes-input');
      const predictedDate = nextScheduledDate(srcDate?.value, scheduleStudyDay);
      if (predictedDate && dstDate) {
        if (dstDate._flatpickr) dstDate._flatpickr.setDate(predictedDate, true);
        else dstDate.value = predictedDate;
      }
      if (srcStart?.value && dstStart) {
        if (dstStart._flatpickr) dstStart._flatpickr.setDate(srcStart.value, true);
        else dstStart.value = srcStart.value;
      }
      if (srcEnd?.value && dstEnd) {
        if (dstEnd._flatpickr) dstEnd._flatpickr.setDate(srcEnd.value, true);
        else dstEnd.value = srcEnd.value;
      }
      if (srcLate && dstLate) {
        dstLate.value = srcLate.value;
        dstLate.dispatchEvent(new Event('input', {
          bubbles: true
        }));
        dstLate.dispatchEvent(new Event('change', {
          bubbles: true
        }));
      }
      newRow.scrollIntoView({
        behavior: 'smooth',
        block: 'center'
      });
      newRow.classList.remove('row-flash');
      void newRow.offsetWidth; // restart animation if clicked twice
      newRow.classList.add('row-flash');
    });
  });
  /* ── Delete row: remove a saved attendance record, with confirmation.
         Only existing rows (ones with a real database id) get this button —
         the blank "NEW" row has nothing to delete yet. ── */
  document.querySelectorAll('.btn-delete-row').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const url = this.dataset.url;
      const row = this.closest('tr');
      if (!url || !row) return;
      Swal.fire({
        title: 'Delete this attendance record?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
      }).then(function(result) {
        if (!result.isConfirmed) return;
        $.ajax({
          method: 'DELETE',
          url: url,
          data: {
            _token: csrf_token,
          },
          success: function(data) {
            iziToast.success({
              title: '',
              message: data.message,
              position: 'bottomRight'
            });
            // Reload rather than just removing the row — the sidebar's
            // "sessions done / remaining" and course-progress stats are
            // computed server-side from attendance records, so they'd go
            // stale otherwise.
            setTimeout(function() {
              window.location.reload();
            }, 800);
          },
          error: function(xhr) {
            const message = xhr.responseJSON?.message || 'Could not delete this attendance record. Please try again.';
            iziToast.error({
              title: '',
              message: message,
              position: 'bottomRight'
            });
          },
        });
      });
    });
  });
</script>
@endpush
