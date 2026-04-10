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
    // Tampilkan Katalog di Halaman Depan
    public function index() {
        $products = Product::all();
        return view('welcome', compact('products'));
    }

    // Tampilkan Detail Produk
    public function show($id) {
        $product = Product::findOrFail($id);
        return view('product_detail', compact('product'));
    }

    // Tambah ke Keranjang
    public function addToCart(Request $request, $id) {
        $product = Product::findOrFail($id);
        
        if ($product->stock < 1) {
            return back()->with('error', 'Maaf, stok produk habis!');
        }

        $order = Order::firstOrCreate(
            ['user_id' => Auth::id(), 'status' => 'pending'],
            ['total_price' => 0]
        );

        $existingItem = OrderItem::where('order_id', $order->id)
                                 ->where('product_id', $product->id)
                                 ->first();

        if ($existingItem) {
            if ($product->stock < ($existingItem->quantity + 1)) {
                return back()->with('error', 'Stok tidak mencukupi!');
            }
            $existingItem->increment('quantity');
        } else {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price
            ]);
        }

        $order->increment('total_price', $product->price);

        return redirect()->route('cart.index')->with('success', 'Masuk keranjang!');
    }

    public function removeFromCart($id) {
        $orderItem = OrderItem::findOrFail($id);
        $order = Order::find($orderItem->order_id);
        if ($order) {
            $order->decrement('total_price', $orderItem->price * $orderItem->quantity);
        }
        $orderItem->delete();
        return back()->with('success', 'Barang dihapus!');
    }

    public function cart() {
        $order = Order::where('user_id', Auth::id())->where('status', 'pending')->first();
        $items = $order ? OrderItem::where('order_id', $order->id)->with('product')->get() : [];
        return view('cart', compact('order', 'items'));
    }

    public function history() {
        $orders = Order::where('user_id', Auth::id())->where('status', '!=', 'pending')->orderBy('id', 'desc')->get();
        return view('orders', compact('orders'));
    }

    public function checkout(Request $request) {
        $order = Order::where('user_id', Auth::id())->where('status', 'pending')->first();
        if (!$order) return back();

        $items = OrderItem::where('order_id', $order->id)->with('product')->get();
        foreach ($items as $item) {
            if ($item->product->stock < $item->quantity) {
                return back()->with('error', 'Stok ' . $item->product->name . ' tidak mencukupi.');
            }
        }

        Xendit::setApiKey(env('XENDIT_SECRET_KEY'));
        $params = [
            'external_id' => 'ORDER-' . $order->id,
            'amount' => $order->total_price,
            'payer_email' => Auth::user()->email,
            'description' => 'Pembayaran Compas Wear',
            // ---> INI TAMBAHANNYA BIAR BISA BALIK KE TOKO <---
            'success_redirect_url' => route('orders.history'), 
        ];

        $invoice = \Xendit\Invoice::create($params);
        $order->update([
            'status' => 'unpaid',
            'xendit_invoice_id' => $invoice['id'],
            'xendit_payment_url' => $invoice['invoice_url']
        ]);

        return redirect($invoice['invoice_url']);
    }

    public function webhook(Request $request) {
        if ($request->status === 'PAID') {
            $order_id = str_replace('ORDER-', '', $request->external_id);
            $order = Order::with('items.product')->find($order_id);
            if ($order && $order->status !== 'paid') {
                $order->update(['status' => 'paid']);
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->decrement('stock', $item->quantity);
                    }
                }
            }
        }
        return response()->json(['message' => 'success']);
    }
}