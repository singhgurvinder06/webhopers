<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tasks;

class TaskWebController extends Controller
{
 

public function index()
{
    // Get all tasks
    $tasks = Tasks::all();

    
    $totalTasks = $tasks->count();

   
    $pendingCount = $tasks->where('status', 'pending')->count();
    $inProgressCount = $tasks->where('status', 'in-progress')->count();
    $completedCount = $tasks->where('status', 'completed')->count();

    return view('tasks.index', compact('tasks', 'totalTasks', 'pendingCount', 'inProgressCount', 'completedCount'));
}

public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'nullable',
        'due_date' => 'nullable|date',
    ]);

    Tasks::create($request->all());
    return redirect('/');
}

public function updateStatus(Request $request, Tasks $task)
{
    $request->validate([
        'status' => 'required|in:pending,in-progress,completed'
    ]);

    $task->update(['status' => $request->status]);
    return redirect('/');
}

}
