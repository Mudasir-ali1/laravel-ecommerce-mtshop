<?php

namespace App\Http\Controllers;

use App\Models\SellerNotification;
use Illuminate\Http\Request;

class SellerNotificationController extends Controller
{
        public function index()
        {
           
            $sellerId = auth()->id();

            // Seller notifications fetch karo (latest first)
            $notifications = SellerNotification::where('seller_id', $sellerId)
                                ->orderBy('created_at', 'desc')
                                ->get();

        return view('user.notifications', compact('notifications'));
    }


}
