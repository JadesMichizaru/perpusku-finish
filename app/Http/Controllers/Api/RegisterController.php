<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function __invoke(Request $request) {
        $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,users,staff'
        ]);

        if($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422  );
        }
        
        $user = User::create([
            'name'=> $request->name,
            'email' => $request->email,
            'password'=> bcrypt($request->password),
            'role' => $request->role
        ]);

        return response()->json([
            'success' => true,
            'tokens' => $user->createToken('sistem-manajemen-buku')->plainTextToken,
            'users' => new UserResource($user)
        ], 201);
    }
}
