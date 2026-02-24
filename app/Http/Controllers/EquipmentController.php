<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
   public function createEquipment(Request $request){
        $validated = $request->validate([
            'name'=>'required|string',
            'status'=>'required|string',
            'usage'=>'required|string',
            'model_no'=>'required|integer',
            'value'=>'required|integer'
            
    ]);
     
        $equipment= new Equipment();
        $equipment->name=$validated['name'];
        $equipment->status=$validated['status'];
        $equipment->usage=$validated['usage'];
        $equipment->model_no=$validated['model_no'];
        $equipment->value=$validated['value'];


        try{
            $equipment->save();
            return response ()->json($equipment);
        }
        catch(\Exception $exception){
            return response()->json([
              'error'=>'Failed to Save Equipment',
              'message'=>$exception->getMessage()
        ]);
        }

    }

    
    public function readAllEquipments(){
        try{
            $equipments = Equipment::all();
            return response()->json($equipments);
        }
        catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Equipments',
                'message'=>$exception->getMessage()

            ]);
        }
    }

    public function getEquipment($id){
    try{
        $equipment = Equipment::findOrFall($id);
        return response()->json($equipment);
    }
     catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Equipments',
                'message'=>$exception->getMessage()
                ]);
     }

}
   public function updateEquipment(Request $request, $id){
    $validated = $request->validate([
            'name'=>'required|string',
            'status'=>'required|string',
            'usage'=>'required|string',
            'model_no'=>'required|integer',
            'value'=>'required|integer'
    ]);

    try{
        $existingEquipment = Equipment::findOrFall($id);

        $existingEquipment->name = $validated['name'];
        $existingEquipment->status=$validated['status'];
        $existingEquipment->usage=$validated['usage'];
        $existingEquipment->model_no=$validated['model_no'];
        $existingEquipment->value=$validated['value'];

        $existingEquipment->save();
       return response()->json($existingEquipment);
    }
    catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Equipments',
                'message'=>$exception->getMessage()
            ]);
    }
   }
    public function deleteEquipment($id){
        try{
            $equipment = Equipment::findOrFail($id);
            $equipment->delete();
            return response("Equipment deleted succcessfully");
        }
        catch(\Exception $exception){
            return response()->json([
              'error'=>'Failed to Delete the Equipment',
              'message'=>$exception->getMessage()
        ]);
    }
   }  
}
