<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow') — TaskFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink:       #0f0e11;
            --paper:     #f8f7f4;
            --surface:   #ffffff;
            --border:    #e4e2dd;
            --muted:     #8c8a85;
            --accent:    #2d6a4f;
            --accent-lt: #d8f3dc;
            --warn:      #e76f51;
            --warn-lt:   #fde8e1;
            --info:      #457b9d;
            --info-lt:   #dbeafe;
            --radius:    10px;
            --shadow:    0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--paper);
            color: var(--ink);
            min-height: 100vh;
            font-size: 15px;
            line-height: 1.6;
        }

        /* ── Nav ── */
        nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-brand {
            font-family: 'DM Serif Display', serif;
            font-size: 1.4rem;
            color: var(--ink);
            text-decoration: none;
            letter-spacing: -0.02em;
        }
        .nav-brand span { color: var(--accent); }
        .nav-actions { display: flex; gap: .75rem; align-items: center; }

        /* ── Layout ── */
        .container { max-width: 1000px; margin: 0 auto; padding: 2.5rem 1.5rem; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .5rem 1.1rem;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: .875rem;
            font-weight: 500;
            cursor: pointer;
            border: 1.5px solid transparent;
            text-decoration: none;
            transition: all .15s ease;
            white-space: nowrap;
        }
        .btn-primary  { background: var(--accent); color: #fff; border-color: var(--accent); }
        .btn-primary:hover { filter: brightness(1.1); }
        .btn-outline  { background: transparent; color: var(--ink); border-color: var(--border); }
        .btn-outline:hover { background: var(--paper); }
        .btn-danger   { background: transparent; color: var(--warn); border-color: var(--warn); }
        .btn-danger:hover { background: var(--warn-lt); }
        .btn-sm { padding: .3rem .75rem; font-size: .8rem; }

        /* ── Cards ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }
        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-body { padding: 1.5rem; }

        /* ── Badges ── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: .2rem .65rem;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .03em;
            text-transform: uppercase;
        }
        .badge-pending   { background: #fff8e1; color: #b45309; }
        .badge-progress  { background: var(--info-lt); color: var(--info); }
        .badge-completed { background: var(--accent-lt); color: var(--accent); }
        .badge-low    { background: #f1f5f9; color: #64748b; }
        .badge-medium { background: #fef9c3; color: #854d0e; }
        .badge-high   { background: var(--warn-lt); color: var(--warn); }

        /* ── Forms ── */
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .4rem; color: var(--ink); }
        input[type="text"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: .6rem .9rem;
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            font-family: inherit;
            font-size: .9rem;
            background: var(--surface);
            color: var(--ink);
            transition: border-color .15s;
            outline: none;
        }
        input:focus, textarea:focus, select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-lt);
        }
        textarea { resize: vertical; min-height: 100px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }
        .form-error { color: var(--warn); font-size: .8rem; margin-top: .3rem; }

        /* ── Alerts ── */
        .alert {
            padding: .85rem 1.2rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-size: .9rem;
            font-weight: 500;
        }
        .alert-success { background: var(--accent-lt); color: var(--accent); border-left: 4px solid var(--accent); }
        .alert-error   { background: var(--warn-lt); color: var(--warn); border-left: 4px solid var(--warn); }

        /* ── Page title ── */
        .page-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.9rem;
            letter-spacing: -0.03em;
            margin-bottom: 1.75rem;
        }
        .page-title small {
            font-family: 'DM Sans', sans-serif;
            font-size: .85rem;
            color: var(--muted);
            font-weight: 400;
            display: block;
            margin-top: .2rem;
        }

        @media (max-width: 640px) {
            .form-row { grid-template-columns: 1fr; }
            nav { padding: 0 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav>
    <a href="{{ route('tasks.index') }}" class="nav-brand">Task<span>Flow</span></a>
    <div class="nav-actions">
        <a href="{{ route('tasks.index') }}" class="btn btn-outline btn-sm">All Tasks</a>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">+ New Task</a>
    </div>
</nav>

<div class="container">

    @if (session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>
