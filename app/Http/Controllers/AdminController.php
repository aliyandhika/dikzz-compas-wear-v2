<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard() {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.dashboard', compact('orders'));
    }

    public function updateStatus(Request $request, $id) {
        Order::find($id)->update(['status' => $request->status]);
        return back()->with('success', 'Status pesanan diupdate!');
    }

    public function products() {
        $products = Product::with('category')->get();
        $categories = Category::all();
        return view('admin.products', compact('products', 'categories'));
    }

    public function storeCategory(Request $request) {
        Category::create(['name' => $request->name]);
        return back()->with('success', 'Kategori ditambahkan!');
    }

    public function storeProduct(Request $request) {
        $data = $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'stock' => 'required|numeric',
            'image' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = 'storage/' . $imagePath;
        }

        Product::create($data);
        return back()->with('success', 'Produk berhasil ditambah!');
    }

    public function destroyProduct($id) {
        $product = Product::find($id);
        if ($product->image) {
            Storage::disk('public')->delete(str_replace('storage/', '', $product->image));
        }
        $product->delete();
        return back()->with('success', 'Produk dihapus!');
    }
    public function editProduct($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        return view('admin.edit_product', compact('product'));
    }

    public function updateProduct(\Illuminate\Http\Request $request, $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $product->stock = $request->stock;
        $product->save();

        return redirect()->route('admin.products')->with('success', 'Stok berhasil diupdate!');
    }
}