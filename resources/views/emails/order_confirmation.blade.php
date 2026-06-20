<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Request Sent</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
    <tr>
        <td align="center">

            <!-- Main Container -->
            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1);">

                <!-- Header -->
                <tr>
                    <td style="background:#ffc107; color:#212529; padding:20px; text-align:center;">
                        <h2 style="margin:0;">Order Request Sent 📩</h2>
                        <p style="margin:5px 0 0;">Your order request has been sent to the seller</p>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td style="padding:25px; color:#333;">

                        <p style="font-size:15px;">Hello <strong>{{ $name }}</strong>,</p>

                        <p style="font-size:14px;">
                            Your order request has been successfully sent to the seller. 
                            Once the seller confirms your order, you will receive a confirmation email with all order details.
                        </p>

                        <!-- Order Info -->
                        <table width="100%" cellpadding="8" cellspacing="0" style="margin:15px 0; background:#f8f9fa; border-radius:6px;">
                            <tr>
                                <td><strong>Order Number:</strong></td>
                                <td>{{ $order_number }}</td>
                            </tr>
                            <tr>
                                <td><strong>Total Amount:</strong></td>
                                <td><strong>${{ number_format($total,2) }}</strong></td>
                            </tr>
                        </table>

                        <!-- Order Items -->
                        <h4 style="margin-top:25px;">Order Items</h4>

                        <table width="100%" cellpadding="8" cellspacing="0" border="1"
                               style="border-collapse:collapse; font-size:14px;">
                            <thead style="background:#212529; color:#ffffff;">
                                <tr>
                                    <th align="left">S.No</th>
                                    <th align="left">Product</th>
                                    <th align="right">Price</th>
                                    <th align="center">Qty</th>
                                    <th align="right">Total</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $i = 1; @endphp
                                @foreach($items as $item)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $item['title'] }}</td>
                                        <td align="right">${{ number_format($item['price'],2) }}</td>
                                        <td align="center">{{ $item['quantity'] }}</td>
                                        <td align="right">${{ number_format($item['price'] * $item['quantity'],2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <p style="margin-top:20px; font-size:14px;">
                            📦 The seller will confirm your order soon.  
                            You will receive a final confirmation email once your order is approved.
                        </p>

                        <p style="font-size:14px;">
                            Thank you for choosing <strong>Our Store</strong> ❤️
                        </p>

                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background:#f1f1f1; text-align:center; padding:15px; font-size:12px; color:#777;">
                        © {{ date('Y') }} Our Store. All rights reserved.
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
