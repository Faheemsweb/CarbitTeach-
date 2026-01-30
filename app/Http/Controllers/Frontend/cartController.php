<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class cartController extends Controller
{
    public function addToCart(Request $request)
{

    $product = Product::findOrFail($request->product_id);

    if (!auth()->check()) {

        $cart = session()->get('cartItems', []);


        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
                $cart[$product->id] = [
            'product_id' => $product->id,
            'name'       => $product->brand.$product->product_type.$product->model.$product->variant,
            'price'      => $product->selling_price,
            'quantity'   => 1,
            'image'      => $product->image, // make sure Product model has image
        ];

        }

        session()->put('cartItems', $cart);

         return response()->json([
        'success' => true,
        'message' => $cart
            ], 200);
    }

    // Logged in user
    return $this->addToUserCart($product);
}
private function addToUserCart($product)
{
    $cart = Cart::firstOrCreate([
        'user_id' => auth()->id()
    ]);

    $item = $cart->items()->where('product_id', $product->id)->first();

    if ($item) {
        $item->increment('quantity');
    } else {
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity'   => 1,
            'price'      => $product->price,
        ]);
    }

    return back()->with('success', 'Added to cart');
}

      public function update(Request $request)
    {

        $cart = session()->get('cartItems', []);
        $id = $request->id;
        $qty = $request->quantity;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $qty;
            session()->put('cartItems', $cart);
        }

        return response()->json(['cartItems' => $cart]);
    }

    // Remove item
    public function remove(Request $request)
    {

        $cart = session()->get('cartItems', []);
        $id = $request->id;

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cartItems', $cart);
        }

        return response()->json(['cartItems' => $cart]);
    }

}
