<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    // register method
    public function register(Request $request){
        $request->validate([
           'name'       => 'required | string | max:50',
           'email'      => 'required | email | unique:users,email',
           'password'   => 'required | min:6'
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'Registered Successfully',
            'token'   =>  $token
        ], 201);
    }



    // login method

    public function login(Request $request){
        $request->validate([
            'email' => 'required | email',
            'password'  => 'required'
        ]);

        if(!Auth::attempt($request->only('email', 'password'))){
            return response()->json([
                'status'  => false,
                'message' => "Invalid credentials"
            ], 401);
        }

        $user = User::where('email', $request->email)->first();
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'status'   => true,
            'message'  => 'Login Successful',
            'token'    => $token
        ], 200);
    }



    // Profile method

    public function profile(Request $request){
        return response()->json([
            'status' => true,
            'data' => $request->user()
        ], 200);
    }


    // logout method
     public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'   => true,
            'message'  => 'Logged out Successfully'
        ]);
     }
}
