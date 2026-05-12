<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
   public function index(Request $request) {
        $query = Todo::query();

        // Filtering
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->routeIs('todos.completed')) {
            $query->where('completed', true);
        } elseif ($request->routeIs('todos.removed')) {
            $query->onlyTrashed();
        } else {
            $query->where('completed', false);
        }

        $todos = $query->orderBy('completed')
            ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->orderBy('due_at')
            ->get();

        return view('todos.index', compact('todos'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'due_at' => 'nullable|date|after_or_equal:now',
        ]);
        
        Todo::create($validated);

        return redirect()->back()->with('success', 'Task created successfully!');
    }

    public function update(Request $request, Todo $todo) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'due_at' => 'nullable|date|after_or_equal:now',
        ]);
        
        $todo->update($validated);
        return redirect()->back()->with('success', 'Task updated successfully!');
    }

    public function toggle(Todo $todo) {
        $todo->update(['completed' => !$todo->completed]);
        return redirect()->back();
    }

    public function destroy(Todo $todo) {
        $todo->delete();
        return redirect()->back()->with('success', 'Task moved to trash!');
    }

    public function restore($id) {
        Todo::withTrashed()->findOrFail($id)->restore();
        return redirect()->back()->with('success', 'Task restored!');
    }

    public function forceDelete($id) {
        Todo::withTrashed()->findOrFail($id)->forceDelete();
        return redirect()->back()->with('success', 'Task permanently deleted!');
    }
}
