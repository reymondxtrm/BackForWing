<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phone;


class Phone6Controller extends Controller
{
    public function addUser(Request $req)
    {

        Phone::create(['name' => $req->name, 'contact' => $req->contact, 'address' => $req->address]);
        return response()->json([
            'message' => "success",
            "status" => 200
        ], 200);
    }
    public function updateUser(Request $rq, $id)
    {
        $user = Phone::where('id', $id)->first();
        if (!$user) {
            return response()->json([
                'message' => "updated successfully",
                "status" => 404
            ], 404);
        }
        $user->name = $rq->name;
        $user->contact = $rq->contact;
        $user->address = $rq->address;
        $user->save();
        return response()->json([
            'message' => "updated successfully",
            "status" => 200
        ], 200);
    }
    public function deleteUser($id)
    {

        $user = Phone::where('id', $id)->first();
        if (!$user) {
            return response()->json([
                'message' => "updated successfully",
                "status" => 404
            ], 404);
        }
        $user->delete();
        return response()->json([
            'message' => "updated successfully",
            "status" => 200
        ], 200);
    }
    public function getAllUser()
    {
        $users = Phone::all();
        return response()->json(["users" => $users, "message" => "success"]);
    }
}
