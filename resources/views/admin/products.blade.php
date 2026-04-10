@extends('layouts.master')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
        <h3 class="text-xl font-bold mb-4">Tambah Kategori</h3>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Nama Kategori" class="w-full bg-gray-700 p-2 rounded mb-4" required>
            <button type="submit" class="w-full bg-blue-600 py-2 rounded font-bold hover:bg-blue-500">Simpan Kategori</button>
        </form>
    </div>

    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700 md:col-span-2">
        <h3 class="text-xl font-bold mb-4">Tambah Produk</h3>
        @if ($errors->any())
    <div class="bg-red-600 p-3 rounded mb-4 text-white">
        <ul>
            @foreach ($errors->all() as $error)
                <li>- {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-4">
            @csrf
            <input type="text" name="name" placeholder="Nama Produk" class="bg-gray-700 p-2 rounded" required>
            <select name="category_id" class="bg-gray-700 p-2 rounded" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <input type="number" name="price" placeholder="Harga (Rp)" class="bg-gray-700 p-2 rounded" required>
            <input type="number" name="stock" placeholder="Stok" class="bg-gray-700 p-2 rounded" required>
            <textarea name="description" placeholder="Deskripsi" class="bg-gray-700 p-2 rounded col-span-2" required></textarea>
            <input type="file" name="image" class="bg-gray-700 p-2 rounded col-span-2">
            
            <button type="submit" class="col-span-2 bg-green-600 py-2 rounded font-bold hover:bg-green-500">Simpan Produk</button>
        </form>
    </div>
</div>

<h3 class="text-xl font-bold mb-4 border-b border-gray-700 pb-2">Daftar Produk</h3>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
    @foreach($products as $product)
    <div class="bg-gray-800 p-4 rounded border border-gray-700 flex flex-col justify-between">
        <div>
            <img src="{{ asset($product->image) }}" alt="img" class="w-full h-32 object-cover mb-2 rounded bg-gray-900">
            <h4 class="font-bold">{{ $product->name }}</h4>
            <p class="text-sm text-gray-400 mb-2">{{ $product->category->name }} | Rp {{ $product->price }}</p>
            <p class="text-sm text-green-400 mb-3 font-bold">Stok: {{ $product->stock }}</p>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('admin.products.edit', $product->id) }}" class="w-full text-center bg-yellow-600 py-1 rounded text-sm hover:bg-yellow-500 text-white">Edit Stok</a>
            
            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="w-full">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 py-1 rounded text-sm hover:bg-red-500 text-white">Hapus</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection