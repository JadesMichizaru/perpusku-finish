<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoriesResource;
use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class CategoriesController extends Controller
{
    public function index() {
        $categories = Categories::all();

        if ($categories->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Categories Not Found!'
            ]);
        }

        return response()->json(CategoriesResource::collection($categories), 201);
    }

    public function show($id) {
        // mencari CATEGORY berdasarkan ID
        $category = Categories::findOrFail($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category Not Found!'
            ], 404);
        }

        return response()->json(new CategoriesResource($category), 200);
    }

    public function store(Request $request) {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'staff'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only admin or staff can create category.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'category_name' => 'required|string',
            'description' => 'sometimes|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Errors',
                'message' => 'Validation Errors',
                'errors' => $validator->errors()
            ]);
        }

        $category = Categories::create([
            'category_name' => $request->category_name,
            'description' => $request->description
        ]); 

        return response()->json([
            new CategoriesResource($category)
        ], 201);
    }

    public function update(Request $request, $id) {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'staff'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only admin or staff can create category.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'category_name' => 'required|string',
            'description' => 'sometimes|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Errors',
                'message' => 'Validation Errors',
                'errors' => $validator->errors()
            ], 400);
        }

        $category = Categories::findOrFail($id);

        $category->update($request->all());

        return response()->json([
            new CategoriesResource($category)
        ], 200);
    }

    public function destroy($id) {
        $category = Categories::findOrFail($id);

        $category->delete();

        return response()->json([
            'message' => 'Category Deleted Successfully ',
            'status' => 'success'
        ], 200); 
    }

}
