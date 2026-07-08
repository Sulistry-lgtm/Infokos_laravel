<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kos;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class KosController extends Controller
{
    /**
     * 1. GET /api/kos -> menampilkan semua kos (Public)
     */
    public function index(Request $request)
    {
        $query = Kos::query()->with('user:id,name,whatsapp_number'); // assuming you want to load user

        if ($request->has('search')) {
            $query->where('nama_kos', 'like', '%' . $request->search . '%');
        }

        if ($request->has('min_harga')) {
            $query->where('harga', '>=', $request->min_harga);
        }

        if ($request->has('max_harga')) {
            $query->where('harga', '<=', $request->max_harga);
        }

        $kos = $query->get();

        return response()->json([
            'status' => true,
            'message' => 'success',
            'data' => $kos
        ]);
    }

    /**
     * 2. GET /api/kos/{id} -> detail kos (Public)
     */
    public function show($id)
    {
        $kos = Kos::with('user:id,name,whatsapp_number')->find($id);

        if (!$kos) {
            return response()->json([
                'status' => false,
                'message' => 'Kos tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'success',
            'data' => $kos
        ]);
    }

    /**
     * 3. POST /api/kos -> tambah kos (admin only)
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $user->role !== 'superadmin') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Only admin can add kos',
                'data' => null
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'nama_kos' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric',
            'alamat' => 'required|string',
            'fasilitas' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'foto' => 'nullable|array',
            'foto.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'data' => $validator->errors()
            ], 422);
        }

        $data = $request->except('foto', 'no_whatsapp');
        $data['user_id'] = $user->id;
        
        // Allow superadmin to assign kos to another user
        if ($user->role === 'superadmin' && $request->has('user_id')) {
            $data['user_id'] = $request->user_id;
        }

        // Ambil no_whatsapp dari user pembuat (atau user yang di-assign)
        if ($user->role === 'superadmin' && $request->has('user_id')) {
            $assignedUser = \App\Models\User::find($request->user_id);
            $data['no_whatsapp'] = $assignedUser ? $assignedUser->whatsapp_number : null;
        } else {
            $data['no_whatsapp'] = $user->whatsapp_number; // Otomatis ambil dari user
        }

        if ($request->hasFile('foto')) {
            $paths = [];
            foreach ($request->file('foto') as $file) {
                $paths[] = $file->store('kos_photos', 'public');
            }
            $data['foto'] = $paths;
        }

        $kos = Kos::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Kos berhasil ditambahkan',
            'data' => $kos
        ], 201);
    }

    /**
     * 4. PUT /api/kos/{id} -> update kos (owner only)
     */
    public function update(Request $request, $id)
    {
        $kos = Kos::find($id);

        if (!$kos) {
            return response()->json([
                'status' => false,
                'message' => 'Kos tidak ditemukan',
                'data' => null
            ], 404);
        }

        $user = Auth::user();
        if ($user->role !== 'superadmin' && $kos->user_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: You do not own this kos',
                'data' => null
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'nama_kos' => 'sometimes|required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'sometimes|required|numeric',
            'alamat' => 'sometimes|required|string',
            'fasilitas' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'foto' => 'nullable|array',
            'foto.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'data' => $validator->errors()
            ], 422);
        }

        $data = $request->except('foto', 'no_whatsapp', 'user_id');
        
        if ($user->role === 'superadmin' && $request->has('user_id')) {
            $data['user_id'] = $request->user_id;
            $assignedUser = \App\Models\User::find($request->user_id);
            if ($assignedUser) {
                $data['no_whatsapp'] = $assignedUser->whatsapp_number;
            }
        }

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($kos->foto && is_array($kos->foto)) {
                foreach ($kos->foto as $oldFoto) {
                    Storage::disk('public')->delete($oldFoto);
                }
            } elseif ($kos->foto && is_string($kos->foto)) {
                Storage::disk('public')->delete($kos->foto);
            }

            $paths = [];
            foreach ($request->file('foto') as $file) {
                $paths[] = $file->store('kos_photos', 'public');
            }
            $data['foto'] = $paths;
        }

        $kos->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Kos berhasil diupdate',
            'data' => $kos
        ]);
    }

    /**
     * 5. DELETE /api/kos/{id} -> hapus kos (owner only)
     */
    public function destroy($id)
    {
        $kos = Kos::find($id);

        if (!$kos) {
            return response()->json([
                'status' => false,
                'message' => 'Kos tidak ditemukan',
                'data' => null
            ], 404);
        }

        $user = Auth::user();
        if ($user->role !== 'superadmin' && $kos->user_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: You do not own this kos',
                'data' => null
            ], 403);
        }

        if ($kos->foto) {
            if (is_array($kos->foto)) {
                foreach ($kos->foto as $oldFoto) {
                    Storage::disk('public')->delete($oldFoto);
                }
            } else {
                Storage::disk('public')->delete($kos->foto);
            }
        }

        $kos->delete();

        return response()->json([
            'status' => true,
            'message' => 'Kos berhasil dihapus',
            'data' => null
        ]);
    }
}
