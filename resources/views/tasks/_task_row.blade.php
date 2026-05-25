<div class="task-row">
    <!-- Toggle Status -->
    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="toggle-form">
        @csrf
        @method('PATCH')
        <button type="submit" class="toggle-btn {{ $task->isCompleted() ? 'toggle-btn--done' : '' }}"
                aria-label="{{ $task->isCompleted() ? 'Mark as pending' : 'Mark as complete' }}">
            @if($task->isCompleted())
                <svg width="11" height="9" viewBox="0 0 11 9" fill="none">
                    <path d="M1 4.5L4 7.5L10 1.5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            @endif
        </button>
    </form>

    <!-- Task Info -->
    <div class="task-info">
        <div class="task-title-row">
            <span class="task-title {{ $task->isCompleted() ? 'task-title--done' : '' }}">
                {{ $task->title }}
            </span>
            @php
                $colors = \App\Models\Category::colorClass($task->category->name);
            @endphp
            <span class="cat-badge {{ $colors['bg'] }}">{{ $task->category->name }}</span>
        </div>

        @if($task->description)
            <p class="task-description">{{ $task->description }}</p>
        @endif

        <p class="task-due {{ $task->isOverdue() ? 'task-due--overdue' : '' }}">
            @if($task->isOverdue()) ⚠ Overdue · @endif
            {{ $task->due_date->format('M d, Y') }}
        </p>
    </div>

    <!-- Delete -->
    <form action="{{ route('tasks.destroy', $task) }}" method="POST"
          onsubmit="return confirm('Delete this task?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="delete-btn" aria-label="Delete task">&#128465;</button>
    </form>
</div>
