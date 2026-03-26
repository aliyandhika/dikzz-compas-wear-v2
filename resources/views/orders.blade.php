@extends('layouts.master')

@section('content')
<h2 class="text-3xl font-bold mb-6 border-b border-gray-700 pb-2">Riwayat Pesanan</h2>

<div class="bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
    <table class="w-full text-left">
        <thead class="bg-gray-900">
            <tr>
                <th class="p-4">Order ID</th>
                <th class="p-4">Tanggal</th>
                <th class="p-4">Total Pembayaran</th>
                <th class="p-4">Status</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr class="border-b border-gray-700">
                <td class="p-4 font-mono">#ORD-{{ $order->id }}</td>
                <td class="p-4">{{ $order->created_at->format('d M Y') }}</td>
                <td class="p-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td class="p-4">
                    <span class="px-2 py-1 rounded text-xs font-bold uppercase
                        {{ $order->status == 'paid' ? 'bg-green-600' : ($order->status == 'sent' ? 'bg-blue-600' : 'bg-yellow-600') }}">
                        {{ $order->status }}
                    </span>
                </td>
                <td class="p-4">
                    @if($order->status == 'unpaid' && $order->xendit_payment_url)
                        <a href="{{ $order->xendit_payment_url }}" class="text-blue-400 underline">Bayar Sekarang</a>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="p-4 text-center text-gray-500">Belum ada riwayat pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection