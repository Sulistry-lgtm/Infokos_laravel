<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kos;
use Illuminate\Support\Facades\DB;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalKos = Kos::count();
        $pendingKos = Kos::where('status', 'pending')->count();
        $activeKos = Kos::where('status', 'approved')->count();
        $newUsersToday = User::whereDate('created_at', DB::raw('CURDATE()'))->count();

        return response()->json([
            'status' => true,
            'data' => [
                'total_users' => $totalUsers,
                'total_admin' => $totalAdmin,
                'total_kos' => $totalKos,
                'pending_kos' => $pendingKos,
                'active_kos' => $activeKos,
                'new_users_today' => $newUsersToday,
            ]
        ]);
    }

    public function users(Request $request)
    {
        $role = $request->query('role', 'user'); // default to user list
        $users = User::where('role', $role)->get();
        return response()->json(['status' => true, 'data' => $users]);
    }

    public function updateUserStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,blocked,pending',
        ]);

        $user = User::findOrFail($id);
        $user->status = $request->status;
        $user->save();

        return response()->json(['status' => true, 'message' => 'User status updated']);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['status' => true, 'message' => 'User deleted']);
    }

    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,'.$id,
            'whatsapp_number' => 'required|string',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->whatsapp_number = $request->whatsapp_number;
        
        if ($request->has('password') && !empty($request->password)) {
            $user->password = bcrypt($request->password);
        }
        
        $user->save();

        return response()->json(['status' => true, 'message' => 'User details updated']);
    }

    public function getKos()
    {
        $kos = Kos::with('user')->get();
        return response()->json(['status' => true, 'data' => $kos]);
    }

    public function updateKosStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,hidden',
        ]);

        $kos = Kos::findOrFail($id);
        $kos->status = $request->status;
        $kos->save();

        return response()->json(['status' => true, 'message' => 'Kos status updated']);
    }

    public function deleteKos($id)
    {
        $kos = Kos::findOrFail($id);
        $kos->delete();
        return response()->json(['status' => true, 'message' => 'Kos deleted']);
    }

    public function settings()
    {
        $settings = DB::table('system_settings')->get();
        return response()->json(['status' => true, 'data' => $settings]);
    }

    public function saveSettings(Request $request)
    {
        $data = $request->all();
        foreach ($data as $key => $value) {
            DB::table('system_settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'updated_at' => now()]
            );
        }
        return response()->json(['status' => true, 'message' => 'Settings updated']);
    }

    public function logs()
    {
        $logs = DB::table('security_logs')->orderBy('created_at', 'desc')->limit(100)->get();
        return response()->json(['status' => true, 'data' => $logs]);
    }
}
