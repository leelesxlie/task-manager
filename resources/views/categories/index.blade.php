@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="page-header">
    <h1 class="page-title">Categories</h1>
</div>

<div class="category-grid">
    @foreach($categories as $cat)
        @php $colors = \App\Models\Category::colorClass($cat->name); @endphp
        <a href="{{ route('tasks.index', ['category' => $cat->name]) }}" class="category-card">
            <span class="cat-badge {{ $colors['bg'] }}" style="font-size: 13px; padding: 5px 12px; margin-bottom: 12px; display: inline-block;">
                {{ $cat->name }}
            </span>
            <p class="category-count">{{ $cat->tasks_count }}</p>
            <p class="category-sub">
                {{ $cat->completed_tasks_count }} completed
                &middot;
                {{ $cat->pending_tasks_count }} pending
            </p>
        </a>
    @endforeach
</div>
@endsection
