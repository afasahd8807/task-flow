@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div style="max-width:680px; margin:0 auto">
    <h1 class="page-title">
        Edit Task
        <small><a href="{{ route('tasks.index') }}" style="color:var(--accent)">← Back to all tasks</a></small>
    </h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="title">Task Title <span style="color:var(--warn)">*</span></label>
                    <input type="text" id="title" name="title"
                           value="{{ old('title', $task->title) }}" autofocus>
                    @error('title')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $task->description) }}</textarea>
                    @error('description')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="status">Status <span style="color:var(--warn)">*</span></label>
                        <select id="status" name="status">
                            <option value="pending"     @selected(old('status', $task->status) === 'pending')>Pending</option>
                            <option value="in_progress" @selected(old('status', $task->status) === 'in_progress')>In Progress</option>
                            <option value="completed"   @selected(old('status', $task->status) === 'completed')>Completed</option>
                        </select>
                        @error('status')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="priority">Priority <span style="color:var(--warn)">*</span></label>
                        <select id="priority" name="priority">
                            <option value="low"    @selected(old('priority', $task->priority) === 'low')>Low</option>
                            <option value="medium" @selected(old('priority', $task->priority) === 'medium')>Medium</option>
                            <option value="high"   @selected(old('priority', $task->priority) === 'high')>High</option>
                        </select>
                        @error('priority')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="due_date">Due Date</label>
                        <input type="date" id="due_date" name="due_date"
                               value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
                        @error('due_date')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <p style="font-size:.8rem; color:var(--muted); margin-bottom:1.5rem">
                    Created {{ $task->created_at->diffForHumans() }}
                    · Last updated {{ $task->updated_at->diffForHumans() }}
                </p>

                <div style="display:flex; gap:.75rem;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline">Cancel</a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
