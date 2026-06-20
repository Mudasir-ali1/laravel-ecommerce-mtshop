Seller_order_confirmed.blade.php


<h3>Hello {{ $name }},</h3>
<p style="font-size:14px;">
    Your order has been <strong>successfully confirmed by the seller</strong>.
    Below are the details of your order:
</p>

<p>
    <strong>Order Number:</strong> {{ $order_number }}<br>
    <strong>Product:</strong> {{ $product_name }}<br>
    <strong>Quantity:</strong> {{ $quantity }}<br>
    <strong>Price:</strong> ${{ $price }}
</p>
<p>Thank you for shopping with us!</p>
