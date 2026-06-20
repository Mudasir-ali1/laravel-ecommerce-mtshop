<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed & Approved</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
    <tr>
        <td align="center">

            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1);">

                <tr>
                    <td style="background:#28a745; color:#ffffff; padding:20px; text-align:center;">
                        <h2 style="margin:0;">Order Approved! 🎉</h2>
                        <p style="margin:5px 0 0;">Great news! The seller has confirmed your order</p>
                    </td>
                </tr>

                <tr>
                    <td style="padding:25px; color:#333;">

                        <p style="font-size:15px;">Hello <strong>{{ $name }}</strong>,</p>

                        <p style="font-size:14px;">
                            We are excited to inform you that your order request has been successfully **confirmed and approved** by the seller. 
                            Your items are being packed and will be shipped shortly.
                        </p>

                        <table width="100%" cellpadding="8" cellspacing="0" style="margin:15px 0; background:#f8f9fa; border-radius:6px;">
                            <tr>
                                <td width="30%"><strong>Order Number:</strong></td>
                                <td>{{ $order_number }}</td>
                            </tr>
                            <tr>
                                <td><strong>Total Amount:</strong></td>
                                <td><strong>Rs. {{ number_format($total, 2) }}</strong></td>
                            </tr>
                        </table>

                        <h4 style="margin-top:25px; margin-bottom:10px;">Approved Items Details</h4>

                        <table width="100%" cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse; font-size:14px; border:1px solid #ddd;">
                            <thead style="background:#212529; color:#ffffff;">
                                <tr>
                                    <th align="left" style="padding:8px;">S.No</th>
                                    <th align="left" style="padding:8px;">Product</th>
                                    <th align="right" style="padding:8px;">Price</th>
                                    <th align="center" style="padding:8px;">Qty</th>
                                    <th align="right" style="padding:8px;">Total</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $i = 1; @endphp
                                @foreach($items as $item)
                                    <tr>
                                        <td style="padding:8px; border:1px solid #ddd;">{{ $i++ }}</td>
                                        <td style="padding:8px; border:1px solid #ddd;">{{ $item['title'] }}</td>
                                        <td align="right" style="padding:8px; border:1px solid #ddd;">Rs. {{ number_format($item['price'], 2) }}</td>
                                        <td align="center" style="padding:8px; border:1px solid #ddd;">{{ $item['quantity'] }}</td>
                                        <td align="right" style="padding:8px; border:1px solid #ddd;">Rs. {{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <p style="margin-top:25px; font-size:14px;">
                            🚚 **What's Next?** Our courier partner will contact you soon when the package arrives in your city. Keep your phone active!
                        </p>

                        <p style="font-size:14px; margin-top:20px;">
                            Thank you for shopping with us! If you have any questions, feel free to contact our support.
                        </p>

                        <p style="font-size:14px; margin-top:15px; margin-bottom:0;">
                            Best Regards,<br>
                            <strong>Our Store Team</strong> ❤️
                        </p>

                    </td>
                </tr>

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