<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('id_user', $request->user()->id)
                    ->with('items.product')
                    ->get();
        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'             => 'required|array',
            'items.*.id_product'=> 'required|exists:products,id_product',
            'items.*.quantity'  => 'required|integer|min:1',
            'payment_method'    => 'required|string',
        ]);

        $totalAmount = 0;
        foreach ($request->items as $item) {
            $product = Product::where('id_product', $item['id_product'])->firstOrFail();
            $totalAmount += $product->price * $item['quantity'];
        }

        $order = Order::create([
            'id_user'        => $request->user()->id,
            'total_amount'   => $totalAmount,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'order_status'   => 'processing',
        ]);

        foreach ($request->items as $item) {
            $product = Product::where('id_product', $item['id_product'])->firstOrFail();
            OrderItem::create([
                'id_order'   => $order->id_order,
                'id_product' => $item['id_product'],
                'quantity'   => $item['quantity'],
                'price'      => $product->price,
            ]);
            $product->decrement('stock', $item['quantity']);
        }

        return response()->json([
            'message' => 'Order berhasil dibuat',
            'order'   => $order->load('items.product'),
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $order = Order::where('id_order', $id)
                    ->where('id_user', $request->user()->id)
                    ->with('items.product')
                    ->firstOrFail();
        return response()->json($order);
    }

    public function update(Request $request, $id)
    {
        $order = Order::where('id_order', $id)->firstOrFail();
        $order->update($request->all());

        return response()->json([
            'message' => 'Order berhasil diupdate',
            'order'   => $order,
        ]);
    }

    public function destroy($id)
    {
        $order = Order::where('id_order', $id)->firstOrFail();
        $order->delete();

        return response()->json([
            'message' => 'Order berhasil dihapus',
        ]);
    }
}
