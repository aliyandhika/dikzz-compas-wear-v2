<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Xendit\Xendit;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Menampilkan Katalog
    public function index() {
        $products = Product::all();
        return view('welcome', compact('products'));
    }

    // Proses Checkout Simple
    public function checkout(Request $request, $id) {
        $product = Product::find($id);
        
        // Setup Xendit
        Xendit::setApiKey(env('XENDIT_SECRET_KEY'));

        // 1. Buat Order di Database
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $product->price,
            'status' => 'pending'
        ]);

        // 2. Request ke Xendit
        $params = [
            'external_id' => 'ORDER-' . $order->id,
            'amount' => $order->total_price,
            'payer_email' => Auth::user()->email,
            'description' => 'Payment for ' . $product->name,
            'invoice_duration' => 86400, // 24 jam
        ];

        $invoice = \Xendit\Invoice::create($params);

        // 3. Update Order dengan Link Pembayaran
        $order->update([
            'xendit_invoice_id' => $invoice['id'],
            'xendit_payment_url' => $invoice['invoice_url']
        ]);

        // 4. Redirect User ke Halaman Bayar Xendit
        return redirect($invoice['invoice_url']);
    }

    // Webhook (Callback dari Xendit)
    public function webhook(Request $request) {
        $data = $request->all();

        // Cek apakah invoice sudah dibayar
        if (isset($data['status']) && $data['status'] === 'PAID') {
            $external_id = $data['external_id']; 
            $order_id = str_replace('ORDER-', '', $external_id);
            
            $order = Order::find($order_id);
            if ($order) {
                $order->update(['status' => 'paid']);
            }
        }

        return response()->json(['message' => 'success']);
    }
}