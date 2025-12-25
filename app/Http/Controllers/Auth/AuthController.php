<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    //
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" => ["required"],
            "email" => ["required", "string", "unique:users"],
            "password" => ["required", "string", "min:6", "confirmed"]
        ]);

        if ($validator->fails()) {
            return response(
            [
                "message" => $validator->errors(),
            ], 400);
        }
        $userdata = [
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password)
        ];

        $user = User::create($userdata);

        $token = $user->createToken("kabanapp")->plainTextToken;

        return response([
            "success" => true,  
            "data"=>[
                "user" => $user,
                "token" => $token
            ]
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "email" => ["required", "exists:users,email"],
            "password" => ["required"]
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }
        $user = User::whereEmail($request->email)->first();
        // dd($user);
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response([
                "message" => "Invalid credentials"
            ], 422);
        }

        $token = $user->createToken('kabanapp')->plainTextToken;
        return response([
            "success" => true,
            "data" => [
                "user" => $user,
                "token" => $token
            ]
        ], 200);
    }
    public function getUsers(Request $request)
    {
        $users = User::all();
        return response()->json([
            "success" => true,
            "message" => "Users retrieved successfully",
            "data" => $users
        ], 200);
    }
    public function getUserById($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                "success" => false,
                "message" => "User not found"
            ], 404);
        }
        return response()->json([
            "success" => true,
            "message" => "User retrieved successfully",
            "data" => $user
        ], 200);
    }
}
    
