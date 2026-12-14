<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.form', ['product' => new Product()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect('/admin/products')->with('message', 'Produkts pievienots.');
    }

    public function edit(Product $product)
    {
        return view('products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);

        if ($request->hasFile('image')) {
            // izdzēš veco attēlu un saglabā jauno
            Storage::disk('public')->delete($product->image ?? '');
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect('/admin/products')->with('message', 'Produkts saglabāts.');
    }

    public function destroy(Product $product)
    {
        Storage::disk('public')->delete($product->image ?? '');
        $product->delete();

        return redirect('/admin/products')->with('message', 'Produkts izdzēsts.');
    }

    // vienādi noteikumi pievienošanai un labošanai
    private function validateProduct(Request $request)
    {
        return $request->validate([
            'name' => 'required|max:255',
            'type' => 'required|max:255',
            'alcohol' => 'required|numeric|min:0|max:20',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
