@extends('layouts.app')
@section('title', 'All Tasks')

@section('content')
<div class="page-header" style="flex-wrap: wrap; gap: 12px;">
    <h1 class="page-title">
        All Tasks
        <span class="page-title-count">({{ $tasks->count() }})</span>
    </h1>

    <!-- Category Filter -->
    <div class="filter-pills">
        <a href="{{ route('tasks.index') }}"
           class="pill {{ !request('category') && !request('status') ? 'pill--active' : '' }}">All</a>

        @foreach($categories as $cat)
            <a href="{{ route('tasks.index', ['category' => $cat->name]) }}"
               class="pill {{ request('category') === $cat->name ? 'pill--active' : '' }}">
                {{ $cat->name }}
            </a>
        @endforeach

        <a href="{{ route('tasks.index', ['status' => 'pending']) }}"
           class="pill {{ request('status') === 'pending' ? 'pill--active' : '' }}">Pending</a>
        <a href="{{ route('tasks.index', ['status' => 'completed']) }}"
           class="pill {{ request('status') === 'completed' ? 'pill--active' : '' }}">Completed</a>
    </div>
</div>

<div class="task-card" style="padding: 4px 22px;">
    @forelse($tasks as $task)
        @include('tasks._task_row', ['task' => $task])
    @empty
        <p class="empty-state" style="text-align:center; padding: 32px 0;">No tasks found.</p>
    @endforelse
</div>
@endsection
