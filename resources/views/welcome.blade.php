<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dikzz Compas Wear</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans">

    <nav class="border-b border-gray-800 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-widest uppercase">Dikzz Compas Wear</h1>
            <div>
                @auth
                    <span class="mr-4 text-gray-400">Hi, {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-400">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mr-4 hover:text-gray-300">Login</a>
                    <a href="{{ route('register') }}" class="bg-white text-black px-4 py-2 rounded font-bold hover:bg-gray-200">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto py-16 text-center">
        <h2 class="text-5xl font-extrabold mb-4">DEFINING YOUR STEPS</h2>
        <p class="text-gray-400 mb-8">Premium Local Footwear & Apparel</p>
    </div>

    <div class="container mx-auto px-4 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($products as $product)
            <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700 hover:border-white transition">
                <img src="{{ $product->image ?? 'https://via.placeholder.com/400x300/333/fff?text=COMPAS+WEAR' }}" alt="Product" class="w-full h-64 object-cover">
                
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-400 text-sm mb-4">{{ Str::limit($product->description, 50) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-mono">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        
                        @auth
                            <a href="{{ route('checkout', $product->id) }}" class="bg-white text-black px-4 py-2 rounded font-bold hover:bg-gray-300 transition">
                                BUY NOW
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="bg-gray-600 text-gray-300 px-4 py-2 rounded cursor-not-allowed">
                                Login to Buy
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <footer class="bg-black text-center py-8 text-gray-600 text-sm">
        &copy; 2026 Dikzz Compas Wear V2. Uji Kompetensi Project.
    </footer>

</body>
</html>