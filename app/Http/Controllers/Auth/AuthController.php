<?php

namespace App\Http\Controllers\Auth;

use App\Events\UserCreatedEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index(Request $request){
        if($request->isMethod("POST")){
            $request->validate([
                "email"=>"required|email|unique:users,email",
                "password"=>"required|min:8"
            ]);
        }
        return view("pages.auth.login");
    }

    public function register(){
        return view("pages.auth.register");
    }

    public function store(StoreUserRequest $request){

        $request->validated();
        $user = User::create([
            "name"=>$request->username,
            "email"=>$request->email,
            "password"=>Hash::make($request->password),
        ]);

        event(new UserCreatedEvent($user));

        return redirect()->back();
    }

    public function login(LoginRequest $request){

        $request->validated();

        $credentials = $request->only('email',"password");

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->route("admin.post.index");
        }

        return redirect()->back()->withErrors([
            'email'=> 'Identifiant incorrect!'
        ])->onlyInput("email");

        


    }

    public function logout(){
        Auth::logout();
        return redirect()->route("auth.login");
    }
}
