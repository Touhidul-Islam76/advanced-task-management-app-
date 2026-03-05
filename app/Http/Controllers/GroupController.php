<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $perpage = min(100, $request->get('perpage', 15));
        $taskQuery = Group::query();

        $tasks = $taskQuery->latest('created_at')->paginate($perpage);
        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required'
        ]);

        try{

            $group = Group::create([
                'name'=> $data['name']
            ]);
            return response()->json([
                'message' => 'Group Created Successfully',
                'data' => $group,
            ],201);

        }catch(\Exception $e){
            Log::error('Group Store Error: ' . $e->getMessage());
            return $this->error(['Something went wrong']);

        }
    }

    public function update(Request $request, Group $group)
    {
        $data = $request->validate([
            'name' => 'required'
        ]);
        try{
            
            $group->update([
                'name'=> $data['name']
            ]);
            return $this->success($group, 'Group Updated Successfully', 200);

        }catch(\Exception $e){
            Log::error('Group Update Error: ' . $e->getMessage());
            return $this->error(['Something went wrong']);
        }
    }

    public function destroy(Group $group)
    {
        try{

            $group->delete();
            return $this->success(null, 'Group Deleted Successfully', 200);

        }catch(\Exception $e){
            Log::error('Group Delete Error: ' . $e->getMessage());
            return $this->error(['Something went wrong']);
        }
    }
}
