@extends('admin.layouts.main')

@section('title', 'Customer Details')

@section('content')
<h2 class="mb-4">Customer: {{ $customer->name }}</h2>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header"><h4>Customer Info</h4></div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $customer->name }}</p>
                <p><strong>Email:</strong> {{ $customer->email }}</p>
                <p><strong>Joined:</strong> {{ $customer->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header"><h4>Order Summary</h4></div>
            <div class="card-body">
                <p><strong>Total Orders:</strong> {{ $customer->orders->count() }}</p>
                <p><strong>Total Spent:</strong> ৳ {{ number_format($customer->orders->sum('total'), 0) }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h4>Orders</h4></div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customer->orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>৳ {{ number_format($order->total, 0) }}</td>
                    <td><span class="badge bg-{{ $order->status == 'delivered' ? 'success' : 'warning' }}">{{ $order->status }}</span></td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">No orders found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection