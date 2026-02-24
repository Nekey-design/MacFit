<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use Illuminate\Http\Request;

class BundleController extends Controller
{
    public function createBundle(Request $request){
        $validated = $request->validate([
            'name'=>'required|string',
            'start_time'=>'required|required',
            'duration'=>'required|required',
            'description'=>'string|max:1000',
            'category_id'=>'interger|exists:categories,id'
    ]);
     
        $bundle= new Bundle();
        $bundle->name=$validated['name'];
        $bundle->start_time=$validated['start_time'];
        $bundle->duration=$validated['duration'];
        $bundle->description=$validated['description'];
       $bundle->category_id=$validated['category_id'];

        try{
            $bundle->save();
            return response ()->json($bundle);
        }
        catch(\Exception $exception){
            return response()->json([
              'error'=>'Failed to Save Bundle',
              'message'=>$exception->getMessage()
        ]);
        }

    }

    
    public function readAllBundles(){
        try{
            //$bundles = Bundle::all();
            $bundles = Bundle::join('categories','bundles.category_id', '=', 'categories.id')
                    ->select('bundles.*','categories.name as category_name')
                    ->get();
            return response()->json($bundles);
        }
        catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Bundles',
                'message'=>$exception->getMessage()

            ]);
        }
    }

    public function getBundle($id){
    try{
        // $bundle = Bundle::findOrFall($id);
         $bundle= Bundle::join('categories','bundles.category_id', '=', 'categories.id')
                    ->select('bundles.*','categories.name as category_name')
                    ->where('bundles.id', $id)
                    ->first();
        return response()->json($bundle);
    }
     catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Bundles',
                'message'=>$exception->getMessage()
                ]);
     }

}
   public function updateBundle(Request $request, $id){
    $validated = $request->validate([
             'name'=>'required|string',
            'longitude'=>'required|string',
            'latitude'=>'required|string',
            'description'=>'string|max:1000',
    ]);

    try{
        $bundle = Bundle::findOrFall($id);
        $bundle->name = $validated['name'];
        $bundle->start_time=$validated['start_time'];
        $bundle->duration=$validated['duration'];
        $bundle->description=$validated['description'];
        $bundle->category_id=$validated['category_id'];                       
        $bundle->save();
       return response()->json($bundle);
    }
    catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Bundles',
                'message'=>$exception->getMessage()
            ]);
    }
   }
    public function deleteBundle($id){
        try{
            $bundle = Bundle::findOrFail($id);
            $bundle->delete();
            return response("Bundle deleted succcessfully");
        }
        catch(\Exception $exception){
            return response()->json([
              'error'=>'Failed to Delete the Bundle',
              'message'=>$exception->getMessage()
        ]);
    }
   }
}
