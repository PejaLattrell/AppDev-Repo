<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Todo extends Model
{
    use SoftDeletes;
    protected $fillable = ['title', 'priority', 'due_at', 'completed'];

    protected $casts = [
        'due_at' => 'datetime',
        'completed' => 'boolean',
    ];
}
