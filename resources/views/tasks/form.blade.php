@extends('layout')
@section('content')
<div class="card">
<h2>{{ $task->exists ? 'Edit task' : 'Add task' }}</h2>
<form method="post" action="{{ $task->exists ? route('tasks.update', $task) : route('tasks.store') }}">
@csrf
@if ($task->exists) @method('PUT') @endif
<label for="title">Task title</label>
<input id="title" name="title" maxlength="150" required value="{{ old('title', $task->title) }}">
<label for="course">Course</label>
<input id="course" name="course" maxlength="80" required value="{{ old('course', $task->course) }}">
<label for="due_date">Due date</label>
<input id="due_date" name="due_date" type="date" required value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
<label for="status">Status</label>
<select id="status" name="status">
@foreach (['Pending', 'In progress', 'Done'] as $status)
<option @selected(old('status', $task->status) === $status)>{{ $status }}</option>
@endforeach
</select>
<div class="actions"><button class="btn">Save task</button> <a class="btn grey" href="{{ route('tasks.index') }}">Cancel</a></div>
</form>
</div>
@endsection
