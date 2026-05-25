<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name'];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function pendingTasks(): HasMany
    {
        return $this->hasMany(Task::class)->where('status', 'pending');
    }

    public function completedTasks(): HasMany
    {
        return $this->hasMany(Task::class)->where('status', 'completed');
    }

    public static function colorClass(string $name): array
    {
        return match ($name) {
            'Work'     => ['bg' => 'badge-work',     'label' => 'Work'],
            'Personal' => ['bg' => 'badge-personal', 'label' => 'Personal'],
            'Study'    => ['bg' => 'badge-study',    'label' => 'Study'],
            'Health'   => ['bg' => 'badge-health',   'label' => 'Health'],
            'Finance'  => ['bg' => 'badge-finance',  'label' => 'Finance'],
            default    => ['bg' => 'badge-default',  'label' => $name],
        };
    }
}
