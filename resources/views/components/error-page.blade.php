@props(['code' => '500', 'title' => 'Something went wrong', 'message' => 'Please try again in a moment.'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} &mdash; ICT Center</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f3f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #1f2937;
            padding: 24px;
        }
        .card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.10);
            padding: 44px 40px 36px;
            text-align: center;
        }
        .icon {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #fef2f2;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
        }
        .icon svg { width: 32px; height: 32px; }
        .code {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 10px;
        }
        h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 12px;
            color: #111827;
        }
        p.msg {
            font-size: 16px;
            line-height: 1.6;
            color: #4b5563;
            margin: 0 0 28px;
        }
        .actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: 11px 22px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .btn-primary { background: #4338ca; color: #fff; }
        .btn-primary:hover { background: #3730a3; }
        .btn-secondary { background: #fff; color: #374151; border-color: #e5e7eb; }
        .btn-secondary:hover { background: #f9fafb; }
        .ref {
            margin-top: 26px;
            font-size: 12px;
            color: #b0b6c0;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
        </div>
        <div class="code">Error {{ $code }}</div>
        <h1>{{ $title }}</h1>
        <p class="msg">{{ $message }}</p>
        <div class="actions">
            <a class="btn btn-secondary" href="javascript:history.back()">Go Back</a>
            <a class="btn btn-primary" href="{{ auth()->check() && auth()->user()->role === 'staff' ? route('staff.dashboard') : route('home') }}">Go to Dashboard</a>
        </div>
        <div class="ref">Reference: {{ now()->format('Ymd-His') }}-{{ strtoupper(substr(md5(uniqid('', true)), 0, 6)) }} &middot; if this keeps happening, share this reference with the IT team.</div>
    </div>
</body>
</html>
