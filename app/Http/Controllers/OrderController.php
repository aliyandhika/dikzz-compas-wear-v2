<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Xendit\Xendit;

class OrderController extends Controller
{
    // Tambah ke Keranjang
    public function addToCart(Request $request, $id) {
        $product = Product::findOrFail($id);
        
        // Cari order yang masih pending (sebagai keranjang)
        $order = Order::firstOrCreate(
            ['user_id' => Auth::id(), 'status' => 'pending'],
            ['total_price' => 0]
        );

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => $product->price
        ]);

        $order->increment('total_price', $product->price);

        return back()->with('success', 'Masuk keranjang!');
    }

    // Tampilkan Keranjang
    public function cart() {
        $order = Order::where('user_id', Auth::id())->where('status', 'pending')->first();
        $items = $order ? OrderItem::where('order_id', $order->id)->with('product')->get() : [];
        return view('cart', compact('order', 'items'));
    }

    // Riwayat Order
    public function history() {
        $orders = Order::where('user_id', Auth::id())->where('status', '!=', 'pending')->orderBy('id', 'desc')->get();
        return view('orders', compact('orders'));
    }

    // Checkout & Xendit
    public function checkout(Request $request) {
        $order = Order::where('user_id', Auth::id())->where('status', 'pending')->first();
        if (!$order) return back();

        Xendit::setApiKey(env('XENDIT_SECRET_KEY'));

        $params = [
            'external_id' => 'ORDER-' . $order->id,
            'amount' => $order->total_price,
            'payer_email' => Auth::user()->email,
            'description' => 'Pembayaran Compas Wear',
        ];

        $invoice = \Xendit\Invoice::create($params);

        $order->update([
            'status' => 'unpaid',
            'xendit_invoice_id' => $invoice['id'],
            'xendit_payment_url' => $invoice['invoice_url']
        ]);

        return redirect($invoice['invoice_url']);
    }

    // Webhook Xendit
    public function webhook(Request $request) {
        if ($request->status === 'PAID') {
            $order_id = str_replace('ORDER-', '', $request->external_id);
            Order::where('id', $order_id)->update(['status' => 'paid']);
        }
        return response()->json(['message' => 'success']);
    }
}