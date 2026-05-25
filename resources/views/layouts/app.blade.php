<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Manager — @yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<!-- Top Navigation Bar -->
<header class="topbar">
    <button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Menu">
        <span class="icon">&#9776;</span>
    </button>
    <span class="topbar-icon">&#9745;</span>
    <span class="topbar-title">Task Manager</span>
    <div class="topbar-spacer"></div>
    <span class="topbar-bell">&#128276;</span>
    <div class="avatar">LS</div>
    <span class="topbar-user">Leslie Solomon</span>
</header>

<div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <nav>
            <a href="{{ route('dashboard') }}"
               class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">&#8862;</span> Dashboard
            </a>
            <a href="{{ route('tasks.index') }}"
               class="nav-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                <span class="nav-icon">&#9745;</span> Tasks
            </a>
            <a href="{{ route('categories.index') }}"
               class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <span class="nav-icon">&#11042;</span> Categories
            </a>
            <a href="{{ route('dashboard') }}#create-task"
               class="nav-item">
                <span class="nav-icon">+</span> Create Task
            </a>
            <div class="nav-divider"></div>
            <a href="#" class="nav-item nav-logout">
                <span class="nav-icon">&#x23CF;</span> Logout
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="toast" id="toast">
                <span class="toast-check">&#10003;</span>
                {{ session('success') }}
                <button class="toast-close" onclick="document.getElementById('toast').remove()">&#x2715;</button>
            </div>
            <script>setTimeout(() => { const t = document.getElementById('toast'); if(t) t.remove(); }, 3500);</script>
        @endif

        @yield('content')
    </main>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}
</script>

</body>
</html>
