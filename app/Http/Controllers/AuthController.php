<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){
        try {
            $data = $request->validate([
                'name'=>'required|string',
                'email'=>'required|email',
                'password'=>'required'
            ]);

            $user = User::create([
                'name'=>$data['name'],
                'email'=>$data['email'],
                'password'=>Hash::make($data['password'])
            ]);

            $token = $user->createToken('auth')->plainTextToken;

            return response()->json([
                'status'=>'success',
                'message'=>'Register successfully',
                'data'=>[
                    'user'=>$user,
                    'token'=>$token
                ]
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'message'=>$th->getMessage()
            ]);
        }
    }

    public function login(Request $request){
        try {
            $data = $request->validate([
                'email'=>'required|email',
                'password'=>'required'
            ]);

            $user = User::where('email', $data['email'])->first();
            if(!$user || !Hash::check($data['password'], $user->password)){
                return response()->json([
                    'message'=>'Invalid credentials'
                ]);
            }

            $token = $user->createToken('auth')->plainTextToken;

            return response()->json([
                'status'=>'success',
                'message'=>'Login successfully',
                'data'=>[
                    'user'=>$user,
                    "token"=>$token
                ]
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message'=>$th->getMessage()
            ]);
        }
    }
}
