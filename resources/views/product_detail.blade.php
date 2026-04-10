@extends('layouts.master')

@section('content')
<div class="bg-gray-800 p-8 rounded-lg border border-gray-700 mt-10">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <div class="flex justify-center">
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="rounded-lg shadow-lg max-w-full h-auto border border-gray-600">
        </div>

        <div>
            <h2 class="text-4xl font-bold mb-4">{{ $product->name }}</h2>
            <p class="text-blue-400 text-2xl font-semibold mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            
            <div class="mb-6">
                <h4 class="text-gray-400 font-bold mb-2">Deskripsi Produk:</h4>
                <p class="text-gray-300 leading-relaxed">{{ $product->description }}</p>
            </div>

            <div class="mb-6">
                <span class="bg-gray-700 text-gray-300 px-3 py-1 rounded">Stok Tersedia: {{ $product->stock }}</span>
            </div>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-blue-600 text-white px-6 py-4 rounded-lg font-bold text-xl hover:bg-blue-500 transition duration-300">
                    Tambah ke Keranjang
                </button>
            </form>
            
            <a href="/" class="block text-center text-gray-400 mt-6 hover:text-white underline">Kembali ke Katalog</a>
        </div>
    </div>
</div>
@endsection