<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation #{{ $order->getId()->getValue() }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f4f4f4; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { margin-top: 20px; padding: 20px; text-align: center; font-size: 0.9em; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Order Confirmation</h1>
            <p>Order #{{ $order->getId()->getValue() }}</p>
        </div>
        
        <div class="content">
            <p>Hello {{ $order->getCustomerName()->getValue() }},</p>
            <p>Thank you for your order. Here are your order details:</p>
            
            <h3>Order Items</h3>
            <table width="100%" border="1" cellspacing="0" cellpadding="10">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Quantity</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->getItems() as $item)
                    <tr>
                        <td>{{ $item->getProductName() }}</td>
                        <td>{{ $item->getProductSku() }}</td>
                        <td>{{ $item->getQuantity() }}</td>
                        <td>${{ number_format($item->getUnitPrice()->getAmount() / 100, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <p><strong>Order Total: </strong></p>
        </div>
        
        <div class="footer">
            <p>If you have any questions about your order, please contact our support team.</p>
            <p>Thank you for shopping with us!</p>
        </div>
    </div>
</body>
</html>
