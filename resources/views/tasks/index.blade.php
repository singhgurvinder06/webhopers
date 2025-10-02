@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Task List    - Total ({{ $totalTasks }}) - completed ({{ $completedCount }})</h2>

 <!-- Progress Bar -->
<div class="mb-4">
    @php
        $completedPercentage = $totalTasks > 0 ? ($completedCount / $totalTasks) * 100 : 0;
    @endphp

    <h5>Task Completion Progress</h5>
    <div class="progress">
        <div class="progress-bar bg-success" role="progressbar" 
             style="width: {{ $completedPercentage }}%;" 
             aria-valuenow="{{ $completedPercentage }}" aria-valuemin="0" aria-valuemax="100">
            {{ round($completedPercentage) }}%
        </div>
    </div>
</div>
    <form method="POST" action="/tasks" class="mb-4">
        @csrf
        <input type="text" name="title" placeholder="Title" required class="form-control mb-2">
        <textarea name="description" placeholder="Description" class="form-control mb-2"></textarea>
        <input type="date" required name="due_date" class="form-control mb-2">
        <button type="submit" class="btn btn-primary">Add Task</button>
    </form>

    
    <table class="table table-bordered table-responsive">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Due Date</th>
                <!-- <th>Action</th> -->
            </tr>
        </thead>
        <tbody>
            @foreach ($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>
                    <form method="POST" action="/tasks/{{ $task->id }}/status">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="form-control">
                            <option {{ $task->status == 'pending' ? 'selected' : '' }}>pending</option>
                            <option {{ $task->status == 'in-progress' ? 'selected' : '' }}>in-progress</option>
                            <option {{ $task->status == 'completed' ? 'selected' : '' }}>completed</option>
                        </select>
                    </form>
                </td>
                <td>{{ $task->due_date }}</td>
                <!-- <td></td> -->
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
