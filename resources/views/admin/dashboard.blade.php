@extends('layouts.master') @section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-white mb-2">Admin Dashboard</h2>
    <p class="text-gray-400">Ringkasan data pesanan Compas Wear.</p>
</div>

@if (session('success'))
    <div class="bg-green-600 border border-green-500 text-white px-4 py-3 rounded relative mb-6" role="alert">
        <strong class="font-bold">Berhasil!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="bg-red-600 border border-red-500 text-white px-4 py-3 rounded relative mb-6" role="alert">
        <strong class="font-bold">Waduh Error!</strong>
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
@endif

@php
    // Trik Cepat: Ngitung langsung dari variabel $orders yang udah ada
    $totalPesanan = count($orders);
    $pesananLunas = $orders->where('status', 'PAID')->count();
    $pesananPending = $orders->where('status', 'PENDING')->count();
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700 flex items-center shadow-lg">
        <div class="p-3 rounded-full bg-blue-600 bg-opacity-20 mr-4">
            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
        </div>
        <div>
            <p class="text-gray-400 text-sm">Total Semua Pesanan</p>
            <p class="text-2xl font-bold text-white">{{ $totalPesanan }}</p>
        </div>
    </div>

    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700 flex items-center shadow-lg">
        <div class="p-3 rounded-full bg-green-600 bg-opacity-20 mr-4">
            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div>
            <p class="text-gray-400 text-sm">Pesanan Lunas (PAID)</p>
            <p class="text-2xl font-bold text-green-400">{{ $pesananLunas }}</p>
        </div>
    </div>

    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700 flex items-center shadow-lg">
        <div class="p-3 rounded-full bg-yellow-600 bg-opacity-20 mr-4">
            <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div>
            <p class="text-gray-400 text-sm">Menunggu Pembayaran</p>
            <p class="text-2xl font-bold text-yellow-400">{{ $pesananPending }}</p>
        </div>
    </div>
</div>

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden">
    <div class="p-4 border-b border-gray-700">
        <h3 class="text-xl font-bold text-white">Detail Data Pesanan</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-900 text-gray-400 text-sm uppercase">
                    <th class="p-4 border-b border-gray-700">Order ID</th>
                    <th class="p-4 border-b border-gray-700">Customer</th>
                    <th class="p-4 border-b border-gray-700">Total</th>
                    <th class="p-4 border-b border-gray-700">Status</th>
                    <th class="p-4 border-b border-gray-700">Update Status</th>
                </tr>
            </thead>
            <tbody class="text-gray-300">
                @foreach($orders as $order)
                <tr class="border-b border-gray-700 hover:bg-gray-750 transition">
                    <td class="p-4 font-mono">#ORD-{{ $order->id }}</td>
                    <td class="p-4">{{ $order->user->name ?? 'Guest' }}</td>
                    <td class="p-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="p-4">
                        @if($order->status == 'PAID')
                            <span class="bg-green-900 text-green-300 py-1 px-3 rounded-full text-xs font-bold">PAID</span>
                        @elseif($order->status == 'PENDING' || $order->status == 'UNPAID')
                            <span class="bg-yellow-900 text-yellow-300 py-1 px-3 rounded-full text-xs font-bold">{{ strtoupper($order->status) }}</span>
                        @else
                            <span class="bg-blue-900 text-blue-300 py-1 px-3 rounded-full text-xs font-bold">{{ strtoupper($order->status) }}</span>
                        @endif
                    </td>
                    <td class="p-4">
                        <form action="{{ route('admin.status.update', $order->id) }}" method="POST" class="flex gap-2">
                            @csrf
                            <select name="status" class="bg-gray-700 text-white text-sm rounded border border-gray-600 p-1">
                                <option value="PENDING" {{ $order->status == 'PENDING' ? 'selected' : '' }}>Pending</option>
                                <option value="PAID" {{ $order->status == 'PAID' ? 'selected' : '' }}>Paid</option>
                                <option value="SENT" {{ $order->status == 'SENT' ? 'selected' : '' }}>Sent (Dirim)</option>
                            </select>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-3 py-1 rounded text-sm font-bold transition">Update</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection