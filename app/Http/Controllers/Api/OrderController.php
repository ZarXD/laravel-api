<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\products;
use App\Models\Order;
use App\Models\OrderItem;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\OrderCollection;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user', 'items.products')->latest()->get();
        return new OrderCollection($orders);
    }

    public function store(StoreOrderRequest $request)
    {
        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => $request->user_id,
                'order_code' => 'ORD' . time(),
                'total_price' => 0,
                'shipping_address' => $request->shipping_address,
                'status' => 'pending'
            ]);

            $total = 0;
            foreach ($request->items as $item) {
                $products = products::findOrFail($item['product_id']);
                $subtotal = $products->price * $item['quantity'];
                $total = $total + $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $products->id,
                    'quantity' => $item['quantity'],
                    'price' => $products->price,
                    'subtotal' => $subtotal
                ]);
            }

            $order->update([
                'total_price' => $total
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order berhasil dibuat',
                'data' => new OrderResource($order->load('user', 'items.products'))
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $order = Order::with('user', 'items.products')->findOrFail($id);
        return new OrderResource($order);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,shipped,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Status berhasil diupdate',
            'data' => $order
        ]);
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return response()->json([
            'message' => 'Order berhasil dihapus'
        ]);
    }
}