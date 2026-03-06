<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskAssignReq;
use App\Models\Group;
use App\Models\Task;
use App\Models\User;
use App\Models\TaskAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TaskAssignController extends Controller
{
    public function store(TaskAssignReq $req, Task $task){

    $data = $req->validated();

    try{

        if($data['assignee_type'] == 'user'){
            User::findOrFail($data['assignee_id']);
        }
        if($data['assignee_type'] == 'group'){
            Group::findOrFail($data['assignee_id']);
        }

        $taskdata = TaskAssignment::create([
            'task_id' => $task->id,
            'assignee_type' => $data['assignee_type'],
            'assignee_id' => $data['assignee_id'],
            'assignee_by' => $req->user()->id,
        ]);

        return $this->success($taskdata, 'Task Assignment Successful');

    }catch(\Exception $e){
        Log::error('Group User Index Error: ' . $e->getMessage());
        return $this->error(['Something went wrong']);
    }

    }

    public function index(Request $req, Task $task){
        try{
            $perpage = min(100,(int) $req->get('per_page',20));
            $taskAssignData = TaskAssignment::where('task_id', $task->id)
            ->with('assignBy')
            ->paginate($perpage);

        return $this->success($taskAssignData, 'Task Assigned Data Retrieved');
        }catch(\Exception $e){
            Log::error('Task Assign Data List Error: ' . $e->getMessage());
            return $this->error(['Something went wrong']);
        }
    }
}
