<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.dashboard');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['required', 'image', 'max:3072'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_featured'] = (bool) ($validated['is_featured'] ?? false);
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);
        $validated['image_url'] = 'storage/' . $request->file('image')->store('products', 'public');
        unset($validated['image']);

        Product::create($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Producto creado.');
    }

    public function destroy(Product $product)
    {
        if ($product->image_url && Str::startsWith($product->image_url, 'storage/products/')) {
            Storage::disk('public')->delete(Str::after($product->image_url, 'storage/'));
        }

        $product->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Producto eliminado.');
    }
}
