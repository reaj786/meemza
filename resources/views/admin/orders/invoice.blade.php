@extends('admin.layouts.main')
@section('content')
<style>
    .invoice-box {
        max-width: 800px;
        margin: auto;
        padding: 30px;
        border: 1px solid #eee;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        font-size: 16px;
        line-height: 24px;
        font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        color: #555;
    }
    .invoice-box table {
        width: 100%;
        line-height: inherit;
        text-align: left;
    }
    .invoice-box table td {
        padding: 5px;
        vertical-align: top;
    }
    .invoice-box table tr.heading td {
        background: #eee;
        border-bottom: 1px solid #ddd;
        font-weight: bold;
    }
    .invoice-box table tr.total td {
        border-top: 2px solid #333;
        font-weight: bold;
        font-size: 18px;
    }
    .invoice-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
    }
    .invoice-title {
        font-size: 24px;
        font-weight: bold;
        color: #333;
    }
    .btn-print {
        background: #FF0018;
        color: white;
        padding: 10px 20px;
        border: none;
        cursor: pointer;
        text-decoration: none;
    }
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <a href="{{ route('admin.orders') }}" class="btn btn-secondary mb-3">← Back to Orders</a>
                    <button onclick="window.print()" class="btn btn-print mb-3" style="margin-left: 10px;">Print Invoice</button>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="invoice-box">
                        <div class="invoice-header">
                            <div>
                                <div class="invoice-title">INVOICE</div>
                                <p>Invoice #: {{ $order->order_number }}</p>
                                <p>Date: {{ $order->created_at->format('d-m-Y') }}</p>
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
                            <tr class="heading">
                                <td>Item</td>
                                <td>Price</td>
                                <td>Qty</td>
                                <td style="text-align: right;">Total</td>
                            </tr>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td style="text-align: right;">{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                            <tr class="total">
                                <td colspan="3">Subtotal:</td>
                                <td style="text-align: right;">{{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3">Shipping Cost:</td>
                                <td style="text-align: right;">{{ number_format($order->shipping_cost, 2) }}</td>
                            </tr>
                            <tr class="total">
                                <td colspan="3">Total:</td>
                                <td style="text-align: right;">{{ number_format($order->total, 2) }}</td>
                            </tr>
                        </table>
                        <div style="margin-top: 30px;">
                            <p><strong>Payment Method:</strong> {{ $order->payment_method }}</p>
                            <p><strong>Payment Status:</strong> {{ $order->payment_status }}</p>
                            <p><strong>Order Status:</strong> {{ $order->status }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection