@extends('layout')
@section('content')
<div class="card">
<div class="top"><h2>Task details</h2><a class="btn grey" href="{{ route('tasks.index') }}">Back to tasks</a></div>
<table>
<tr><th>ID</th><td>{{ $task->id }}</td></tr>
<tr><th>Task</th><td>{{ $task->title }}</td></tr>
<tr><th>Course</th><td>{{ $task->course }}</td></tr>
<tr><th>Due date</th><td>{{ $task->due_date->format('d M Y') }}</td></tr>
<tr><th>Status</th><td>{{ $task->status }}</td></tr>
<tr><th>Created</th><td>{{ $task->created_at }}</td></tr>
<tr><th>Last updated</th><td>{{ $task->updated_at }}</td></tr>
</table>
</div>
@endsection
