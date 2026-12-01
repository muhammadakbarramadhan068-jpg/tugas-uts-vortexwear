<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'base_price' => 'required|integer|min:0',
            'mockup_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $validated['mockup_image'] = $request->file('mockup_image')->store('mockups', 'public');

        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Produk 3D Mockup berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'base_price' => 'required|integer|min:0',
            'mockup_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->hasFile('mockup_image')) {
            if ($product->mockup_image) {
                Storage::disk('public')->delete($product->mockup_image);
            }
            $validated['mockup_image'] = $request->file('mockup_image')->store('mockups', 'public');
        }

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Produk 3D Mockup berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->mockup_image) {
            Storage::disk('public')->delete($product->mockup_image);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}