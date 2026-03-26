@extends('layouts.master')

@section('content')
<h2 class="text-3xl font-bold mb-6 border-b border-gray-700 pb-2">Admin Dashboard - Data Pesanan</h2>

<div class="bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
    <table class="w-full text-left">
        <thead class="bg-gray-900">
            <tr>
                <th class="p-4">Order ID</th>
                <th class="p-4">Customer</th>
                <th class="p-4">Total</th>
                <th class="p-4">Status</th>
                <th class="p-4">Update Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="border-b border-gray-700">
                <td class="p-4">#ORD-{{ $order->id }}</td>
                <td class="p-4">{{ $order->user->name }}</td>
                <td class="p-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td class="p-4 uppercase font-bold text-xs">{{ $order->status }}</td>
                <td class="p-4">
                    <form action="{{ route('admin.status.update', $order->id) }}" method="POST" class="flex gap-2">
                        @csrf
                        <select name="status" class="bg-gray-700 text-white rounded p-1 text-sm">
                            <option value="unpaid" {{ $order->status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="sent" {{ $order->status == 'sent' ? 'selected' : '' }}>Sent (Dikirim)</option>
                        </select>
                        <button type="submit" class="bg-blue-600 px-3 py-1 rounded text-sm hover:bg-blue-500">Update</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection