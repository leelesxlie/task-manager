@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
</div>

<!-- Task columns -->
<div class="task-columns">

    <!-- Pending Tasks -->
    <div class="task-card">
        <div class="task-card-header">
            <h2 class="task-card-title">Pending Tasks</h2>
            <span class="badge-count badge-pending-count">{{ $pendingTasks->count() }}</span>
        </div>

        @forelse($pendingTasks as $task)
            @include('tasks._task_row', ['task' => $task])
        @empty
            <p class="empty-state">No pending tasks. 🎉</p>
        @endforelse
    </div>

    <!-- Completed Tasks -->
    <div class="task-card">
        <div class="task-card-header">
            <h2 class="task-card-title">Completed Tasks</h2>
            <span class="badge-count badge-completed-count">{{ $completedTasks->count() }}</span>
        </div>

        @forelse($completedTasks as $task)
            @include('tasks._task_row', ['task' => $task])
        @empty
            <p class="empty-state">No completed tasks yet.</p>
        @endforelse
    </div>
</div>

<!-- Create New Task Form -->
<div class="task-card" id="create-task" style="margin-top: 24px;">
    <h2 class="task-card-title" style="margin-bottom: 18px;">Create New Task</h2>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="title">Title *</label>
                <input type="text" id="title" name="title" class="form-input @error('title') is-error @enderror"
                       placeholder="Enter task title" value="{{ old('title') }}">
                @error('title')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="category_id">Category *</label>
                <select id="category_id" name="category_id" class="form-input @error('category_id') is-error @enderror">
                    <option value="">Select category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="due_date">Due Date *</label>
                <input type="date" id="due_date" name="due_date" class="form-input @error('due_date') is-error @enderror"
                       value="{{ old('due_date') }}" min="{{ date('Y-m-d') }}">
                @error('due_date')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group" style="margin-top: 14px;">
            <label class="form-label" for="description">Description</label>
            <textarea id="description" name="description" class="form-input form-textarea"
                      placeholder="Enter task description (optional)">{{ old('description') }}</textarea>
        </div>

        <div class="form-actions">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Create Task</button>
        </div>
    </form>
</div>
@endsection
