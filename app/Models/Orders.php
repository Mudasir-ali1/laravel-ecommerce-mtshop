<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;

     protected $fillable = [
        'customer_id',
        'order_number',
        'total_amount',
        'status',
        'payment_method'
    ];

   public function customer() {
    return $this->belongsTo(customers::class, 'customer_id');
}

    // Relationship with ordered items
    public function ordered_items() {
        return $this->hasMany(Ordered_items::class, 'order_id', 'id');
    }

    
}
