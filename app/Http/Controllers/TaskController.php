<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateReq;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perpage = min(100, $request->get('perpage', 15));
        $taskQuery = Task::query();

        $tasks = $taskQuery->latest('created_at')->paginate($perpage);
        return response()->json($tasks);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskStoreRequest $request)
    {        
        try{

        $data = $request->validated();
        $task = Task::create([
            'Created_by' => $request->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'created',
        ]);
        return response()->json([
            'message' => 'Task Created Successfully',
            'data' => $task,
        ],201);


        }catch(\Exception $e){
            Log::error('Task Store Error: ' . $e->getMessage());
            return $this->error(['Something went wrong']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskUpdateReq $request, Task $task)
    {
        try{
            $data = $request->validated();
            $task->fill($data)->save();
            return $this->success($task, 'Task Updated Successfully', 200);

        }catch(\Exception $e){
            Log::error('Task Update Error: ' . $e->getMessage());
            return $this->error(['Something went wrong']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }   
}
