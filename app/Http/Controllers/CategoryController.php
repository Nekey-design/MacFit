<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
     
    public function createCategory(Request $request){
        $validated = $request->validate([
            'name'=>'required|string|unique:categorys,name',
            'description'=>'nullable|string|max:1000',
    ]);
     
        $category= new Category (); 
        $category->name=$validated;
        $category->description=$validated['description'];

        try{
            $category->save();
            return response ()->json($category);
        }
        catch(\Exception $exception){
            return response()->json([
              'error'=>'Failed to Save Category',
              'message'=>$exception->getMessage()
        ]);
        }

    }

    
    public function readAllCategories(){
        try{
            $category = Category::all();
            return response()->json($category);
        }
        catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Categories',
                'message'=>$exception->getMessage()

            ]);
        }
    }


    public function getCategory($id){
    try{
        $category = Category::findOrFall($id);
        return response()->json($category);
    }
    
     catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Categories',
                'message'=>$exception->getMessage()
                ]);
     }

}
   public function updateCategory(Request $request, $id){
    $validated = $request->validate([
            'name'=>'required|string',
            'description'=>'nullable|string|max:1000',
    ]);
    try{
        $existingCategory = Category::findOrFall($id);

        $existingCategory->name = $validated['name'];
        $existingCategory->description = $validated['description'];
        $existingCategory->save();
       return response()->json($existingCategory);
    }
    catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Categorys',
                'message'=>$exception->getMessage()
            ]);
    }

   }
    public function deleteCategory($id){
        try{
            $category = Category::findOrFail($id);
            $category->delete();
            return response("Category deleted succcessfully");
        }
        catch(\Exception $exception){
            return response()->json([
              'error'=>'Failed to Delete the Category',
              'message'=>$exception->getMessage()
        ]);
    }
   }
    
}
