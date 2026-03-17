<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller

{ 

public function _construct(){
    $this->authorizeResource(Role::class, 'role');
}

   public function createRole(Request $request){
        $validated = $request->validate([
            'name'=>'required|string|unique:roles,name',
            'description'=>'nullable|string|max:1000',
    ]);
     
        $role= new Role();
        $role->name=$validated['name'];
        $role->description=$validated['description'];

        try{
            $role->save();
            return response ()->json($role);
        
        }
        catch(\Exception $exception){
            return response()->json([
              'error'=>'Failed to Save Role',
              'message'=>$exception->getMessage()
        ]);
        }

    }

    
    public function readAllRoles(){
        try{
            $roles = Role::all();
            return response()->json($roles);
        }
        catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Roles',
                'message'=>$exception->getMessage()
            ]);
        }
    }

    public function getRole($id){
    try{
        $role = Role::findOrFall($id);
        return response()->json($role);
    }
     catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Roles',
                'message'=>$exception->getMessage()
                ]);
     }

}
   public function updateRole(Request $request, $id){
    $validated = $request->validate([
            'name'=>'required|string',
            'description'=>'nullable|string|max:1000',
    ]);

    try{
        $existingRole = Role::findOrFall($id);

        $existingRole->name = $validated['name'];
        $existingRole->description = $validated['description'];
        $existingRole->save();
       return response()->json($existingRole);
    }
    catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Roles',
                'message'=>$exception->getMessage()
            ]);
    }
   }
    public function deleteRole($id){
        try{
            $role = Role::findOrFail($id);
            $role->delete();
            return response("Role deleted succcessfully");
        }
        catch(\Exception $exception){
            return response()->json([
              'error'=>'Failed to Delete the Role',
              'message'=>$exception->getMessage()
        ]);
    }
   }
}