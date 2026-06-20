<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class customerController extends Controller
{
    public function index(Request $request){
        $query = Product::query();
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        $products = $query->get();
        return view("customers.All-products",compact('products'));
    }

    public function addproduct_cart(Request $request){
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'product_name' => 'required|string',
            'product_price' => 'required|numeric',
            'product_image' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        // Extract data
        $productId   = $validated['product_id'];
        $title       = $validated['product_name'];
        $price       = (float)$validated['product_price'];
        $image       = $validated['product_image'];
        $qty         = (int)$validated['quantity'];

        $totalAmount = $price * $qty;

        $cart = session()->get('cart', []);

        // Check if product already exists
        if(isset($cart[$title])) {
            // Product exists, update quantity & total
            $cart[$title]['quantity'] += $qty;
            $cart[$title]['total'] = $cart[$title]['quantity'] * $price;
        } else {
            // Add new product
            $cart[$title] = [
                'productId' =>$productId,
                'title' => $title,
                'price' => $price,
                'image' => $image,
                'quantity' => $qty,
                'total' => $price * $qty,
            ];
        }

        // Save back to session
        session(['cart' => $cart]);
        
        if ($request->ajax()) {
            return response()->json([
                'message' => "$title added to cart!",
                'count' => count($cart),
            ]);
        }

        return redirect()->back()->with('success', "$title added to cart!");
    }


    public function viewCart(){
        $cart = session()->get('cart', []); // get all products in cart
        return view('customers.Viewcart', compact('cart'));
    }



    public function deleteCart($key)
    {
        // Get existing cart
        $cart = session()->get('cart', []);

        // Check product exists
        if (isset($cart[$key])) {
            unset($cart[$key]);         // product remove
            session(['cart' => $cart]); // update session
        }

        // Safe Cart Total Calculation
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        // AJAX check
        if (request()->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Item removed!',
                'cart_total' => number_format($totalAmount, 2),
                'cart_empty' => count($cart) === 0,
            ]);
        }

        return redirect()->back()->with('success', 'Product removed from cart');
    }

    public function updateCart(Request $request, $key)
    {
        // validate quantity
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // get cart from session
        $cart = session()->get('cart', []);

        // check product exists
        if (isset($cart[$key])) {

            $price = $cart[$key]['price'];
            $qty   = (int) $request->quantity;

            // update quantity & total
            $cart[$key]['quantity'] = $qty;
            $cart[$key]['total']    = $price * $qty;

            // save back to session
            session(['cart' => $cart]);
        }

        // Safe Cart Total Calculation
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        // AJAX check
        if ($request->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Cart updated!',
                'cart_total' => number_format($totalAmount, 2),
                'item_total' => number_format($cart[$key]['total'], 2),
            ]);
        }

        return back()->with('success', 'Cart updated successfully');
    }

}
