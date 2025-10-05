<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrdersResource;
use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrdersController extends Controller
{
    public function index()
    {
        // Get all Orders Data
        $orders = Orders::with('users', 'books.categories')->get();

        if (!$orders) {
            return response()->json([
                'success' => false,
                'message' => 'Orders Not Found!'
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get all Order Data Successfully',
            'data' => OrdersResource::collection($orders)
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'order_date' => 'required|date',
            'status' => 'required|in:return,borrow',
            'return_date' => 'sometimes|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Errors',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $order = Orders::create(
            $request->only([
                'user_id',
                'book_id',
                'order_date',
                'status',
                'return_date'
            ])
        );

        return response()->json([
            'success' => true,
            'message' => 'Order Successfully Created!',
            'data' => new OrdersResource($order)
        ], 201);
    }
    
    public function show($id)
    {
        $orders = Orders::with('users', 'books.categories')->findOrFail($id);

        if ($orders->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Order Not Found!'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order data retrieved Successfully',
            'data' => new OrdersResource($orders)
        ], 200);
    }

    public function update(Request $request, $id)
    {
        // Update Orders By ID, if the ID Didn't found return '404 not found' (by default)
        $order = Orders::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'order_date' => 'nullable|date',
            'status' => 'sometimes|in:return,borrow',
            'return_date' => 'sometimes|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Errors',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $order->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Order has Updated!',
            'data' => new OrdersResource($order)
        ], 200);
    }

    // Destroy Orders By ID
    public function destroy($id)
    {
        $order = Orders::findOrFail($id);

        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Orders Successfully Deleted'
        ], 200);
    }
}
