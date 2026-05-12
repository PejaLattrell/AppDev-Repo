<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskMaster</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;0,9..144,600;1,9..144,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Canvas */
            --bg:           #f4f1eb;
            --surface:      #ffffff;
            --surface2:     #f9f7f3;
            --sidebar-bg:   #ffffff;

            /* Borders & shadows */
            --border:       #e8e4da;
            --border-mid:   #d8d3c8;
            --shadow-sm:    0 1px 3px rgba(60,50,30,0.06), 0 1px 2px rgba(60,50,30,0.04);
            --shadow-md:    0 4px 12px rgba(60,50,30,0.08), 0 2px 4px rgba(60,50,30,0.05);
            --shadow-card:  0 2px 8px rgba(60,50,30,0.07);

            /* Accent — Forest green */
            --accent:       #2f6b45;
            --accent-light: #eaf3ee;
            --accent-mid:   #4a9464;
            --accent-hover: #245838;

            /* Text */
            --text:         #1c1a16;
            --text-2:       #4a4640;
            --text-3:       #8a847a;
            --text-inv:     #ffffff;

            /* Priority */
            --high:         #c13b2a;
            --high-bg:      #fdf0ee;
            --medium:       #b86d0e;
            --medium-bg:    #fdf4e6;
            --low:          #2f6b45;
            --low-bg:       #eaf3ee;

            --radius-sm:    6px;
            --radius:       10px;
            --radius-lg:    14px;
            --sidebar-w:    256px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ════════════════════════════
           SIDEBAR
        ════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            height: 100vh;
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: width 0.28s cubic-bezier(.4,0,.2,1);
            overflow: hidden;
            z-index: 30;
        }

        .sidebar.collapsed { width: 64px; }

        /* Logo */
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 28px 20px 24px;
            border-bottom: 1px solid var(--border);
            text-decoration: none;
        }

        .logo-mark {
            width: 36px;
            height: 36px;
            background: var(--accent);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
        }

        .logo-mark::after {
            content: '';
            position: absolute;
            inset: 3px;
            border: 1.5px solid rgba(255,255,255,0.3);
            border-radius: 3px;
        }

        .logo-mark span {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            position: relative;
            z-index: 1;
        }

        .logo-wordmark {
            font-family: 'Fraunces', serif;
            font-size: 1.15rem;
            font-weight: 500;
            color: var(--text);
            letter-spacing: -0.02em;
            white-space: nowrap;
            opacity: 1;
            transition: opacity 0.15s;
        }

        .sidebar.collapsed .logo-wordmark { opacity: 0; pointer-events: none; }

        /* Nav */
        .nav-body {
            flex: 1;
            padding: 20px 12px;
            overflow-y: auto;
            scrollbar-width: none;
        }

        .nav-group { margin-bottom: 28px; }

        .nav-group-label {
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--text-3);
            padding: 0 8px;
            margin-bottom: 6px;
            white-space: nowrap;
            opacity: 1;
            transition: opacity 0.15s;
        }

        .sidebar.collapsed .nav-group-label { opacity: 0; }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 10px;
            border-radius: var(--radius-sm);
            color: var(--text-2);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 400;
            transition: background 0.15s, color 0.15s;
            white-space: nowrap;
            margin-bottom: 2px;
            position: relative;
        }

        .nav-link:hover {
            background: var(--accent-light);
            color: var(--accent);
        }

        .nav-link.active {
            background: var(--accent-light);
            color: var(--accent);
            font-weight: 500;
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 6px;
            bottom: 6px;
            width: 3px;
            background: var(--accent);
            border-radius: 0 3px 3px 0;
        }

        /* Priority Dropdown */
        .priority-dropdown {
            overflow: hidden;
            height: 0;
            transition: height 0.3s ease;
        }

        .priority-dropdown.open {
            height: auto;
            margin-bottom: 10px;
        }

        .dropdown-trigger {
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 10px;
            border-radius: var(--radius-sm);
            color: var(--text-2);
            font-size: 0.875rem;
            transition: background 0.15s;
        }

        .dropdown-trigger:hover {
            background: var(--accent-light);
            color: var(--accent);
        }

        .dropdown-arrow {
            width: 14px;
            height: 14px;
            transition: transform 0.3s;
        }

        .priority-dropdown.open + .dropdown-trigger .dropdown-arrow,
        .dropdown-trigger.active .dropdown-arrow {
            transform: rotate(180deg);
        }

        .dropdown-content {
            padding-left: 14px;
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            stroke-width: 1.8;
            flex-shrink: 0;
        }

        .nav-text { transition: opacity 0.15s; }
        .sidebar.collapsed .nav-text { opacity: 0; }

        .priority-pip {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .pip-high   { background: var(--high); }
        .pip-medium { background: var(--medium); }
        .pip-low    { background: var(--low); }

        /* Sidebar footer */
        .sidebar-footer {
            padding: 14px 12px;
            border-top: 1px solid var(--border);
        }

        .collapse-btn {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            padding: 9px 10px;
            background: none;
            border: none;
            cursor: pointer;
            border-radius: var(--radius-sm);
            color: var(--text-3);
            font-family: inherit;
            font-size: 0.875rem;
            transition: background 0.15s, color 0.15s;
        }

        .collapse-btn:hover { background: var(--surface2); color: var(--text-2); }

        .collapse-icon {
            width: 18px;
            height: 18px;
            stroke-width: 1.8;
            flex-shrink: 0;
            transition: transform 0.28s;
        }

        .sidebar.collapsed .collapse-icon { transform: rotate(180deg); }
        .collapse-label { transition: opacity 0.15s; white-space: nowrap; }
        .sidebar.collapsed .collapse-label { opacity: 0; }

        /* ════════════════════════════
           MAIN
        ════════════════════════════ */
        .main {
            flex: 1;
            min-width: 0;
            padding: 52px 48px 100px;
            display: flex;
            justify-content: center;
        }

        .page {
            width: 100%;
            max-width: 700px;
        }

        /* Page header */
        .page-header {
            margin-bottom: 40px;
            animation: fadeUp 0.5s ease both;
        }

        .page-eyebrow {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 8px;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: clamp(2rem, 4vw, 2.9rem);
            font-weight: 500;
            color: var(--text);
            letter-spacing: -0.03em;
            line-height: 1.1;
        }

        .page-title em {
            font-style: italic;
            color: var(--accent);
        }

        .page-sub {
            margin-top: 8px;
            font-size: 0.875rem;
            color: var(--text-3);
            font-weight: 300;
        }

        /* ── Flash ── */
        .flash {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 18px;
            margin-bottom: 24px;
            background: var(--low-bg);
            border: 1px solid #b8ddc7;
            border-radius: var(--radius);
            color: var(--low);
            font-size: 0.855rem;
            font-weight: 500;
            animation: fadeUp 0.3s ease both;
        }

        .flash-close {
            background: none;
            border: none;
            cursor: pointer;
            color: inherit;
            opacity: 0.5;
            font-size: 1.15rem;
            line-height: 1;
            padding: 2px 4px;
            transition: opacity 0.2s;
        }

        .flash-close:hover { opacity: 1; }

        /* ── Add Panel ── */
        .add-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 26px 28px 28px;
            margin-bottom: 32px;
            box-shadow: var(--shadow-sm);
            animation: fadeUp 0.5s 0.07s ease both;
        }

        .panel-title {
            font-family: 'Fraunces', serif;
            font-size: 1.05rem;
            font-weight: 500;
            color: var(--text-2);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .panel-title::before {
            content: '';
            display: block;
            width: 4px;
            height: 16px;
            background: var(--accent);
            border-radius: 2px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1.2fr auto;
            gap: 10px;
            align-items: end;
        }

        .field { display: flex; flex-direction: column; gap: 6px; }

        .field-label {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-3);
        }

        input[type="text"],
        input[type="datetime-local"],
        select {
            width: 100%;
            padding: 10px 13px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 400;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s, background 0.18s;
            -webkit-appearance: none;
            appearance: none;
        }

        input::placeholder { color: var(--text-3); }

        input:focus, select:focus {
            background: var(--surface);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(47,107,69,0.1);
        }

        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='7' fill='none'%3E%3Cpath d='M1 1l4.5 4.5L10 1' stroke='%238a847a' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 32px;
            cursor: pointer;
        }

        .task-description-input {
            margin-bottom: 12px;
        }

        .task-description-input input {
            font-size: 0.95rem;
        }

        .btn-add {
            padding: 11px 22px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.18s, transform 0.12s, box-shadow 0.18s;
            box-shadow: 0 2px 6px rgba(47,107,69,0.25);
        }

        .btn-add:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(47,107,69,0.3);
        }

        .btn-add:active { transform: translateY(0); }

        /* ── Section header ── */
        .section-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            animation: fadeUp 0.5s 0.12s ease both;
        }

        .section-head h2 {
            font-family: 'Fraunces', serif;
            font-size: 0.95rem;
            font-weight: 500;
            font-style: italic;
            color: var(--text-3);
            white-space: nowrap;
        }

        .section-line {
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .task-count {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--text-3);
            background: var(--surface2);
            border: 1px solid var(--border);
            padding: 2px 8px;
            border-radius: 20px;
        }

        /* ── Task Card ── */
        .task-list { list-style: none; }

        .task-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            margin-bottom: 10px;
            box-shadow: var(--shadow-card);
            overflow: hidden;
            transition: box-shadow 0.2s, transform 0.2s, border-color 0.2s;
            animation: fadeUp 0.4s ease both;
            position: relative;
        }

        .task-card:nth-child(1) { animation-delay: 0.04s; }
        .task-card:nth-child(2) { animation-delay: 0.08s; }
        .task-card:nth-child(3) { animation-delay: 0.12s; }
        .task-card:nth-child(4) { animation-delay: 0.16s; }
        .task-card:nth-child(5) { animation-delay: 0.20s; }

        .task-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
            border-color: var(--border-mid);
        }

        /* Top priority stripe */
        .task-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
        }

        .task-card.priority-high::before   { background: var(--high); }
        .task-card.priority-medium::before { background: var(--medium); }
        .task-card.priority-low::before    { background: var(--low); }

        .task-card.done { opacity: 0.55; }

        /* Card body */
        .card-body {
            padding: 18px 20px 16px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        /* Check button */
        .check-form { display: contents; }

        .check-btn {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 1.8px solid var(--border-mid);
            background: white;
            cursor: pointer;
            flex-shrink: 0;
            margin-top: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: border-color 0.18s, background 0.18s;
        }

        .check-btn:hover { border-color: var(--accent); }

        .task-card.done .check-btn {
            background: var(--accent);
            border-color: var(--accent);
        }

        .check-icon {
            display: none;
            width: 11px;
            height: 11px;
            stroke: white;
            stroke-width: 2.5;
        }

        .task-card.done .check-icon { display: block; }

        /* Card content */
        .card-content { flex: 1; min-width: 0; }

        .card-title {
            font-size: 0.94rem;
            font-weight: 500;
            color: var(--text);
            line-height: 1.4;
            margin-bottom: 8px;
        }

        .task-card.done .card-title {
            text-decoration: line-through;
            color: var(--text-3);
        }

        .card-tags {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .priority-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            padding: 3px 9px;
            border-radius: 20px;
        }

        .priority-badge::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
        }

        .priority-high   .priority-badge { background: var(--high-bg);   color: var(--high);   }
        .priority-medium .priority-badge { background: var(--medium-bg); color: var(--medium); }
        .priority-low    .priority-badge { background: var(--low-bg);    color: var(--low);    }

        .priority-high   .priority-badge::before { background: var(--high); }
        .priority-medium .priority-badge::before { background: var(--medium); }
        .priority-low    .priority-badge::before { background: var(--low); }

        .due-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.74rem;
            color: var(--text-3);
            font-weight: 400;
        }

        .due-chip svg {
            width: 12px;
            height: 12px;
            stroke: var(--text-3);
            stroke-width: 1.8;
        }

        /* Card footer */
        .card-footer {
            display: flex;
            border-top: 1px solid var(--border);
            background: var(--surface2);
        }

        .card-action {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 12px;
            background: none;
            border: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--text-3);
            cursor: pointer;
            transition: color 0.15s, background 0.15s;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .card-action:not(:last-child) { border-right: 1px solid var(--border); }

        .card-action svg {
            width: 13px;
            height: 13px;
            stroke-width: 1.8;
        }

        .card-action:hover            { color: var(--accent); background: var(--accent-light); }
        .card-action.danger:hover     { color: var(--high); background: var(--high-bg); }
        .card-action.restore:hover    { color: var(--accent); background: var(--accent-light); }

        /* Edit form */
        .edit-form {
            display: none;
            padding: 16px 20px 20px;
            border-top: 1px dashed var(--border-mid);
            background: var(--bg);
        }

        .edit-form.open { display: block; }

        .edit-form .form-row { margin-top: 10px; }

        .btn-save {
            padding: 11px 18px;
            background: transparent;
            color: var(--accent);
            border: 1.5px solid var(--accent);
            border-radius: var(--radius-sm);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.18s, color 0.18s;
        }

        .btn-save:hover { background: var(--accent); color: white; }

        /* ── Empty state ── */
        .empty {
            text-align: center;
            padding: 72px 20px;
            animation: fadeUp 0.5s ease both;
        }

        .empty-art {
            font-family: 'Fraunces', serif;
            font-style: italic;
            font-size: 4rem;
            color: var(--border-mid);
            margin-bottom: 16px;
            line-height: 1;
        }

        .empty p {
            font-size: 0.875rem;
            color: var(--text-3);
            font-weight: 300;
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Responsive ── */
        @media (max-width: 720px) {
            .main { padding: 36px 18px 80px; }
            .form-row { grid-template-columns: 1fr 1fr; }
            .form-row > :last-child { grid-column: span 2; }
            .sidebar { position: fixed; height: 100%; transform: translateX(-100%); box-shadow: var(--shadow-md); }
            .sidebar.mobile-open { transform: translateX(0); }
            .mobile-menu-btn { display: flex; }
        }

        @media (min-width: 721px) {
            .mobile-menu-btn { display: none; }
        }

        .mobile-menu-btn {
            position: fixed;
            top: 16px;
            left: 16px;
            z-index: 40;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow-sm);
        }

        .mobile-menu-btn svg { width: 18px; height: 18px; stroke: var(--text-2); stroke-width: 1.8; }
    </style>
</head>
<body>

<!-- Mobile menu btn -->
<button class="mobile-menu-btn" onclick="document.getElementById('sidebar').classList.toggle('mobile-open')" aria-label="Menu">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
</button>

<!-- ── Sidebar ── -->
<aside class="sidebar" id="sidebar">
    <a class="sidebar-logo" href="{{ route('todos.index') }}">
        <div class="logo-mark"><span>T</span></div>
        <span class="logo-wordmark">Tasko</span>
    </a>

    <nav class="nav-body"
        <div class="nav-group">
            <div class="nav-group-label">Views</div>
            <a href="{{ route('todos.index') }}"
               class="nav-link {{ Route::is('todos.index') && !request('priority') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                <span class="nav-text">All Tasks</span>
            </a>
            <a href="{{ route('todos.completed') }}"
               class="nav-link {{ Route::is('todos.completed') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span class="nav-text">Completed</span>
            </a>
            <a href="{{ route('todos.removed') }}"
               class="nav-link {{ Route::is('todos.removed') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                </svg>
                <span class="nav-text">Trash</span>
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-group-label">Priority</div>
            <div class="dropdown-trigger {{ request('priority') ? 'active' : '' }}" onclick="togglePriorityDropdown()">
                <div style="display: flex; align-items: center; gap: 11px;">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span class="nav-text">By Priority</span>
                </div>
                <svg class="dropdown-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>
            <div class="priority-dropdown {{ request('priority') ? 'open' : '' }}" id="priority-dropdown">
                <div class="dropdown-content">
                    <a href="{{ route('todos.index', ['priority' => 'high']) }}"
                       class="nav-link {{ request('priority') == 'high' ? 'active' : '' }}">
                        <span class="priority-pip pip-high"></span>
                        <span class="nav-text">High Priority</span>
                    </a>
                    <a href="{{ route('todos.index', ['priority' => 'medium']) }}"
                       class="nav-link {{ request('priority') == 'medium' ? 'active' : '' }}">
                        <span class="priority-pip pip-medium"></span>
                        <span class="nav-text">Medium Priority</span>
                    </a>
                    <a href="{{ route('todos.index', ['priority' => 'low']) }}"
                       class="nav-link {{ request('priority') == 'low' ? 'active' : '' }}">
                        <span class="priority-pip pip-low"></span>
                        <span class="nav-text">Low Priority</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="sidebar-footer">
        <button class="collapse-btn" onclick="toggleSidebar()" aria-label="Collapse sidebar">
            <svg class="collapse-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" id="collapse-icon">
                <polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/>
            </svg>
            <span class="collapse-label">Collapse</span>
        </button>
    </div>
</aside>

<!-- ── Main ── -->
<main class="main">
    <div class="page">

        <!-- Header -->
        <header class="page-header">
            <div class="page-eyebrow">
                @if(Route::is('todos.completed')) Completed
                @elseif(Route::is('todos.removed')) Trash Bin
                @elseif(request('priority')) {{ ucfirst(request('priority')) }} Priority
                @else Today's Focus
                @endif
            </div>
            <h1 class="page-title">
                @if(Route::is('todos.completed')) Things <em>done</em>
                @elseif(Route::is('todos.removed')) Recently <em>removed</em>
                @elseif(request('priority') == 'high') Urgent <em>matters</em>
                @elseif(request('priority') == 'medium') Worth <em>attending</em>
                @elseif(request('priority') == 'low') When <em>ready</em>
                @else All your <em>tasks</em>
                @endif
            </h1>
            <p class="page-sub">
                @if(Route::is('todos.removed')) Items here can be restored or permanently removed.
                @else Manage, organise, and move things forward.
                @endif
            </p>
        </header>

        <!-- Flash -->
        @if(session('success'))
            <div class="flash">
                <span>{{ session('success') }}</span>
                <button class="flash-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        <!-- Add task -->
        @if(Route::is('todos.index') && !request('priority'))
        <div class="add-panel">
            <div class="panel-title">New task</div>
            <form action="{{ route('todo.store') }}" method="POST">
                @csrf
                <div class="task-description-input">
                    <input type="text" name="title" placeholder="What needs to get done?" required>
                </div>
                <div class="form-row">
                    <div class="field">
                        <span class="field-label">Priority</span>
                        <select name="priority">
                            <option value="low">🟢 Low</option>
                            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                            <option value="high"   {{ request('priority') == 'high'   ? 'selected' : '' }}>🔴 High</option>
                        </select>
                    </div>
                    <div class="field">
                        <span class="field-label">Deadline</span>
                        <input type="datetime-local" name="due_at" min="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>
                    <button type="submit" class="btn-add">Add Task</button>
                </div>
            </form>
        </div>
        @endif

        <!-- Tasks -->
        @if($todos->count())
        <div class="section-head">
            <h2>Tasks</h2>
            <div class="section-line"></div>
            <span class="task-count">{{ $todos->count() }}</span>
        </div>
        @endif

        <ul class="task-list">
            @forelse($todos as $todo)
                <li class="task-card priority-{{ $todo->priority }} {{ $todo->completed ? 'done' : '' }}">

                    <div class="card-body">
                        @if(!$todo->trashed())
                        <form action="{{ route('todo.toggle', $todo->id) }}" method="POST" class="check-form">
                            @csrf @method('PATCH')
                            <button type="submit" class="check-btn" aria-label="Mark complete">
                                <svg class="check-icon" viewBox="0 0 12 12" fill="none" stroke="currentColor"><polyline points="1.5 6 4.5 9 10.5 3"/></svg>
                            </button>
                        </form>
                        @endif

                        <div class="card-content">
                            <div class="card-title">{{ $todo->title }}</div>
                            <div class="card-tags">
                                <span class="priority-badge">{{ ucfirst($todo->priority) }}</span>
                                @if($todo->due_at)
                                    <span class="due-chip">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        {{ $todo->due_at->format('M d, Y · h:i A') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        @if($todo->trashed())
                            <form action="{{ route('todo.restore', $todo->id) }}" method="POST" style="flex:1;display:contents">
                                @csrf @method('PATCH')
                                <button type="submit" class="card-action restore">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-4.95"/></svg>
                                    Restore
                                </button>
                            </form>
                            <form action="{{ route('todo.force_delete', $todo->id) }}" method="POST" style="flex:1;display:contents">
                                @csrf @method('DELETE')
                                <button type="submit" class="card-action danger" onclick="return confirm('Permanently delete this task?')">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    Delete Forever
                                </button>
                            </form>
                        @else
                            <button type="button" class="card-action" onclick="toggleEdit({{ $todo->id }})">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Edit
                            </button>
                            <form action="{{ route('todo.destroy', $todo->id) }}" method="POST" style="flex:1;display:contents">
                                @csrf @method('DELETE')
                                <button type="submit" class="card-action danger" onclick="return confirm('Move to trash?')">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    Remove
                                </button>
                            </form>
                        @endif
                    </div>

                    <div id="edit-form-{{ $todo->id }}" class="edit-form">
                        <form action="{{ route('todo.update', $todo->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <div class="task-description-input">
                                <input type="text" name="title" value="{{ $todo->title }}" required>
                            </div>
                            <div class="form-row">
                                <div class="field">
                                    <select name="priority">
                                        <option value="low"    {{ $todo->priority == 'low'    ? 'selected' : '' }}>🟢 Low</option>
                                        <option value="medium" {{ $todo->priority == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                                        <option value="high"   {{ $todo->priority == 'high'   ? 'selected' : '' }}>🔴 High</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <input type="datetime-local" name="due_at"
                                           value="{{ $todo->due_at ? $todo->due_at->format('Y-m-d\TH:i') : '' }}"
                                           min="{{ now()->format('Y-m-d\TH:i') }}">
                                </div>
                                <button type="submit" class="btn-save">Save</button>
                            </div>
                        </form>
                    </div>
                </li>
            @empty
                <div class="empty">
                    <div class="empty-art">✓</div>
                    <p>Nothing here — you're all clear.</p>
                </div>
            @endforelse
        </ul>

    </div>
</main>

<script>
    function toggleEdit(id) {
        document.querySelectorAll('.edit-form.open').forEach(f => {
            if (f.id !== `edit-form-${id}`) f.classList.remove('open');
        });
        document.getElementById(`edit-form-${id}`).classList.toggle('open');
    }

    function toggleSidebar() {
        const s = document.getElementById('sidebar');
        s.classList.toggle('collapsed');
    }

    function togglePriorityDropdown() {
        const d = document.getElementById('priority-dropdown');
        const t = document.querySelector('.dropdown-trigger');
        d.classList.toggle('open');
        t.classList.toggle('active');
    }
</script>
</body>
</html>