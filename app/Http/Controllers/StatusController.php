<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StatusController extends Controller
{
    //
    public function createStatus(Request $request)
    {
        $validator =Validator::make($request->all(),[
            'name' => 'required|string|unique:statuses,name',
        ]);
         if($validator->fails()){
            return response()->json([
                "message"=>$validator->errors()
            ],400);
        }

        $status = Status::create([
            'name' => $request->name,
        ]);

        return response()->json([
            "success"=>true,
            "message"=>"Status created successfully",
            'data' => [
                "status"=>$status
            ],
        ], 201);

    }
    public function getStatuses()
    {
        $statuses = Status::all();
        return response()->json([
            "success" => true,
            "data" => [
                "statuses" => $statuses
            ],
        ], 200);
    }
}
