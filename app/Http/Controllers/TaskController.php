<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return view('tasks.index', ['tasks' => Task::orderBy('due_date')->get()]);
    }

    public function create()
    {
        return view('tasks.form', ['task' => new Task]);
    }

    public function store(Request $request)
    {
        Task::create($this->validated($request));

        return redirect()->route('tasks.index')->with('message', 'Task added successfully.');
    }

    public function show(Task $task)
    {
        return view('tasks.show', ['task' => $task]);
    }

    public function edit(Task $task)
    {
        return view('tasks.form', ['task' => $task]);
    }

    public function update(Request $request, Task $task)
    {
        $task->update($this->validated($request));

        return redirect()->route('tasks.index')->with('message', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('message', 'Task deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'course' => 'required|string|max:80',
            'due_date' => 'required|date_format:Y-m-d',
            'status' => 'required|in:Pending,In progress,Done',
        ]);
    }
}
