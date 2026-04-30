@extends('admin.layouts.main')

@section('title', 'Invoices')

@section('content')
<h2 class="mb-4">Invoices</h2>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->order_number }}</td>
                    <td>{{ $invoice->customer_name }}</td>
                    <td>{{ $invoice->customer_phone }}</td>
                    <td>৳ {{ number_format($invoice->total, 0) }}</td>
                    <td>{{ $invoice->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.invoice', $invoice->id) }}" class="btn btn-sm btn-primary">View</a>
                        <a href="{{ route('admin.orders.invoice.download', $invoice->id) }}" class="btn btn-sm btn-success">Download</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No invoices found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $invoices->links() }}
    </div>
</div>
@endsection