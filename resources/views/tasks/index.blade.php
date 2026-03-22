@extends('layouts.app')

@section('title', 'All Tasks')

@push('styles')
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.1rem 1.25rem;
            text-align: center;
        }

        .stat-number {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            line-height: 1;
            margin-bottom: .25rem;
        }

        .stat-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--muted);
            font-weight: 600;
        }

        /* Filters */
        .filters {
            display: flex;
            gap: .75rem;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 1.25rem;
        }

        .filters select,
        .filters input {
            width: auto;
            padding: .45rem .75rem;
            font-size: .85rem;
        }

        /* Table */
        .task-table {
            width: 100%;
            border-collapse: collapse;
        }

        .task-table th {
            text-align: left;
            padding: .7rem 1rem;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: var(--muted);
            font-weight: 600;
            border-bottom: 2px solid var(--border);
        }

        .task-table td {
            padding: .9rem 1rem;
            border-bottom: 1px solid var(--border);
            font-size: .9rem;
            vertical-align: middle;
        }

        .task-table tr:last-child td {
            border-bottom: none;
        }

        .task-table tr:hover td {
            background: var(--paper);
        }

        .task-title {
            font-weight: 600;
            color: var(--ink);
            text-decoration: none;
        }

        .task-title:hover {
            color: var(--accent);
        }

        .task-due {
            font-size: .8rem;
            color: var(--muted);
        }

        .task-due.overdue {
            color: var(--warn);
            font-weight: 600;
        }

        .actions {
            display: flex;
            gap: .4rem;
            align-items: center;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--muted);
        }

        .empty-state h3 {
            font-family: 'DM Serif Display', serif;
            font-size: 1.5rem;
            color: var(--ink);
            margin-bottom: .5rem;
        }

        /* Pagination */
        .pagination-wrap {
            margin-top: 1.5rem;
            display: flex;
            justify-content: center;
        }

        .pagination-wrap .pagination {
            display: flex;
            gap: .4rem;
            list-style: none;
        }

        .pagination-wrap .page-link {
            display: block;
            padding: .35rem .7rem;
            border: 1.5px solid var(--border);
            border-radius: 6px;
            font-size: .85rem;
            color: var(--ink);
            text-decoration: none;
        }

        .pagination-wrap .page-link:hover {
            border-color: var(--accent);
        }

        .pagination-wrap .active .page-link {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        @media (max-width: 640px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .task-table th:nth-child(3),
            .task-table td:nth-child(3),
            .task-table th:nth-child(4),
            .task-table td:nth-child(4) {
                display: none;
            }
        }
    </style>
@endpush

@section('content')
    <h1 class="page-title">
        All Tasks
        <small>Manage your work, one task at a time.</small>
    </h1>

    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total'] }}</div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" style="color:#b45309">{{ $stats['pending'] }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" style="color:var(--info)">{{ $stats['in_progress'] }}</div>
            <div class="stat-label">In Progress</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" style="color:var(--accent)">{{ $stats['completed'] }}</div>
            <div class="stat-label">Completed</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            {{-- Filters --}}
            <form method="GET" action="{{ route('tasks.index') }}" class="filters">
                <input type="text" name="search" placeholder="Search tasks…" value="{{ request('search') }}">
                <select name="status" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                </select>
                <select name="priority" onchange="this.form.submit()">
                    <option value="">All Priorities</option>
                    <option value="low" @selected(request('priority') === 'low')>Low</option>
                    <option value="medium" @selected(request('priority') === 'medium')>Medium</option>
                    <option value="high" @selected(request('priority') === 'high')>High</option>
                </select>
                <button type="submit" class="btn btn-outline btn-sm">Filter</button>
                @if (request()->hasAny(['search', 'status', 'priority']))
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline btn-sm">Clear</a>
                @endif
            </form>

            <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">+ New Task</a>
        </div>

        <div class="card-body" style="padding:0">
            @if ($tasks->isEmpty())
                <div class="empty-state">
                    <h3>No tasks yet</h3>
                    <p>Create your first task to get started.</p>
                    <br>
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Create Task</a>
                </div>
            @else
                <table class="task-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <tr style="{{ $task->status === 'completed' ? 'opacity:0.7' : '' }}">
                                <td>
                                    <a href="{{ route('tasks.show', $task) }}" class="task-title"
                                        style="{{ $task->status === 'completed' ? 'text-decoration:line-through; color:var(--muted)' : '' }}">
                                        {{ $task->title }}
                                    </a>
                                    @if ($task->description)
                                        <div class="task-due">{{ Str::limit($task->description, 60) }}</div>
                                    @endif
                                </td>
                                <td><span
                                        class="badge {{ $task->status_badge_class }}">{{ $task->formatted_status }}</span>
                                </td>
                                <td><span
                                        class="badge {{ $task->priority_badge_class }}">{{ ucfirst($task->priority) }}</span>
                                </td>
                                <td>
                                    @if ($task->due_date)
                                        <span
                                            class="task-due {{ $task->due_date->isPast() && $task->status !== 'completed' ? 'overdue' : '' }}">
                                            {{ $task->due_date->format('M j, Y') }}
                                            @if ($task->due_date->isPast() && $task->status !== 'completed')
                                                ⚠
                                            @endif
                                        </span>
                                    @else
                                        <span class="task-due">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        @if ($task->status !== 'completed')
                                            <a href="{{ route('tasks.edit', $task) }}"
                                                class="btn btn-outline btn-sm">Edit</a>
                                        @else
                                            <span class="badge badge-completed">✓ Done</span>
                                        @endif
                                        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                            onsubmit="return confirm('Delete this task?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($tasks->hasPages())
                    <div class="pagination-wrap" style="padding:1rem">
                        {{ $tasks->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
