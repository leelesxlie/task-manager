<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingTasks   = Task::with('category')->pending()->orderBy('due_date')->get();
        $completedTasks = Task::with('category')->completed()->orderByDesc('updated_at')->get();
        $categories     = Category::all();

        return view('dashboard.index', compact('pendingTasks', 'completedTasks', 'categories'));
    }
}
