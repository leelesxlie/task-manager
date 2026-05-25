<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with('category')->latest();

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('name', $request->category));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks      = $query->get();
        $categories = Category::withCount('tasks')->get();

        return view('tasks.index', compact('tasks', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'required|exists:categories,id',
            'due_date'    => 'required|date|after_or_equal:today',
        ], [
            'title.required'       => 'Task title is required.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists'   => 'Selected category is invalid.',
            'due_date.required'    => 'Due date is required.',
            'due_date.after_or_equal' => 'Due date must be today or in the future.',
        ]);

        Task::create($validated);

        return redirect()->route('dashboard')->with('success', 'Task created successfully!');
    }

    public function toggle(Task $task)
    {
        $task->update([
            'status' => $task->status === 'pending' ? 'completed' : 'pending',
        ]);

        return redirect()->back()->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->back()->with('success', 'Task deleted.');
    }
}
