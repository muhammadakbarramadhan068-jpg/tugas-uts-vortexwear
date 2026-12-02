<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $orders = Order::with(['user', 'product', 'material'])->latest()->get();
        } else {
            $orders = Order::with(['product', 'material'])->where('user_id', Auth::id())->latest()->get();
        }
        return view('orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $products = Product::all();
        $materials = Material::all();
        $selectedProductId = $request->query('product_id');
        return view('orders.create', compact('products', 'materials', 'selectedProductId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'material_id' => 'required|exists:materials,id',
            'size' => 'required|in:S,M,L,XL,XXL',
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'quantity' => 'required|integer|min:1',
            'custom_design_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'custom_notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $material = Material::findOrFail($validated['material_id']);

        $validated['user_id'] = Auth::id();
        $validated['total_price'] = ($product->base_price + $material->additional_price) * $validated['quantity'];
        $validated['status'] = 'Pending';

        if ($request->hasFile('custom_design_image')) {
            $validated['custom_design_image'] = $request->file('custom_design_image')->store('custom_designs', 'public');
        }

        Order::create($validated);
        return redirect()->route('orders.index')->with('success', 'Pesanan custom berhasil dibuat!');
    }

    public function edit(Order $order)
    {
        abort_unless(Auth::user()->role === 'admin', 403, 'Hanya admin yang boleh mengubah status produksi.');

        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        abort_unless(Auth::user()->role === 'admin', 403, 'Hanya admin yang boleh mengubah status produksi.');

        $validated = $request->validate([
            'status' => 'required|in:Pending,Cutting,Sewing,Shipped',
        ]);

        $order->update($validated);
        return redirect()->route('orders.index')->with('success', 'Status produksi pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        abort_unless(
            Auth::user()->role === 'admin' || $order->user_id === Auth::id(),
            403,
            'Pesanan ini bukan milik Anda.'
        );

        if ($order->custom_design_image) {
            Storage::disk('public')->delete($order->custom_design_image);
        }
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}