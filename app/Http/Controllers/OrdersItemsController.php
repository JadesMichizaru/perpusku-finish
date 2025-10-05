<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrdersItemsResource;
use App\Models\OrdersItems;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrdersItemsController extends Controller
{
    public function index()
    {
        $orderItems = OrdersItems::with('orders.users', 'books.categories')->get();

        return response()->json(
            OrdersItemsResource::collection($orderItems),
            200
        );
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'orders_id' => 'required|exists:orders,id',
            'qty' => 'required|integer',
            'books_id' => 'required|exists:books,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Errors',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $orderItem = OrdersItems::create([
            'orders_id' => $request->orders_id,
            'books_id' => $request->books_id,
            'qty' => $request->qty
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order item created successfully.',
            'data' => new OrdersItemsResource($orderItem)
        ], 201);
    }

    public function show($id) {
        $orderItems = OrdersItems::with('orders.users', 'books.categories')->find($id);

        if(!$orderItems) {
            return response()->json([
                'message' => 'Order Items Not Found!',
                'success' => false
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order item data retrieved successfully.',
            'data' =>  new OrdersItemsResource($orderItems)
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'orders_id' => 'sometimes|exists:orders,id',
            'books_id' => 'sometimes|exists:books,id',
            'qty' => 'sometimes|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Errors',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $orderItem = OrdersItems::find($id);
        if (!$orderItem) {
            return response()->json([
                'success' => false,
                'message' => 'Order Item Not Found!'
            ], 404);
        }

        $orderItem->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Order item updated successfully.',
            'data' => new OrdersItemsResource($orderItem)
        ], 200);
    }

    public function destroy($id)
    {
        $orderItem = OrdersItems::find($id);
        if (!$orderItem) {
            return response()->json([
                'success' => false,
                'message' => 'Order Item Not Found!'
            ], 404);
        }

        $orderItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Order item deleted successfully.'
        ], 200);
    }
}
