<?php

namespace App\Http\Controllers;

use App\Http\Requests\groupUserReq;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GroupUserController extends Controller
{
     public function store( groupUserReq $request, Group $group){
        try{

            $validated = $request->validated();

            $ids = collect($validated['user_ids'] ?? []);

            if(!empty($validated['user_id'])){
                $ids->push($validated['user_id']);
            }

            $group->users()->syncWithoutDetaching($ids);
            

            $groupUsersData = $group->users()->select('users.id', 'users.name', 'users.email')->get();
            return $this->success($groupUsersData, 'Store Success');
            

        }catch(\Exception $e){
            Log::error('Group User Store Error: ' . $e->getMessage());
            return $this->error(['Something went wrong']);
        }

    }

    public function destroy(Group $group, User $users){
        try{

            $group->users()->detach($users->id);
            return $this->success(null, 'User removed from group successfully');

        }catch(\Exception $e){
            Log::error('Group User Destroy Error: ' . $e->getMessage());
            return $this->error(['Something went wrong']);

        }
    }

    public function index(Request $req, Group $group){
        try{

            $perpage = min(100, $req->get('perpage', 15));
            $groupUser = $group->users()->paginate($perpage);
            return $this->success($groupUser, 'Group Users retrieved successfully'); 

        }catch(\Exception $e){
            Log::error('Group User Index Error: ' . $e->getMessage());
            return $this->error(['Something went wrong']);
        }

    }
}
