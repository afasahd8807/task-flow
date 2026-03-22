@extends('layouts.app')

@section('title', $task->title)

@push('styles')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        align-items: start;
    }
    .meta-row {
        display: flex;
        flex-direction: column;
        gap: .1rem;
        padding: .85rem 0;
        border-bottom: 1px solid var(--border);
    }
    .meta-row:last-child { border-bottom: none; }
    .meta-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); font-weight: 600; }
    .meta-value { font-size: .95rem; margin-top: .2rem; }
    @media (max-width: 640px) { .detail-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<h1 class="page-title">
    {{ $task->title }}
    <small><a href="{{ route('tasks.index') }}" style="color:var(--accent)">← All Tasks</a></small>
</h1>

<div class="detail-grid">

    {{-- Main content --}}
    <div class="card">
        <div class="card-header">
            <div style="display:flex; gap:.5rem; align-items:center">
                <span class="badge {{ $task->status_badge_class }}">{{ $task->formatted_status }}</span>
                <span class="badge {{ $task->priority_badge_class }}">{{ ucfirst($task->priority) }} Priority</span>
            </div>
            <div style="display:flex; gap:.5rem">
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline btn-sm">Edit</a>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                      onsubmit="return confirm('Delete this task?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        </div>
        <div class="card-body">
            @if($task->description)
                <p style="font-size:.95rem; line-height:1.7; color:var(--ink)">{{ $task->description }}</p>
            @else
                <p style="color:var(--muted); font-style:italic">No description provided.</p>
            @endif
        </div>
    </div>

    {{-- Sidebar meta --}}
    <div class="card">
        <div class="card-header">
            <span style="font-size:.8rem; text-transform:uppercase; letter-spacing:.07em; color:var(--muted); font-weight:600">Details</span>
        </div>
        <div class="card-body" style="padding:.5rem 1.25rem">
            <div class="meta-row">
                <span class="meta-label">Status</span>
                <span class="meta-value">
                    <span class="badge {{ $task->status_badge_class }}">{{ $task->formatted_status }}</span>
                </span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Priority</span>
                <span class="meta-value">
                    <span class="badge {{ $task->priority_badge_class }}">{{ ucfirst($task->priority) }}</span>
                </span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Due Date</span>
                <span class="meta-value">
                    @if($task->due_date)
                        {{ $task->due_date->format('F j, Y') }}
                        @if($task->due_date->isPast() && $task->status !== 'completed')
                            <span style="color:var(--warn); font-size:.8rem; display:block">Overdue</span>
                        @elseif($task->due_date->isToday())
                            <span style="color:var(--info); font-size:.8rem; display:block">Due today</span>
                        @endif
                    @else
                        <span style="color:var(--muted)">No due date</span>
                    @endif
                </span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Created</span>
                <span class="meta-value">{{ $task->created_at->format('M j, Y') }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Last Updated</span>
                <span class="meta-value">{{ $task->updated_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>

</div>

{{-- Quick status update --}}
@if($task->status !== 'completed')
<div style="margin-top:1.5rem">
    <form method="POST" action="{{ route('tasks.update', $task) }}" style="display:inline">
        @csrf @method('PUT')
        <input type="hidden" name="title"       value="{{ $task->title }}">
        <input type="hidden" name="description" value="{{ $task->description }}">
        <input type="hidden" name="priority"    value="{{ $task->priority }}">
        <input type="hidden" name="due_date"    value="{{ $task->due_date?->format('Y-m-d') }}">
        <input type="hidden" name="status"      value="completed">
        <button type="submit" class="btn btn-primary">✓ Mark as Completed</button>
    </form>
</div>
@endif
@endsection
