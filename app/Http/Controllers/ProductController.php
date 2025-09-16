<?php

namespace App\Http\Controllers;
use App\Product;
use App\ProductVariant;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
     public function index()
    {
        $products = Product::with('variants')->get();
        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $product = Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->has_variants ? 0 : $request->stock,
            'has_variants' => $request->has_variants,
        ]);

        // Add variants if provided
        if ($request->has_variants && $request->variants) {
            foreach ($request->variants as $variant) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'variant_name' => $variant['name'],
                    'stock' => $variant['stock'] ?? 0
                ]);
            }
        }

        return response()->json(['success' => true, 'product' => $product]);
    }

    public function updateStock(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->has_variants) {
            $variant = ProductVariant::findOrFail($request->variant_id);
            $variant->stock += $request->quantity;
            $variant->save();
        } else {
            $product->stock += $request->quantity;
            $product->save();
        }

        return response()->json(['success' => true]);
    }

    public function deductStock(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->has_variants) {
            $variant = ProductVariant::findOrFail($request->variant_id);
            $variant->stock -= $request->quantity;
            $variant->save();
        } else {
            $product->stock -= $request->quantity;
            $product->save();
        }

        return response()->json(['success' => true]);
    }
}
