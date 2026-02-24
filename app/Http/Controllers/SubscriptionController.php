<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
     public function createSubscription(Request $request){
        $validated = $request->validate([
            'user_id'=>'required|Int|exists:users, id',
            'bundle_id'=>'required|Int|exists:bundles, id',
    ]);
     
        $subscription= new Subscription();
        $subscription->user_id=$validated['user_id'];
        $subscription->bundle_id=$validated['bundle_id'];

        try{
            $subscription->save();
            return response ()->json($subscription);
        }
        catch(\Exception $exception){
            return response()->json([
              'error'=>'Failed to Save Subscription',
              'message'=>$exception->getMessage()
        ]);
        }

    }

    
    public function readAllSubscriptions(){
        try{
            // $subscriptions = Subscription::all();

            // join subscriptrions with user and bundle names
            $subscriptions = Subscription::join(table: 'users', first: 'subscriptions.user_id', operator: '=',
            second: 'users.id')
            ->join(table: 'bundles', first: 'subscription.bundle_id', operator: '=', second:'bundles.id')
            ->select(columns: 'subscriptions.*', 'users.name as user_name', 'bundles.name as bundle_name')
            ->get();
        
            return response()->json($subscriptions);
        }
        catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Subscriptions',
                'message'=>$exception->getMessage()

            ]);
        }
    }

    public function getSubscription($id){
    try{
        $subscription = Subscription::findOrFall($id);
        return response()->json($subscription);
    }
     catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Subscriptions',
                'message'=>$exception->getMessage()
                ]);
     }

}
   public function updateSubscription(Request $request, $id){
    $validated = $request->validate([
             'user_id'=>'required|Int|exists:users, id',
            'bundle_id'=>'required|Int|exists:bundles, id',
            
    ]);

    try{
        $existingSubscription = Subscription::findOrFall($id);

        $existingSubscription->user_id = $validated['user_id'];
        $existingSubscription->bundle_id = $validated['bundle_id'];
        $existingSubscription->save();
       return response()->json($existingSubscription);
    }
    catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to fetch Subscriptions',
                'message'=>$exception->getMessage()
            ]);
    }
   }
    public function deleteSubscription($id){
        try{
            $subscription = Subscription::findOrFail($id);
            $subscription->delete();
            return response("Subscription deleted succcessfully");
        }
        catch(\Exception $exception){
            return response()->json([
              'error'=>'Failed to Delete the Subscription',
              'message'=>$exception->getMessage()
        ]);
    }
   }
}
