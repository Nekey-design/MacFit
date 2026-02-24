<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    public function verify(Request $request, $id, $hash){
        $user = User::where('id', $id);

        if(!hash_equals((string) $hash, sha1($user->email))){
            return Response()->json([
                'message'=>'Invalid Verification Link.'
            ], 403);
        }
        if($user->hasVerifiedEmail()){
            return Response()->json([
                'message'=>'Email Is already verified.'
            ], 200);
        }

        $user->markEmailAsVerified();
        event(new Verified($user));

        $user->is_active = 1;
        $user->save();
        return Response()->json('Email Verified Successfully!');
    }
}
