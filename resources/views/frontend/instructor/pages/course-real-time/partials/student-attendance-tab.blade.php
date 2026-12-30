@php
    $attLocked = in_array($status, ['pending', 'approved']);
@endphp
<div class="tab-pane fade" id="student-attendance" role="tabpanel">
    <div class="sa" id="saRoot">

        <div class="sa-head">
            <div>
                <h4 class="sa-title">Student Attendance</h4>
                <div class="sa-sub">
                    <span id="saDateLabel"></span>
                    <span class="sa-save" id="saSave" data-state="idle" role="status" aria-live="polite"></span>
                </div>
            </div>
            <div class="sa-datenav">
                <button type="button" class="sa-btn sa-icon" data-shift="-1" aria-label="Previous day">&lsaquo;</button>
                <div class="sa-dp">
                    <input type="hidden" id="saDate" value="{{ now()->format('Y-m-d') }}">
                    <button type="button" class="sa-btn sa-dp-trigger" id="saDpTrigger" aria-haspopup="dialog"
                        aria-expanded="false">
                        <i class="fe fe-calendar" aria-hidden="true"></i>
                        <span id="saDpText"></span>
                    </button>
                    <div class="sa-dp-pop" id="saDpPop" role="dialog" aria-label="Choose attendance date" hidden>
                        <div class="sa-dp-head">
                            <button type="button" class="sa-dp-nav" id="saDpPrev" aria-label="Previous month">&lsaquo;</button>
                            <strong id="saDpTitle" aria-live="polite"></strong>
                            <button type="button" class="sa-dp-nav" id="saDpNext" aria-label="Next month">&rsaquo;</button>
                        </div>
                        <div class="sa-dp-week" aria-hidden="true">
                            <span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span>
                        </div>
                        <div class="sa-dp-grid" id="saDpGrid"></div>
                        <div class="sa-dp-foot">
                            <span><i class="sa-dp-dot"></i> Attendance recorded</span>
                            <button type="button" class="sa-link" id="saDpToday">Go to today</button>
                        </div>
                    </div>
                </div>
                <button type="button" class="sa-btn sa-icon" data-shift="1" aria-label="Next day">&rsaquo;</button>
                <button type="button" class="sa-btn" id="saToday">Today</button>
            </div>
        </div>

        @if ($attLocked)
            <div class="alert {{ $status === 'approved' ? 'alert-success' : 'alert-warning' }} mb-3" role="alert">
                <i class="fe fe-lock me-2"></i>
                @if ($status === 'approved')
                    Attendance is <strong>locked</strong> because this report has been approved. An admin can reject
                    it to make it editable again.
                @else
                    Attendance is <strong>locked</strong> while approval is pending. Cancel the request to make
                    changes.
                @endif
            </div>
        @endif

        <div class="sa-stats">
            @foreach (['present' => 'Present', 'absent' => 'Absent', 'permission' => 'Permission', 'unmarked' => 'Not marked'] as $key => $label)
                <button type="button" class="sa-stat" data-filter="{{ $key }}" aria-pressed="false">
                    <span class="sa-stat-num" data-count="{{ $key }}">0</span>
                    <span class="sa-stat-label">{{ $label }}</span>
                </button>
            @endforeach
        </div>
        <div class="sa-progress" aria-hidden="true">
            <i data-bar="present"></i><i data-bar="absent"></i><i data-bar="permission"></i>
        </div>

        <div class="sa-toolbar">
            <input type="search" id="saSearch" class="sa-input sa-search" placeholder="Search student..."
                aria-label="Search student" autocomplete="off">
            @unless ($attLocked)
                <button type="button" class="sa-btn sa-primary" id="saMarkRest">Mark remaining present</button>
                <button type="button" class="sa-btn sa-danger" id="saReset">Reset day</button>
            @endunless
        </div>

        <div class="sa-confirm" id="saConfirm" hidden>
            <span>Clear every status and note for <strong id="saConfirmDate"></strong>? This cannot be undone.</span>
            <span class="sa-confirm-actions">
                <button type="button" class="sa-btn" id="saConfirmNo">Cancel</button>
                <button type="button" class="sa-btn sa-danger-solid" id="saConfirmYes">Yes, reset</button>
            </span>
        </div>

        <div class="sa-confirm" id="saLeave" hidden>
            <span>You have unsaved changes for <strong id="saLeaveDate"></strong>.</span>
            <span class="sa-confirm-actions">
                <button type="button" class="sa-btn" id="saLeaveStay">Stay</button>
                <button type="button" class="sa-btn sa-danger" id="saLeaveDiscard">Discard</button>
                <button type="button" class="sa-btn sa-primary" id="saLeaveSave">Save and continue</button>
            </span>
        </div>

        <div class="sa-error" id="saLoadError" hidden>
            Could not load attendance for this date.
            <button type="button" class="sa-link" id="saReload">Try again</button>
        </div>

        <ul class="sa-list" id="saList">
            @foreach ($students as $index => $student)
                <li class="sa-row" data-id="{{ $student->id }}" data-status=""
                    data-name="{{ mb_strtolower($student->name) }}">
                    <span class="sa-num">{{ $index + 1 }}</span>
                    <span class="sa-avatar">{{ mb_strtoupper(mb_substr($student->name, 0, 2)) }}</span>
                    <span class="sa-name">{{ $student->name }}</span>
                    <div class="sa-seg" role="group" aria-label="Status for {{ $student->name }}">
                        <button type="button" data-set="present" aria-pressed="false" disabled>Present</button>
                        <button type="button" data-set="absent" aria-pressed="false" disabled>Absent</button>
                        <button type="button" data-set="permission" aria-pressed="false" disabled>Permission</button>
                    </div>
                    <input type="text" class="sa-input sa-note" maxlength="255" disabled
                        placeholder="Add a note..." aria-label="Note for {{ $student->name }}">
                </li>
            @endforeach
        </ul>
        <div class="sa-empty" id="saEmpty" hidden>No students match.</div>

        @unless ($attLocked)
            <div class="sa-bar" id="saBar">
                <span class="sa-bar-text" id="saBarText" role="status" aria-live="polite">No changes to save</span>
                <span class="sa-confirm-actions">
                    <button type="button" class="sa-btn" id="saDiscard" disabled>Discard</button>
                    <button type="button" class="sa-btn sa-primary" id="saSubmit" disabled>Save attendance</button>
                </span>
            </div>
            <p class="sa-hint">Nothing is saved until you click <strong>Save attendance</strong>. Click a selected status again to clear it.</p>
        @endunless
    </div>
</div>

@push('styles')
    <style>
        .sa {
            --sa-bg: #fff; --sa-soft: #f6f7fb; --sa-line: #e6e8f0; --sa-text: #1f2333; --sa-muted: #6b7185;
            --sa-accent: #754ffe; --sa-present: #15803d; --sa-absent: #dc2626; --sa-permission: #b45309;
            background: var(--sa-bg); color: var(--sa-text); border-radius: 14px; padding: 20px;
        }
        [data-theme="dark"] .sa, [data-bs-theme="dark"] .sa {
            --sa-bg: #171a27; --sa-soft: #1f2334; --sa-line: #30354a; --sa-text: #e9ebf5; --sa-muted: #9aa0b8;
            --sa-accent: #9b82ff;
        }
        .sa [hidden] { display: none !important; }
        .sa-head { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .sa .sa-title { margin: 0 0 4px; font-weight: 700; color: var(--sa-text); }
        .sa-sub { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; font-size: 13px; color: var(--sa-muted); }
        .sa-save:not(:empty) { padding: 2px 10px; border-radius: 99px; background: var(--sa-soft); font-weight: 600; }
        .sa-save[data-state="saved"] { color: var(--sa-present); }
        .sa-save[data-state="saving"] { color: var(--sa-accent); }
        .sa-save[data-state="error"] { color: var(--sa-absent); }
        .sa-link { border: 0; background: none; padding: 0; color: var(--sa-accent); font-weight: 600; text-decoration: underline; }
        .sa-datenav, .sa-toolbar, .sa-confirm-actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .sa-input { border: 1px solid var(--sa-line); background: var(--sa-bg); color: var(--sa-text); border-radius: 9px; padding: 7px 12px; font-size: 14px; min-height: 38px; }
        .sa-input:focus, .sa button:focus-visible { outline: 2px solid var(--sa-accent); outline-offset: 1px; }
        .sa-dp { position: relative; }
        .sa-dp-trigger { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-width: 185px; }
        .sa-dp-trigger i { color: var(--sa-accent); }
        .sa-dp-trigger[aria-expanded="true"] { border-color: var(--sa-accent); box-shadow: 0 0 0 3px rgba(117, 79, 254, .18); }
        .sa-dp-pop { position: absolute; top: calc(100% + 8px); left: 50%; transform: translateX(-50%); z-index: 1040; width: 308px; padding: 14px; background: var(--sa-bg); border: 1px solid var(--sa-line); border-radius: 16px; box-shadow: 0 18px 45px rgba(17, 20, 45, .18); animation: saPop .14s ease-out; }
        @keyframes saPop { from { opacity: 0; margin-top: -6px; } to { opacity: 1; margin-top: 0; } }
        .sa-dp-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; font-size: 15px; }
        .sa-dp-nav { width: 32px; height: 32px; border: 0; border-radius: 50%; background: transparent; color: var(--sa-muted); font-size: 22px; line-height: 1; }
        .sa-dp-nav:hover { background: var(--sa-soft); color: var(--sa-text); }
        .sa-dp-week, .sa-dp-grid { display: grid; grid-template-columns: repeat(7, 1fr); justify-items: center; row-gap: 2px; }
        .sa-dp-week { margin-bottom: 4px; font-size: 11px; font-weight: 700; color: var(--sa-muted); text-transform: uppercase; }
        .sa-dp-day { position: relative; width: 36px; height: 36px; padding: 0; border: 0; border-radius: 50%; background: transparent; color: var(--sa-text); font-size: 13px; font-weight: 600; }
        .sa-dp-day:hover { background: var(--sa-soft); }
        .sa-dp-day.is-out { color: var(--sa-muted); opacity: .45; }
        .sa-dp-day.is-today { box-shadow: inset 0 0 0 1.5px var(--sa-accent); color: var(--sa-accent); }
        .sa-dp-day[aria-pressed="true"] { background: var(--sa-accent); color: #fff; opacity: 1; box-shadow: none; }
        .sa-dp-day.has-data::after { content: ""; position: absolute; left: 50%; bottom: 4px; width: 5px; height: 5px; margin-left: -2.5px; border-radius: 50%; background: #22c55e; }
        .sa-dp-day[aria-pressed="true"].has-data::after { background: #fff; }
        .sa-dp-foot { display: flex; align-items: center; justify-content: space-between; margin-top: 10px; padding-top: 10px; border-top: 1px solid var(--sa-line); font-size: 12px; color: var(--sa-muted); }
        .sa-dp-dot { display: inline-block; width: 6px; height: 6px; margin-right: 4px; border-radius: 50%; background: #22c55e; vertical-align: middle; }
        .sa-btn { border: 1px solid var(--sa-line); background: var(--sa-bg); color: var(--sa-text); border-radius: 9px; padding: 0 14px; min-height: 38px; font-size: 14px; font-weight: 600; }
        .sa-btn:hover:not(:disabled) { background: var(--sa-soft); }
        .sa-btn:disabled { opacity: .5; }
        .sa-icon { width: 38px; padding: 0; font-size: 22px; line-height: 1; }
        .sa-primary, .sa-primary:hover:not(:disabled) { background: var(--sa-accent); border-color: var(--sa-accent); color: #fff; }
        .sa-danger { color: var(--sa-absent); }
        .sa-danger-solid, .sa-danger-solid:hover:not(:disabled) { background: #dc2626; border-color: #dc2626; color: #fff; }
        .sa-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .sa-stat { border: 1px solid var(--sa-line); background: var(--sa-soft); border-radius: 12px; padding: 10px 6px; display: flex; flex-direction: column; align-items: center; color: var(--sa-muted); }
        .sa-stat[aria-pressed="true"] { border-color: var(--sa-accent); box-shadow: 0 0 0 1px var(--sa-accent); }
        .sa-stat-num { font-size: 24px; font-weight: 700; line-height: 1.2; color: var(--sa-text); }
        .sa-stat[data-filter="present"] .sa-stat-num { color: var(--sa-present); }
        .sa-stat[data-filter="absent"] .sa-stat-num { color: var(--sa-absent); }
        .sa-stat[data-filter="permission"] .sa-stat-num { color: var(--sa-permission); }
        .sa-stat-label { font-size: 12px; font-weight: 600; }
        .sa-progress { display: flex; height: 6px; border-radius: 99px; overflow: hidden; background: var(--sa-line); margin: 12px 0 16px; }
        .sa-progress i { width: 0; transition: width .25s; }
        .sa-progress [data-bar="present"] { background: var(--sa-present); }
        .sa-progress [data-bar="absent"] { background: var(--sa-absent); }
        .sa-progress [data-bar="permission"] { background: var(--sa-permission); }
        .sa-toolbar { margin-bottom: 12px; }
        .sa-search { flex: 1 1 200px; }
        .sa-confirm, .sa-error { display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; align-items: center; border: 1px solid var(--sa-absent); border-radius: 10px; padding: 10px 14px; margin-bottom: 12px; font-size: 14px; }
        .sa-list { list-style: none; margin: 0; padding: 0; border: 1px solid var(--sa-line); border-radius: 12px; overflow: hidden; }
        .sa-row { display: grid; grid-template-columns: 24px 38px minmax(90px, 1fr) auto minmax(130px, 200px); gap: 12px; align-items: center; padding: 10px 14px; border-top: 1px solid var(--sa-line); margin: 0; }
        .sa-row:first-child { border-top: 0; }
        .sa-row[data-status="present"] { box-shadow: inset 4px 0 0 var(--sa-present); }
        .sa-row[data-status="absent"] { box-shadow: inset 4px 0 0 var(--sa-absent); }
        .sa-row[data-status="permission"] { box-shadow: inset 4px 0 0 var(--sa-permission); }
        .sa-num { font-size: 12px; color: var(--sa-muted); text-align: center; }
        .sa-avatar { width: 38px; height: 38px; border-radius: 50%; display: grid; place-items: center; background: var(--sa-soft); border: 1px solid var(--sa-line); font-size: 12px; font-weight: 700; color: var(--sa-muted); }
        .sa-name { font-weight: 600; text-transform: capitalize; overflow-wrap: anywhere; }
        .sa-seg { display: inline-flex; background: var(--sa-soft); border: 1px solid var(--sa-line); border-radius: 10px; padding: 3px; gap: 3px; }
        .sa-seg button { border: 0; background: transparent; color: var(--sa-muted); border-radius: 8px; padding: 6px 11px; font-size: 13px; font-weight: 600; min-height: 32px; }
        .sa-seg button:hover:not(:disabled) { color: var(--sa-text); background: var(--sa-bg); }
        .sa-seg button[aria-pressed="true"] { color: #fff; }
        .sa-seg button[data-set="present"][aria-pressed="true"] { background: #15803d; }
        .sa-seg button[data-set="absent"][aria-pressed="true"] { background: #dc2626; }
        .sa-seg button[data-set="permission"][aria-pressed="true"] { background: #b45309; }
        .sa-seg button:disabled { cursor: default; opacity: .65; }
        .sa-note { width: 100%; min-width: 0; }
        .sa-note:disabled { background: var(--sa-soft); }
        .sa-list[aria-busy="true"] { opacity: .55; }
        .sa-bar { position: sticky; bottom: 10px; z-index: 20; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between; margin-top: 12px; padding: 10px 14px; border: 1px solid var(--sa-line); border-radius: 12px; background: var(--sa-bg); box-shadow: 0 8px 24px rgba(17, 20, 45, .12); }
        .sa-bar.is-dirty { border-color: var(--sa-accent); }
        .sa-bar-text { font-size: 14px; font-weight: 600; color: var(--sa-muted); }
        .sa-bar.is-dirty .sa-bar-text { color: var(--sa-text); }
        .sa-row.is-changed .sa-num { color: var(--sa-accent); font-weight: 800; }
        .sa-row.is-changed { background: rgba(117, 79, 254, .06); }
        .sa-empty { text-align: center; color: var(--sa-muted); padding: 24px; }
        .sa-hint { margin: 10px 0 0; font-size: 12px; color: var(--sa-muted); }
        /* The tab sits in a narrow column, so rows wrap well before phone width */
        @media (max-width: 1399px) {
            .sa-row { grid-template-columns: 24px 38px minmax(0, 1fr) auto; }
            .sa-note { grid-column: 3 / -1; }
        }
        @media (max-width: 575px) {
            .sa { padding: 12px; }
            .sa-stats { grid-template-columns: repeat(2, 1fr); }
            .sa-row { grid-template-columns: 38px minmax(0, 1fr); padding: 12px; }
            .sa-num { display: none; }
            .sa-seg, .sa-note { grid-column: 1 / -1; }
            .sa-seg { display: flex; }
            .sa-seg button { flex: 1; min-height: 40px; }
            .sa-datenav { width: 100%; }
            .sa-dp { flex: 1; }
            .sa-dp-trigger { width: 100%; min-width: 0; }
            #saToday { width: 100%; }
            .sa-dp-pop { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const root = document.getElementById('saRoot');
            if (!root) return;

            const cfg = {
                courseId: @json($course->id),
                locked: @json($attLocked),
                timezone: @json(config('app.timezone')),
                token: @json(csrf_token()),
                getUrl: @json(route('instructor.student-attendance.get')),
                saveUrl: @json(route('instructor.student-attendance.store')),
                resetUrl: @json(route('instructor.student-attendance.reset')),
                logUrl: @json(route('instructor.student-attendance.session-log')),
            };

            const $ = id => document.getElementById(id);
            const list = $('saList');
            const rows = Array.from(list.querySelectorAll('.sa-row'));
            const rowById = new Map(rows.map(r => [r.dataset.id, r]));
            const dateInput = $('saDate');

            // Edits stay in "draft" until the teacher clicks Save
            const draft = new Map(); // studentId => record that differs from what is saved
            let saved = new Map(); // studentId => {status, note} as stored on the server
            let busy = false;
            let leaveTo = null; // date waiting for the unsaved-changes answer
            let currentDate = dateInput.value;
            let loadSeq = 0;
            let ready = false;
            let filter = null;

            const today = () => new Intl.DateTimeFormat('en-CA', {
                timeZone: cfg.timezone, year: 'numeric', month: '2-digit', day: '2-digit'
            }).format(new Date());
            const toUtc = s => new Date(s + 'T00:00:00Z');
            const shift = (s, days) => {
                const d = toUtc(s);
                d.setUTCDate(d.getUTCDate() + days);
                return d.toISOString().slice(0, 10);
            };
            const pretty = s => toUtc(s).toLocaleDateString('en-GB', {
                timeZone: 'UTC', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            });

            function setSaveState(state, text) {
                $('saSave').dataset.state = state;
                $('saSave').textContent = text;
            }

            function updateBar() {
                if (cfg.locked) return;
                const n = draft.size;
                $('saBar').classList.toggle('is-dirty', n > 0);
                $('saBarText').textContent = busy ? 'Saving...' :
                    n ? `${n} unsaved change${n > 1 ? 's' : ''}` : 'No changes to save';
                $('saSubmit').disabled = $('saDiscard').disabled = !ready || busy || !n;
            }

            /* ---------- rendering ---------- */
            function paint(row, status) {
                row.dataset.status = status;
                row.querySelectorAll('[data-set]').forEach(b =>
                    b.setAttribute('aria-pressed', String(b.dataset.set === status)));
            }

            function setEnabled(on) {
                ready = on;
                root.querySelectorAll('.sa-seg button, .sa-note').forEach(el => el.disabled = !on || cfg.locked);
                ['saMarkRest', 'saReset'].forEach(id => $(id) && ($(id).disabled = !on));
            }

            function refresh() {
                const count = { present: 0, absent: 0, permission: 0, unmarked: 0 };
                rows.forEach(r => count[r.dataset.status || 'unmarked']++);
                Object.entries(count).forEach(([k, v]) => {
                    root.querySelector(`[data-count="${k}"]`).textContent = v;
                    const bar = root.querySelector(`[data-bar="${k}"]`);
                    if (bar) bar.style.width = rows.length ? (v / rows.length * 100) + '%' : '0';
                });
                if ($('saMarkRest')) $('saMarkRest').disabled = !ready || count.unmarked === 0;
                updateBar();
                applyFilter();
            }

            function applyFilter() {
                const q = $('saSearch').value.trim().toLowerCase();
                let shown = 0;
                rows.forEach(r => {
                    // never hide the row being typed in
                    const match = r.contains(document.activeElement) ||
                        (r.dataset.name.includes(q) && (!filter || (r.dataset.status || 'unmarked') === filter));
                    r.hidden = !match;
                    if (match) shown++;
                });
                $('saEmpty').hidden = shown > 0;
            }

            /* ---------- network ---------- */
            async function request(url, options = {}) {
                const res = await fetch(url, {
                    credentials: 'same-origin',
                    cache: 'no-store',
                    ...options,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': cfg.token,
                        ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                    },
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok || data.success === false) {
                    const err = new Error(res.status === 419 || res.status === 401 ?
                        'Your session expired. Reload the page.' :
                        (data.message || 'Could not reach the server.'));
                    err.status = res.status;
                    throw err;
                }
                return data;
            }

            const post = (url, body) => request(url, { method: 'POST', body: JSON.stringify(body) });

            function syncReports(reports) {
                Object.entries(reports || {}).forEach(([id, r]) => {
                    const tr = document.getElementById('report-row-' + id);
                    if (!tr) return;
                    tr.querySelector('.present').textContent = r.present;
                    tr.querySelector('.absent').textContent = r.absent;
                    tr.querySelector('.total-score').textContent = r.total_score;
                    const badge = tr.querySelector('.badge');
                    badge.textContent = r.result.charAt(0).toUpperCase() + r.result.slice(1);
                    badge.classList.toggle('bg-success', r.result === 'pass');
                    badge.classList.toggle('bg-danger', r.result !== 'pass');
                });
                if (window.reloadSessionLog) window.reloadSessionLog();
            }

            function show(row, rec) {
                paint(row, !rec || rec.status === 'unmarked' ? '' : rec.status);
                row.querySelector('.sa-note').value = (rec && rec.note) || '';
                row.classList.remove('is-changed');
            }

            // Remember an edit on screen; nothing is sent to the server yet
            function stage(row) {
                const id = row.dataset.id;
                const status = row.dataset.status || 'unmarked';
                const note = row.querySelector('.sa-note').value;
                const was = saved.get(id) || { status: 'unmarked', note: '' };
                const changed = status !== was.status || note !== (was.note || '');
                if (changed) draft.set(id, { student_id: Number(id), status, note });
                else draft.delete(id);
                row.classList.toggle('is-changed', changed);
                setSaveState('idle', '');
                updateBar();
            }

            function discard() {
                draft.clear();
                rows.forEach(r => show(r, saved.get(r.dataset.id)));
                refresh();
            }

            async function save() {
                if (!draft.size) return true;
                if (busy) return false;
                busy = true;
                setEnabled(false);
                updateBar();
                let ok = false;
                try {
                    const data = await post(cfg.saveUrl, {
                        course_id: cfg.courseId,
                        date: currentDate,
                        attendances: Array.from(draft.values()),
                    });
                    draft.forEach((rec, id) => {
                        saved.set(id, rec);
                        rowById.get(id).classList.remove('is-changed');
                    });
                    draft.clear();
                    setSaveState('saved', 'Attendance saved');
                    syncReports(data.reports);
                    ok = true;
                } catch (e) {
                    setSaveState('error', 'Not saved: ' + e.message); // the draft is kept
                }
                busy = false;
                setEnabled(true);
                refresh();
                return ok;
            }

            async function load() {
                const seq = ++loadSeq;
                const date = currentDate;
                setEnabled(false);
                list.setAttribute('aria-busy', 'true');
                $('saLoadError').hidden = true;
                $('saConfirm').hidden = true;
                $('saLeave').hidden = true;
                draft.clear();
                saved = new Map();
                $('saDpText').textContent = toUtc(date).toLocaleDateString('en-GB', {
                    timeZone: 'UTC', weekday: 'short', day: 'numeric', month: 'short', year: 'numeric'
                });
                $('saDateLabel').textContent = (date === today() ? 'Today, ' : '') + pretty(date);
                rows.forEach(r => show(r, null));
                refresh();
                try {
                    const res = await request(cfg.getUrl + '?' + new URLSearchParams({
                        course_id: cfg.courseId, date
                    }));
                    if (seq !== loadSeq) return; // a newer date was picked meanwhile
                    saved = new Map(Object.entries(res.data || {}));
                    rows.forEach(r => show(r, saved.get(r.dataset.id)));
                    setEnabled(true);
                } catch (e) {
                    // stay disabled: editing a blank sheet could overwrite real records
                    if (seq !== loadSeq) return;
                    $('saLoadError').hidden = false;
                }
                list.removeAttribute('aria-busy');
                refresh();
            }

            function goTo(date) {
                if (!date || busy) return;
                if (draft.size) {
                    leaveTo = date;
                    $('saLeaveDate').textContent = pretty(currentDate);
                    $('saLeave').hidden = false;
                    $('saLeave').scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    return;
                }
                currentDate = date;
                dateInput.value = date;
                load();
            }

            /* ---------- events ---------- */
            list.addEventListener('click', e => {
                const btn = e.target.closest('[data-set]');
                if (!btn || !ready || cfg.locked) return;
                const row = btn.closest('.sa-row');
                paint(row, row.dataset.status === btn.dataset.set ? '' : btn.dataset.set);
                stage(row);
                refresh();
            });
            list.addEventListener('input', e => {
                if (ready && !cfg.locked && e.target.classList.contains('sa-note')) stage(e.target.closest('.sa-row'));
            });
            list.addEventListener('keydown', e => {
                if (e.key !== 'Enter' || !e.target.classList.contains('sa-note')) return;
                const visible = rows.filter(r => !r.hidden);
                const next = visible[visible.indexOf(e.target.closest('.sa-row')) + 1];
                if (next) next.querySelector('.sa-note').focus();
                else e.target.blur();
            });

            /* ---------- date picker ---------- */
            const pop = $('saDpPop');
            const trigger = $('saDpTrigger');
            let viewMonth = currentDate; // any day inside the month on screen
            let cursor = currentDate; // keyboard focus
            let recorded = new Set();

            const addMonths = (s, n) => {
                const d = toUtc(s);
                const day = d.getUTCDate();
                d.setUTCDate(1);
                d.setUTCMonth(d.getUTCMonth() + n);
                const last = new Date(Date.UTC(d.getUTCFullYear(), d.getUTCMonth() + 1, 0)).getUTCDate();
                d.setUTCDate(Math.min(day, last));
                return d.toISOString().slice(0, 10);
            };

            function drawCalendar() {
                const month = viewMonth.slice(0, 7);
                const first = month + '-01';
                const start = shift(first, -((toUtc(first).getUTCDay() + 6) % 7)); // weeks start Monday
                const now = today();
                $('saDpTitle').textContent = toUtc(first).toLocaleDateString('en-GB', {
                    timeZone: 'UTC', month: 'long', year: 'numeric'
                });
                $('saDpGrid').replaceChildren(...Array.from({ length: 42 }, (_, i) => {
                    const day = shift(start, i);
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'sa-dp-day';
                    b.classList.toggle('is-out', day.slice(0, 7) !== month);
                    b.classList.toggle('is-today', day === now);
                    b.classList.toggle('has-data', recorded.has(day));
                    b.dataset.day = day;
                    b.tabIndex = day === cursor ? 0 : -1;
                    b.textContent = Number(day.slice(8));
                    b.setAttribute('aria-pressed', String(day === currentDate));
                    b.setAttribute('aria-label', pretty(day) + (recorded.has(day) ? ', attendance recorded' : ''));
                    return b;
                }));
            }

            const focusCursor = () => $('saDpGrid').querySelector(`[data-day="${cursor}"]`)?.focus();

            function closePicker(refocus) {
                if (pop.hidden) return;
                pop.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
                if (refocus) trigger.focus();
            }

            async function openPicker() {
                viewMonth = cursor = currentDate;
                pop.hidden = false;
                trigger.setAttribute('aria-expanded', 'true');
                drawCalendar();
                focusCursor();
                try {
                    const res = await request(cfg.logUrl + '?' + new URLSearchParams({ course_id: cfg.courseId }));
                    recorded = new Set((res.sessions || []).map(s => String(s.date).slice(0, 10)));
                } catch (e) {
                    return; // the calendar still works without the dots
                }
                if (pop.hidden) return;
                const hadFocus = pop.contains(document.activeElement);
                drawCalendar();
                if (hadFocus) focusCursor();
            }

            function pick(date) {
                closePicker(true);
                if (date !== currentDate) goTo(date);
            }

            trigger.addEventListener('click', () => pop.hidden ? openPicker() : closePicker(false));
            $('saDpPrev').addEventListener('click', () => {
                viewMonth = cursor = addMonths(viewMonth, -1);
                drawCalendar();
            });
            $('saDpNext').addEventListener('click', () => {
                viewMonth = cursor = addMonths(viewMonth, 1);
                drawCalendar();
            });
            $('saDpToday').addEventListener('click', () => pick(today()));
            $('saDpGrid').addEventListener('click', e => {
                const day = e.target.closest('[data-day]');
                if (day) pick(day.dataset.day);
            });
            $('saDpGrid').addEventListener('keydown', e => {
                const move = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 }[e.key];
                const page = { PageUp: -1, PageDown: 1 }[e.key];
                if (!move && !page) return;
                e.preventDefault();
                cursor = viewMonth = move ? shift(cursor, move) : addMonths(cursor, page);
                drawCalendar();
                focusCursor();
            });
            pop.addEventListener('keydown', e => {
                if (e.key === 'Escape') closePicker(true);
            });
            // composedPath still holds the clicked day after the grid has been redrawn
            document.addEventListener('click', e => {
                if (!e.composedPath().includes(trigger.parentElement)) closePicker(false);
            });
            trigger.parentElement.addEventListener('focusout', e => {
                if (e.relatedTarget && !trigger.parentElement.contains(e.relatedTarget)) closePicker(false);
            });

            root.querySelectorAll('[data-shift]').forEach(b =>
                b.addEventListener('click', () => goTo(shift(currentDate, Number(b.dataset.shift)))));
            $('saToday').addEventListener('click', () => goTo(today()));
            $('saReload').addEventListener('click', load);
            $('saSubmit')?.addEventListener('click', save);
            $('saDiscard')?.addEventListener('click', discard);
            $('saLeaveStay').addEventListener('click', () => $('saLeave').hidden = true);
            $('saLeaveDiscard').addEventListener('click', () => {
                draft.clear();
                goTo(leaveTo);
            });
            $('saLeaveSave').addEventListener('click', async () => {
                $('saLeave').hidden = true;
                if (await save()) goTo(leaveTo);
            });
            $('saSearch').addEventListener('input', applyFilter);
            root.querySelectorAll('.sa-stat').forEach(b => b.addEventListener('click', () => {
                filter = filter === b.dataset.filter ? null : b.dataset.filter;
                root.querySelectorAll('.sa-stat').forEach(s =>
                    s.setAttribute('aria-pressed', String(s.dataset.filter === filter)));
                applyFilter();
            }));

            $('saMarkRest')?.addEventListener('click', () => {
                rows.filter(r => !r.dataset.status).forEach(r => {
                    paint(r, 'present');
                    stage(r);
                });
                refresh();
            });
            $('saReset')?.addEventListener('click', () => {
                $('saConfirmDate').textContent = pretty(currentDate);
                $('saConfirm').hidden = false;
            });
            $('saConfirmNo').addEventListener('click', () => $('saConfirm').hidden = true);
            $('saConfirmYes').addEventListener('click', async () => {
                const date = currentDate;
                $('saConfirm').hidden = true;
                setEnabled(false);
                try {
                    setSaveState('saving', 'Resetting...');
                    const data = await post(cfg.resetUrl, { course_id: cfg.courseId, date });
                    syncReports(data.reports);
                    setSaveState('saved', 'Day reset');
                } catch (e) {
                    setSaveState('idle', '');
                    alert('Reset failed: ' + e.message);
                }
                load();
            });

            window.addEventListener('beforeunload', e => {
                if (!draft.size) return;
                e.preventDefault();
                e.returnValue = '';
            });

            load();
        });
    </script>
@endpush
