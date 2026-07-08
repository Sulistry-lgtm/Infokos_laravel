<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kos;

class AdminController extends Controller
{
    public function users(Request $request)
    {
        $users = User::all();
        return response()->json(['users' => $users]);
    }

    public function kos(Request $request)
    {
        $kos = Kos::with(['user', 'images', 'facilities'])->get();
        return response()->json(['kos' => $kos]);
    }

    public function approveOwner(Request $request)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $user = User::findOrFail($request->user_id);
        
        if ($user->role !== 'admin') {
            return response()->json(['message' => 'User is not an owner/admin.'], 400);
        }

        $user->status = 'active';
        $user->save();

        return response()->json(['message' => 'Owner approved successfully.', 'user' => $user]);
    }

    public function blockUser(Request $request)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $user = User::findOrFail($request->user_id);
        
        $user->status = 'blocked';
        $user->save();

        return response()->json(['message' => 'User blocked successfully.', 'user' => $user]);
    }
}
