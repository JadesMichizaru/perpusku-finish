<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Mendapatkan semua data user
    public function index() {
        $users = User::all();

        return response()->json(UserResource::collection($users), 201);
    }

    // Menampilkan 5 data user
    public function show()
    {
        $users = User::limit(5)->get();

        return response()->json([
            'success' => true,
            'users' => UserResource::collection($users)
        ], 200);
    }

    public function destroy($id) {
        $user = User::find($id);

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil menghapus data'
        ], 200);
    }

    // Mendapatkan user yang sedang login via API
    public function me()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada user yang login'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'user' => new UserResource($user)
        ], 200);
    }
}
