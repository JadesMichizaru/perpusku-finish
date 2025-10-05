<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function __invoke(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()
            ], 422);
        }

        // Mengambil Kredensial
        $credentials = $request->only('name', 'password');

        if(!Auth::attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'username atau password salah'
            ], 401);
        }

        $user = Auth::user();

        $token = $request->user()->createToken('sistem-manajemen-buku')->plainTextToken;

        return response()->json([
            'success' => true,
            'tokens' => $token,
            'user' => new UserResource($user)
        ], 200);
    }
}
