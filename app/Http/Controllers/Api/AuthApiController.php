<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthApiController extends Controller
{
    
 public function login(Request $request){
    if(!Auth::attempt($request->only("email","password"))){
        return response()->json([
            "error"=>"invalid credentials !"
        ],401);
    }
    
    if(Auth::attempt($request->only("email","password"))){
        $user = Auth::user();
        $token = $user->createToken("api-token")->plainTextToken;

    return response()->json(['user'=>$user, "token"=>$token]);
    }

    
 }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json(["message"=>"logout success"]);
    }
}
