@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
<div style="max-width:680px; margin:0 auto">
    <h1 class="page-title">
        New Task
        <small><a href="{{ route('tasks.index') }}" style="color:var(--accent)">← Back to all tasks</a></small>
    </h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.store') }}">
                @csrf

                {{-- Title --}}
                <div class="form-group">
                    <label for="title">Task Title <span style="color:var(--warn)">*</span></label>
                    <input type="text" id="title" name="title"
                           value="{{ old('title') }}"
                           placeholder="e.g. Design the homepage layout"
                           autofocus>
                    @error('title')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"
                              placeholder="Add more detail about this task…">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status / Priority / Due Date --}}
                <div class="form-row">
                    <div class="form-group">
                        <label for="status">Status <span style="color:var(--warn)">*</span></label>
                        <select id="status" name="status">
                            @foreach(['pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Completed'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('status', 'pending') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="priority">Priority <span style="color:var(--warn)">*</span></label>
                        <select id="priority" name="priority">
                            @foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('priority', 'medium') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('priority')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="due_date">Due Date</label>
                        <input type="date" id="due_date" name="due_date"
                               value="{{ old('due_date') }}"
                               min="{{ date('Y-m-d') }}">
                        @error('due_date')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div style="display:flex; gap:.75rem; margin-top:1.5rem">
                    <button type="submit" class="btn btn-primary">Create Task</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
