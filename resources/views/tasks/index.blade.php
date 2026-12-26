@extends('layout')
@section('content')
<div class="card">
<div class="top"><h2>Tasks</h2><a class="btn" href="{{ route('tasks.create') }}">+ Add task</a></div>
@if ($tasks->isEmpty())
<p>No tasks have been added yet.</p>
@else
<table>
<tr><th>ID</th><th>Task</th><th>Course</th><th>Due date</th><th>Status</th><th>Actions</th></tr>
@foreach ($tasks as $task)
<tr>
<td>{{ $task->id }}</td><td>{{ $task->title }}</td><td>{{ $task->course }}</td><td>{{ $task->due_date->format('d M Y') }}</td><td>{{ $task->status }}</td>
<td>
<a class="btn grey" href="{{ route('tasks.show', $task) }}">View</a>
<a class="btn" href="{{ route('tasks.edit', $task) }}">Edit</a>
<form method="post" action="{{ route('tasks.destroy', $task) }}">@csrf @method('DELETE')<button class="btn red">Delete</button></form>
</td>
</tr>
@endforeach
</table>
@endif
</div>
@endsection
