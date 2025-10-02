<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tasks;

use App\Http\Requests\StoreTaskRequest;

class TaskController extends Controller
{
    public function index(){

        return Tasks::all();
    }

    public function show($id){

        return Tasks::findorfail($id);
    }

    public function store(StoreTaskRequest $request){


        return Tasks::create($request->validated());
    }

    public function updateStatus(Request $request , $id){

        $task = Tasks::findOrFail($id);

        $request->validate([

            'status'=>'required|in:pending,in-progress,completed'
        ]);

        $task->status  = $request->status;

        $task->save();
        return $task;

    }
}
