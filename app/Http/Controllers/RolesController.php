<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RolesController extends Controller
{
    //
    public function createRole(Request $request)
    {
        $user = Auth::user();
        // dd($user->can('manage_users'));
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'unique:roles,name'],
        ]);
        if ($validator->fails()) {
            return response()->json([
                "message" => $validator->errors()
            ], 400);
        }
        $role = Role::create([
            'name' => $request->name,
        ]);

        return response()->json([
            "success" => true,
            "message" => "Role created successfully",
            'data' => [
                "role" => $role
            ],
        ], 201);
    }
    public function assignPermissionToRole(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role_name' => ['required', 'exists:roles,name'],
            'permission_name' => ['required', 'string'],
        ]);
        if ($validator->fails()) {
            return response()->json([
                "message" => $validator->errors()
            ], 400);
        }
        $role = Role::findByName($request->role_name);
        $role->givePermissionTo($request->permission_name);

        return response()->json([
            "success" => true,
            "message" => "Permission assigned to role successfully",
            'data' => [
                "role" => $role
            ],
        ], 200);
    }
    public function getRoles()
    {
        $roles = Role::all();
        return response()->json([
            "success" => true,
            "message" => "Roles retrieved successfully",
            "data" => [
                "roles" => $roles
            ],
        ], 200);
    }
}
