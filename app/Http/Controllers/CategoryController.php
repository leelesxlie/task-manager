<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount([
            'tasks',
            'tasks as pending_tasks_count'   => fn($q) => $q->where('status', 'pending'),
            'tasks as completed_tasks_count' => fn($q) => $q->where('status', 'completed'),
        ])->get();

        return view('categories.index', compact('categories'));
    }
}
