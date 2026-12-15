<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function index()
    {
        $user = Auth::user() ?? User::first();
        $products = Product::with('images')->latest()->get();

        return view('pertemuan13', compact('user', 'products'));
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = Auth::user() ?? User::first();

        if ($user) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path =$request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar' =>$path]);
        }

        return back()->with('success', 'Photo profile untuk ' . ($user->name ?? 'User') . ' berhasil diperbarui!');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as$image) {
                $path =$image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }

        return back()->with('success', 'Produk beserta ' . count($request->file('images')) . ' gambar berhasil diupload (Multiple File Upload)!');
    }

    public function destroyProduct(Product $product)
    {
        foreach ($product->images as$img) {
            if (Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }
        $product->delete();

        return back()->with('success', 'Produk dan seluruh gambarnya berhasil dihapus.');
    }
}