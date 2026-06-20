<?php

namespace App\Http\Controllers;

use App\Models\Ordered_items;
use App\Models\Orders;
use App\Models\Product;
use App\Models\customers;
use App\Models\SellerNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class OrderController extends Controller
{
    public function confirmOrder(){
       $cart = session('cart', []);
        return view('customers.checkout_guest', compact('cart'));
    }

      

    // bina pass ky agr koi order dy tou ye pass khud set kr dega 
    public function confirmOrderGuest(Request $request){
    $request->validate([
                    'name'=>'required|string|max:100',
                    'email'=>'required|email|max:100',
                    'phone'=>'required|string|max:20',
                    'address'=>'required|string',
                    'city'=>'required|string|max:100',
            ]);

            $cart = session('cart', []);

            // Create / Get Guest Customer
            $customer = customers::where('email', $request->email)->first();

            if(!$customer){
                $customer = customers::create([
                    'name'    => $request->name,
                    'email'   => $request->email,
                    'phone'   => $request->phone,
                    'address' => $request->address,
                    'city'    => $request->city,
                    'password'=> bcrypt('guest_'.time())
                ]);
            }

            // Process Order Logic
            $total = 0;
            foreach($cart as $item){
                $total += $item['price'] * $item['quantity'];
            }

            $orderNumber = 'ORD'.time().rand(100,999);

            // Create Order
            $order = Orders::create([
                'customer_id'   => $customer->id,
                'order_number'  => $orderNumber,
                'total_amount'  => $total,
                'status'        => 'pending',
                'payment_method'=> 'Cash on Delivery'
            ]);

            // Create Order Items + Seller Notification
            foreach($cart as $item){

                // product fetch
                $product = Product::find($item['productId']);

                // ordered_items
                Ordered_items::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'seller_id'    => $product->user_id,   // SELLER
                    'product_name' => $item['title'],
                    'price'        => $item['price'],
                    'quantity'     => $item['quantity'],
                    'status'       => 'pending'
                ]);

                // Seller Notification
                SellerNotification::create([
                    'seller_id' => $product->user_id,
                    'order_id'  => $order->id,
                    'message'   => 'Your product "'.$item['title'].'" has been ordered. Please confirm.'
                ]);
            }

            // Customer Confirmation Email
            $orderData = [
                'name'         => $customer->name,
                'email'        => $customer->email,
                'order_number' => $orderNumber,
                'total'        => $total,
                'items'        => $cart
            ];

            Mail::send('emails.order_confirmation', $orderData, function($message) use($customer){
                $message->to($customer->email, $customer->name)
                        ->subject('Your Order has been Confirmed!');
            });

            // If order processed successfully
            session()->forget('cart');
            
            if($request->ajax()){
                return response()->json([
                    'redirect' => route('order.success')
                ]);
            }

            return redirect()->route('order.success')->with('success','Order placed successfully!');

            }

                public function success(){
                    return view('customers.order_success');
                }

   
                
                public function SellerconfirmOrder($orderId)
                {
                    $currentSellerId = auth()->id();

                    // 1. Notification ko update karein
                    $notes = SellerNotification::where('order_id', $orderId)
                        ->where('seller_id', $currentSellerId)
                        ->get();

                    foreach($notes as $note){
                        $note->is_confirmed = 1;
                        $note->is_read = 1;
                        $note->save();
                    }

                    // 2. Ordered Items ka status approved karna
                    \DB::table('ordered_items')
                        ->where('order_id', $orderId)
                        ->where(function($query) use ($currentSellerId) {
                            $query->where('seller_id', $currentSellerId)
                                ->orWhereNull('seller_id');
                        })
                        ->update(['status' => 'approved']);

                    // 3. Customer ko Approved Email bhejna
                    $order = Orders::find($orderId);
                    
                    if($order) {
                        $customer = $order->customer;

                        Mail::send('emails.order_approved', [
                            'name' => $customer->name,
                            'email' => $customer->email,
                            'order_number' => $order->order_number,
                            'total' => $order->total_amount,
                            'items' => $order->ordered_items->map(function($item){
                                return [
                                    'title' => $item->product_name,
                                    'price' => $item->price,
                                    'quantity' => $item->quantity
                                ];
                            })->toArray()
                        ], function($message) use ($customer){
                            $message->to($customer->email, $customer->name)
                                    ->subject('Your Order has been Approved! 🎉');
                        });

                        // CRITICAL AJAX CHANGE: Redirect karne ke bajaye success JSON bhejein
                        return response()->json([
                            'success' => true,
                            'message' => 'Order approved successfully!'
                        ]);
                    }

                    return response()->json([
                        'success' => false,
                        'message' => 'Order not found!'
                    ], 442);
                }

        // Seller ke orders dikhata hai database sy    
        public function sellerOrders()
        {
        // Logged-in seller ki ID lena
        $sellerId = auth()->id();

       
        $orders = \App\Models\Ordered_items::with(['order.customer'])
            ->where('seller_id', $sellerId)
            ->orderBy('id', 'desc')
            ->get();

        return view('user.seller_orders', compact('orders'));
    }

    
}