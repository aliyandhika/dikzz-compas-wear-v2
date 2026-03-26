@extends('layouts.master')

@section('content')
<div class="text-center py-12">
    <h2 class="text-5xl font-extrabold mb-4">DEFINING YOUR STEPS</h2>
    <p class="text-gray-400">Premium Local Footwear & Apparel</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($products as $product)
    <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-56 object-cover bg-gray-700">
        <div class="p-4">
            <h3 class="text-xl font-bold mb-1">{{ $product->name }}</h3>
            <p class="text-gray-400 text-sm mb-3">{{ Str::limit($product->description, 50) }}</p>
            <div class="flex justify-between items-center mt-4">
                <span class="text-lg font-mono">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @auth
                    @if(Auth::user()->role === 'customer')
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-white text-black px-3 py-1 rounded font-bold hover:bg-gray-300 text-sm">Add to Cart</button>
                    </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-400 underline">Login to Buy</a>
                @endauth
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection