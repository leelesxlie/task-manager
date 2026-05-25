<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Task;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed categories
        $categories = ['Work', 'Personal', 'Study', 'Health', 'Finance'];
        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        // Seed sample tasks
        $study    = Category::where('name', 'Study')->first();
        $work     = Category::where('name', 'Work')->first();
        $personal = Category::where('name', 'Personal')->first();

        Task::create([
            'title'       => 'Finish Laravel Final Project',
            'description' => 'Complete all features and documentation.',
            'category_id' => $study->id,
            'due_date'    => '2025-05-28',
            'status'      => 'pending',
        ]);

        Task::create([
            'title'       => 'Prepare Presentation',
            'description' => 'Create slides for the demo.',
            'category_id' => $work->id,
            'due_date'    => Carbon::today()->addDays(6)->toDateString(),
            'status'      => 'pending',
        ]);

        Task::create([
            'title'       => 'Buy Groceries',
            'description' => 'Milk, eggs, flour, and sugar.',
            'category_id' => $personal->id,
            'due_date'    => Carbon::today()->addDays(9)->toDateString(),
            'status'      => 'pending',
        ]);

        Task::create([
            'title'       => 'Read Chapter 5',
            'description' => 'Database Relationships in Eloquent.',
            'category_id' => $study->id,
            'due_date'    => Carbon::today()->subDays(4)->toDateString(),
            'status'      => 'completed',
        ]);

        Task::create([
            'title'       => 'Morning Workout',
            'description' => '30 minutes of cardio.',
            'category_id' => $personal->id,
            'due_date'    => Carbon::today()->subDays(6)->toDateString(),
            'status'      => 'completed',
        ]);
    }
}
