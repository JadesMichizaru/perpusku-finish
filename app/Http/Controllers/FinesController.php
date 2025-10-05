<?php

namespace App\Http\Controllers;

use App\Http\Resources\FinesResource;
use App\Models\Fines;
use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class FinesController extends Controller
{
    public function index() {
        $fines = Fines::with('orders')->get();

        if ($fines->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Data Fines Not Found'
            ], 404);
        }

        return response()->json(FinesResource::collection($fines), 200);
    }

    // Generate fines in bulk for all eligible orders
    public function generateOverdue()
    {
        $now = Carbon::now();

        $orders = Orders::whereDoesntHave('fines')->get()->filter(function($order) use ($now) {
            $borrowDate = Carbon::parse($order->order_date)->startOfDay();
            $dueDate = $borrowDate->copy()->addDays(7);
            if ($order->return_date) {
                $returnDate = Carbon::parse($order->return_date)->startOfDay();
                return $returnDate->gt($dueDate);
            }
            return $now->gt($dueDate);
        });

        $created = [];

        foreach ($orders as $order) {
            $borrowDate = Carbon::parse($order->order_date)->startOfDay();
            $dueDate = $borrowDate->copy()->addDays(7);
            $daysLate = $order->return_date
                ? $dueDate->diffInDays(Carbon::parse($order->return_date)->startOfDay())
                : $dueDate->diffInDays($now->copy()->startOfDay());

            if ($daysLate < 1) {
                continue;
            }

            $fine = Fines::create([
                'orders_id' => $order->id,
                'amount' => 20000,
                'paid_at' => null,
            ]);

            $created[] = $fine->id;
        }

        return response()->json([
            'success' => true,
            'created_count' => count($created),
            'fine_ids' => $created
        ], 201);
    }
    public function show($id) {
        $fine = Fines::with('orders')->find($id);

        if (!$fine) {
            return response()->json([
                'success' => false,
                'message' => 'Data Fines Not Found'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => new FinesResource($fine)
        ], 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'orders_id' => 'required|exists:orders,id',
            'paid_at' => 'sometimes|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek apakah order exists
        $order = Orders::find($request->orders_id);
        
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        // Cek apakah sudah ada denda untuk order ini
        $existingFine = Fines::where('orders_id', $request->orders_id)->first();
        if ($existingFine) {
            return response()->json([
                'success' => false,
                'message' => 'Fine already exists for this order'
            ], 400);
        }

        $borrowDate = Carbon::parse($order->order_date)->startOfDay();
        $dueDate = $borrowDate->copy()->addDays(7); // already startOfDay
        $now = Carbon::now()->startOfDay();
        
        // CASE 1: Buku sudah dikembalikan
        if ($order->return_date) {
            $returnDate = Carbon::parse($order->return_date)->startOfDay();
            
            // Cek apakah pengembalian tepat waktu (<= 7 hari)
            if ($returnDate->lte($dueDate)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Book was returned on time, no fine applicable',
                    'debug' => [
                        'borrow_date' => $borrowDate->toDateString(),
                        'due_date' => $dueDate->toDateString(),
                        'return_date' => $returnDate->toDateString(),
                        'now' => $now->toDateString()
                    ]
                ], 400);
            }

            // Hitung jumlah hari terlambat (non-negatif)
            $daysLate = $dueDate->diffInDays($returnDate);
        } 
        // CASE 2: Buku belum dikembalikan tetapi sudah melewati due date
        elseif ($now->gt($dueDate)) {
            $daysLate = $dueDate->diffInDays($now);
        }
        // CASE 3: Buku belum dikembalikan dan belum melewati due date
        else {
            return response()->json([
                'success' => false,
                'message' => 'Book has not been returned yet and due date has not passed',
                'debug' => [
                    'borrow_date' => $borrowDate->toDateString(),
                    'due_date' => $dueDate->toDateString(),
                    'return_date' => null,
                    'now' => $now->toDateString()
                ]
            ], 400);
        }

        // Validasi minimal 1 hari keterlambatan
        if ($daysLate < 1) {
            return response()->json([
                'success' => false,
                'message' => 'No late days detected',
                'debug' => [
                    'borrow_date' => $borrowDate->toDateString(),
                    'due_date' => $dueDate->toDateString(),
                    'return_date' => $order->return_date ? $returnDate->toDateString() : null,
                    'now' => $now->toDateString(),
                    'days_late' => $daysLate
                ]
            ], 400);
        }

        // Denda flat 20000 jika terlambat (>= 1 hari)
        $fineAmount = 20000;

        // Buat data denda
        $fineData = [
            'orders_id' => $request->orders_id,
            'amount' => (int) $fineAmount,
            'paid_at' => $request->paid_at,
            'days_late' => $daysLate,
            'status' => $order->return_date ? 'returned_late' : 'not_returned'
        ];

        $fine = Fines::create($fineData);

        return response()->json([
            'success' => true,
            'message' => 'Fine created successfully',
            'data' => new FinesResource($fine)
        ], 201);
    }

    public function update(Request $request, $id) {
        $fine = Fines::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'orders_id' => 'sometimes|exists:orders,id',
            'amount' => 'sometimes|integer|min:15000',
            'paid_at' => 'sometimes|date',
            'days_late' => 'sometimes|integer|min:1',
            'status' => 'sometimes|in:returned_late,not_returned'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // Jika amount diupdate, validasi manual
        if ($request->has('amount') && $request->amount < 15000) {
            return response()->json([
                'success' => false,
                'message' => 'Amount must be at least 15000'
            ], 400);
        }

        $fine->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Fine updated successfully',
            'data' => new FinesResource($fine)
        ], 200);
    }

    public function destroy($id) {
        $fine = Fines::findOrFail($id);

        $fine->delete();

        return response()->json([
            'success' => true,
            'message' => 'Fine deleted successfully'
        ], 200);
    }

    // Tandai denda sebagai sudah dibayar
    public function paid($id)
    {
        $fine = Fines::findOrFail($id);

        if ($fine->paid_at) {
            return response()->json([
                'success' => false,
                'message' => 'Fine already marked as paid',
            ], 400);
        }

        $fine->update([
            'paid_at' => Carbon::now()->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Fine marked as paid',
            'data' => new FinesResource($fine)
        ], 200);
    }

    // Method tambahan untuk mengecek denda berdasarkan order
    public function checkFine($orderId) {
        $order = Orders::with('fines')->find($orderId);
        
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        // Jika sudah ada denda
        if ($order->fines) {
            return response()->json([
                'success' => true,
                'has_fine' => true,
                'fine' => new FinesResource($order->fines)
            ], 200);
        }

        $borrowDate = Carbon::parse($order->order_date)->startOfDay();
        $dueDate = $borrowDate->copy()->addDays(7);
        $now = Carbon::now();
        
        // CASE 1: Buku sudah dikembalikan terlambat
        if ($order->return_date) {
            $returnDate = Carbon::parse($order->return_date)->startOfDay();
            
            if ($returnDate->lte($dueDate)) {
                return response()->json([
                    'success' => true,
                    'has_fine' => false,
                    'message' => 'Book was returned on time'
                ], 200);
            }

            $daysLate = $dueDate->diffInDays($returnDate);
            $status = 'returned_late';
        } 
        // CASE 2: Buku belum dikembalikan dan sudah melewati due date
        elseif ($now->gt($dueDate)) {
            $daysLate = $dueDate->diffInDays($now);
            $status = 'not_returned';
        }
        // CASE 3: Buku belum dikembalikan dan belum melewati due date
        else {
            return response()->json([
                'success' => true,
                'has_fine' => false,
                'message' => 'Book has not been returned yet but due date has not passed'
            ], 200);
        }

        // Hitung potensi denda
        // Flat fine 20000 if overdue
        $potentialFine = 20000;

        return response()->json([
            'success' => true,
            'has_fine' => true,
            'potential_fine' => [
                'days_late' => $daysLate,
                'amount' => (int) $potentialFine,
                'due_date' => $dueDate->toDateString(),
                'current_date' => $now->toDateString(),
                'return_date' => $order->return_date ? Carbon::parse($order->return_date)->toDateString() : null,
                'status' => $status,
                'message' => $status === 'not_returned' ? 'Book has not been returned yet and is overdue' : 'Book was returned late'
            ],
            'message' => 'Fine can be applied for this order'
        ], 200);
    }

    // Method untuk mengecek semua order yang eligible untuk denda
    public function checkEligibleFines() {
        $now = Carbon::now();
        
        // Cari order yang eligible untuk denda
        $eligibleOrders = Orders::whereDoesntHave('fines')
            ->where(function($query) use ($now) {
                // Returned late: return_date > order_date+7
                $query->whereNotNull('return_date')
                      ->whereRaw('DATEDIFF(day, order_date, return_date) > 7');
            })
            ->orWhere(function($query) use ($now) {
                // Not returned and overdue: now > order_date+7
                $query->whereNull('return_date')
                      ->whereRaw('DATEADD(day, 7, order_date) < ?', [$now]);
            })
            ->with('users', 'books')
            ->get();

        return response()->json([
            'success' => true,
            'count' => $eligibleOrders->count(),
            'data' => $eligibleOrders->map(function($order) use ($now) {
                $borrowDate = Carbon::parse($order->order_date)->startOfDay();
                $dueDate = $borrowDate->copy()->addDays(7);
                $borrowDate = Carbon::parse($order->order_date)->startOfDay();
                $dueDate = $borrowDate->copy()->addDays(7);
                
                if ($order->return_date) {
                    $returnDate = Carbon::parse($order->return_date);
                    $daysLate = $returnDate->diffInDays($dueDate);
                    $status = 'returned_late';
                } else {
                    $daysLate = $now->diffInDays($dueDate);
                    $status = 'not_returned';
                }

                $potentialFine = 20000;

                return [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'book_id' => $order->book_id,
                    'due_date' => $dueDate->toDateString(),
                    'return_date' => $order->return_date,
                    'days_late' => $daysLate,
                    'potential_fine' => (int) $potentialFine,
                    'status' => $status,
                    
                ];
            })
        ], 200);
    }
}