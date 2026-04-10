@extends('layouts.master')

@section('content')
<h2 class="text-3xl font-bold mb-6 border-b border-gray-700 pb-2">Keranjang Belanja</h2>

@if($order && count($items) > 0)
    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
        <table class="w-full text-left mb-6">
            <thead>
                <tr class="text-gray-400 border-b border-gray-700">
                    <th class="pb-2">Produk</th>
                    <th class="pb-2">Harga</th>
                    <th class="pb-2">Qty</th>
                    <th class="pb-2">Subtotal</th>
                    <th class="pb-2 text-right">Aksi</th> </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr class="border-b border-gray-700">
                    <td class="py-4">{{ $item->product->name }}</td>
                    <td class="py-4">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="py-4">{{ $item->quantity }}</td>
                    <td class="py-4">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    <td class="py-4 text-right">
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-500 font-bold">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="flex justify-between items-center">
            <h3 class="text-2xl font-bold">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h3>
            <form action="{{ route('checkout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded font-bold hover:bg-blue-500">Checkout (Bayar via Xendit)</button>
            </form>
        </div>
    </div>
@else
    <p class="text-gray-400">Keranjang belanja Anda masih kosong.</p>
    <a href="/" class="text-blue-400 underline mt-4 inline-block">Belanja Sekarang</a>
@endif
@endsection