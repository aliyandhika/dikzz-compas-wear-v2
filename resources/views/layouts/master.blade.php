<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dikzz Compas Wear</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans min-h-screen flex flex-col">

    <nav class="border-b border-gray-800 p-4 bg-black sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold tracking-widest uppercase hover:text-gray-300">Dikzz Compas</a>
            <div class="flex items-center gap-4">
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-yellow-500 hover:text-yellow-400">Dashboard Admin</a>
                        <a href="{{ route('admin.products') }}" class="text-yellow-500 hover:text-yellow-400">Kelola Produk</a>
                    @else
                        <a href="{{ route('cart.index') }}" class="hover:text-gray-300">Keranjang</a>
                        <a href="{{ route('orders.history') }}" class="hover:text-gray-300">Riwayat Pesanan</a>
                    @endif
                    <span class="text-gray-500">|</span>
                    <span class="text-gray-400">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-400">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-gray-300">Login</a>
                    <a href="{{ route('register') }}" class="bg-white text-black px-4 py-2 rounded font-bold hover:bg-gray-200">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto p-4 mt-6">
        @if(session('success'))
            <div class="bg-green-600 text-white p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-black text-center py-6 text-gray-600 text-sm border-t border-gray-800 mt-12">
        &copy; 2026 Dikzz Compas Wear V2. Uji Kompetensi RPL.
    </footer>
</body>
</html>   