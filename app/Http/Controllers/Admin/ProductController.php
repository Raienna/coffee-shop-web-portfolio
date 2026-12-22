<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use App\Models\MenuOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $menus = Menu::with('category')->orderBy('created_at', 'desc')->get();
        return view('admin.products.index', compact('menus'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'available' => 'required|boolean',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menu_images', 'public');
        }

        $menu = Menu::create($validated);

        // Simpan opsi (hasMany)
        if ($request->has('options')) {
            foreach ($request->options as $opt) {
                if (!empty($opt['name'])) {
                    $menu->options()->create([
                        'name' => $opt['name'],
                        'extra_price' => $opt['extra_price'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Menu $product)
    {
        $categories = Category::all();
        $menu = $product->load('category', 'options');

        return view('admin.products.form', compact('categories', 'menu'));
    }

    public function update(Request $request, Menu $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'available' => 'required|boolean',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Hapus gambar lama jika ada gambar baru yang diupload
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            
            $validated['image'] = $request->file('image')->store('menu_images', 'public');
        }

        $product->update($validated);

        // Update opsi: hapus semua lalu tambah lagi
        $product->options()->delete();
        if ($request->has('options')) {
            foreach ($request->options as $opt) {
                if (!empty($opt['name'])) {
                    $product->options()->create([
                        'name' => $opt['name'],
                        'extra_price' => $opt['extra_price'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diupdate.');
    }

    public function destroy(Menu $product)
    {
        // Hapus gambar dari storage jika ada
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->options()->delete();
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

}
