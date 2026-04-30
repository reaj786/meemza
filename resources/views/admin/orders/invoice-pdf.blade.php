<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 14px;
            line-height: 20px;
            color: #333;
            padding: 40px;
        }
        .invoice-box {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            border: 1px solid #eee;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #eee;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            font-weight: bold;
            border-top: 2px solid #333;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="invoice-header">
            <div>
                <div class="invoice-title">INVOICE</div>
                <p><strong>Invoice #:</strong> {{ $order->order_number }}</p>
                <p><strong>Date:</strong> {{ $order->created_at->format('d-m-Y') }}</p>
            </div>
            <div style="text-align: right;">
                <p><strong>Bill To:</strong></p>
                <p>{{ $order->customer_name }}</p>
                <p>{{ $order->customer_phone }}</p>
                <p>{{ $order->customer_email }}</p>
                <p>{{ $order->shipping_address }}</p>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="3"><strong>Subtotal:</strong></td>
                    <td class="text-right">{{ number_format($order->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="3">Shipping Cost:</td>
                    <td class="text-right">{{ number_format($order->shipping_cost, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="3"><strong>Total:</strong></td>
                    <td class="text-right"><strong>{{ number_format($order->total, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
        <div style="margin-top: 30px;">
            <p><strong>Payment Method:</strong> {{ $order->payment_method }}</p>
            <p><strong>Payment Status:</strong> {{ $order->payment_status }}</p>
            <p><strong>Order Status:</strong> {{ $order->status }}</p>
        </div>
    </div>
</body>
</html>